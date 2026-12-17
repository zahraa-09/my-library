<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Anggota;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    // Menampilkan daftar peminjaman
    public function index()
    {
        $peminjamans = Peminjaman::with([
            'anggota',
            'detailPeminjamans.buku'
        ])->latest()->paginate(10);

        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    // Menampilkan form tambah peminjaman
    public function create()
    {
        $anggotas = Anggota::all();
        $bukus = Buku::where('stok', '>', 0)->get();

        return view('admin.peminjaman.create', compact('anggotas', 'bukus'));
    }

    // Menyimpan peminjaman
    public function store(Request $request)
    {
        $data = $request->validate([
            'id_anggota' => 'required|exists:anggotas,id_anggota',
            'id_buku' => 'required|exists:bukus,id_buku',
            'jumlah' => 'required|integer|min:1|max:3',
            'tanggal_pinjam' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        DB::transaction(function () use ($data) {

            $jumlahAktif = Peminjaman::where('id_anggota', $data['id_anggota'])
                ->where('status', 'dipinjam')
                ->with('detailPeminjamans')
                ->get()
                ->sum(function ($peminjaman) {
                    return $peminjaman->detailPeminjamans->sum('jumlah');
                });

            if ($jumlahAktif + $data['jumlah'] > 3) {
                throw ValidationException::withMessages([
                    'id_anggota' => 'Anggota hanya boleh meminjam maksimal 3 buku.',
                ]);
            }

            $buku = Buku::where('id_buku', $data['id_buku'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($buku->stok < $data['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok buku tidak mencukupi.',
                ]);
            }

            $peminjaman = Peminjaman::create([
                'id_anggota' => $data['id_anggota'],
                'tanggal_pinjam' => $data['tanggal_pinjam'],
                'tanggal_jatuh_tempo' => $data['tanggal_jatuh_tempo'],
                'status' => 'dipinjam',
            ]);

            $peminjaman->detailPeminjamans()->create([
                'id_buku' => $data['id_buku'],
                'jumlah' => $data['jumlah'],
                'denda' => 0,
            ]);

            $buku->decrement('stok', $data['jumlah']);
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil ditambahkan.');
    }

        public function storeAnggota(Request $request)
    {
        $data = $request->validate([
            'id_buku' => 'required|exists:bukus,id_buku',
            'jumlah' => 'required|integer|min:1|max:3',
        ]);

        $anggota = $request->user()->anggota;

        if (!$anggota) {
            abort(404, 'Data anggota tidak ditemukan.');
        }

        $jumlahAktif = Peminjaman::where('id_anggota', $anggota->id_anggota)
            ->where('status', 'dipinjam')
            ->with('detailPeminjamans')
            ->get()
            ->sum(fn ($peminjaman) => $peminjaman->detailPeminjamans->sum('jumlah'));

        $jumlahMenunggu = Peminjaman::where('id_anggota', $anggota->id_anggota)
            ->where('status', 'menunggu')
            ->with('detailPeminjamans')
            ->get()
            ->sum(fn ($peminjaman) => $peminjaman->detailPeminjamans->sum('jumlah'));

        if ($jumlahAktif + $jumlahMenunggu + $data['jumlah'] > 3) {
            return back()->with('error', 'Maksimal pengajuan dan peminjaman adalah 3 buku.');
        }

        $buku = Buku::findOrFail($data['id_buku']);

        if ($buku->stok < $data['jumlah']) {
            return back()->with('error', 'Stok buku tidak mencukupi.');
        }

        DB::transaction(function () use ($data, $anggota) {
            $peminjaman = Peminjaman::create([
                'id_anggota' => $anggota->id_anggota,
                'tanggal_pinjam' => Carbon::today(),
                'tanggal_jatuh_tempo' => Carbon::today()->addDays(7),
                'status' => 'menunggu',
            ]);

            $peminjaman->detailPeminjamans()->create([
                'id_buku' => $data['id_buku'],
                'jumlah' => $data['jumlah'],
                'denda' => 0,
            ]);
        });

        return back()->with('success', 'Pengajuan peminjaman berhasil dikirim. Menunggu persetujuan Admin.');
    }

        // Menyetujui pengajuan anggota
        public function approve(string $id)
        {
        DB::transaction(function () use ($id) {
        $peminjaman = Peminjaman::with('detailPeminjamans')
            ->lockForUpdate()
            ->findOrFail($id);

        if ($peminjaman->status !== 'menunggu') {
            throw ValidationException::withMessages([
                'status' => 'Pengajuan ini sudah diproses.',
            ]);
        }

        $jumlahAktif = Peminjaman::where('id_anggota', $peminjaman->id_anggota)
            ->where('status', 'dipinjam')
            ->with('detailPeminjamans')
            ->get()
            ->sum(fn ($p) => $p->detailPeminjamans->sum('jumlah'));

        $jumlahPengajuan = $peminjaman->detailPeminjamans->sum('jumlah');

        if ($jumlahAktif + $jumlahPengajuan > 3) {
            throw ValidationException::withMessages([
                'status' => 'Batas maksimal peminjaman anggota adalah 3 buku.',
            ]);
        }

        foreach ($peminjaman->detailPeminjamans as $detail) {
            $buku = Buku::where('id_buku', $detail->id_buku)
                ->lockForUpdate()
                ->firstOrFail();

            if ($buku->stok < $detail->jumlah) {
                throw ValidationException::withMessages([
                    'status' => 'Stok ' . $buku->judul_buku . ' tidak mencukupi.',
                ]);
            }

            $buku->decrement('stok', $detail->jumlah);
        }

            $peminjaman->update([
                'status' => 'dipinjam',
                'tanggal_pinjam' => Carbon::today(),
                'tanggal_jatuh_tempo' => Carbon::today()->addDays(7),
            ]);
        });

        return back()->with('success', 'Pengajuan berhasil disetujui.');
        }

        // Menolak pengajuan anggota
        public function reject(string $id)
        {
            $peminjaman = Peminjaman::findOrFail($id);

            if ($peminjaman->status !== 'menunggu') {
                return back()->with('error', 'Pengajuan sudah diproses.');
            }

            $peminjaman->update([
                'status' => 'ditolak',
            ]);

            return back()->with('success', 'Pengajuan berhasil ditolak.');
        }

    // Menampilkan detail peminjaman
    public function show(string $id)
    {
        $peminjaman = Peminjaman::with([
            'anggota',
            'detailPeminjamans.buku'
        ])->findOrFail($id);

        return view('admin.peminjaman.show', compact('peminjaman'));
    }

    // Menampilkan halaman edit
    public function edit(string $id)
    {
        $peminjaman = Peminjaman::with([
            'anggota',
            'detailPeminjamans.buku'
        ])->findOrFail($id);

        return view('admin.peminjaman.edit', compact('peminjaman'));
    }

    // Memproses pengembalian buku
    public function update(Request $request, string $id)
    {
        $peminjaman = Peminjaman::with([
            'detailPeminjamans.buku'
        ])->findOrFail($id);

        if ($peminjaman->status !== 'dipinjam') {
        return back()->with('error', 'Hanya peminjaman aktif yang bisa dikembalikan.');
        }

        DB::transaction(function () use ($peminjaman) {

            $tanggalKembali = Carbon::today();
            $jatuhTempo = Carbon::parse($peminjaman->tanggal_jatuh_tempo);

            $terlambat = $tanggalKembali->greaterThan($jatuhTempo)
            ? (int) $jatuhTempo->diffInDays($tanggalKembali)
            : 0;

            foreach ($peminjaman->detailPeminjamans as $detail) {

                $detail->update([
                    'denda' => $terlambat * 1000 * $detail->jumlah,
                ]);

                $detail->buku()->increment('stok', $detail->jumlah);
            }

            $peminjaman->update([
                'tanggal_kembali' => $tanggalKembali,
                'status' => 'dikembalikan',
            ]);
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Buku berhasil dikembalikan dan denda telah dihitung.');
    }

    // Menghapus data peminjaman
    public function destroy(string $id)
    {
        $peminjaman = Peminjaman::with('detailPeminjamans')
            ->findOrFail($id);

        if ($peminjaman->status == 'dipinjam') {
            return back()->with('error', 'Peminjaman aktif tidak bisa dihapus.');
        }

        $peminjaman->detailPeminjamans()->delete();
        $peminjaman->delete();

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }
}
