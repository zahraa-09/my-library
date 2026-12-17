
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\PeminjamanController;

use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('anggota.dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


    // ================= ADMIN =================

    Route::middleware('role:admin')->group(function () {

        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        // CRUD Buku
        Route::resource('buku', BukuController::class);

        // CRUD Kategori
        Route::resource('kategori', KategoriController::class);

        // CRUD Penerbit
        Route::resource('penerbit', PenerbitController::class);

        // CRUD Peminjaman
        Route::resource('peminjaman', PeminjamanController::class);

        Route::post('/peminjaman/{id}/setujui', [PeminjamanController::class, 'approve'])
        ->name('peminjaman.approve');

        Route::post('/peminjaman/{id}/tolak', [PeminjamanController::class, 'reject'])
        ->name('peminjaman.reject');


        // Data Anggota
        Route::get('/admin/anggota', function () {
            $anggotas = Anggota::with('user')->latest()->paginate(10);

            return view('admin.anggota.index', compact('anggotas'));
        })->name('anggota.index');

        // Edit Anggota
        Route::get('/admin/anggota/{id}/edit', function ($id) {
            $anggota = Anggota::findOrFail($id);

            return view('admin.anggota.edit', compact('anggota'));
        })->name('anggota.edit');

        // Update Anggota
        Route::put('/admin/anggota/{id}', function (\Illuminate\Http\Request $request, $id) {
            $anggota = Anggota::findOrFail($id);

            $data = $request->validate([
                'nama_anggota' => 'required|string|max:255',
                'no_telp' => 'required|string|max:20',
                'alamat' => 'required|string',
            ]);

            $anggota->update($data);

            return redirect()->route('anggota.index')
                ->with('success', 'Data anggota berhasil diperbarui.');
        })->name('anggota.update');

        // Hapus Anggota
        Route::delete('/admin/anggota/{id}', function ($id) {
            $anggota = Anggota::findOrFail($id);
            $anggota->delete();

            return redirect()->route('anggota.index')
                ->with('success', 'Data anggota berhasil dihapus.');
        })->name('anggota.destroy');

    });


    // ================= ANGGOTA =================

    Route::middleware('role:anggota')->group(function () {

        // Dashboard Anggota
        Route::get('/anggota/dashboard', function () {
            $anggota = Auth::user()->anggota;

            if (!$anggota) {
                abort(404, 'Data anggota tidak ditemukan.');
            }

            $totalBuku = Buku::count();

            $peminjamanAktif = Peminjaman::where('id_anggota', $anggota->id_anggota)
                ->where('status', 'dipinjam')
                ->count();

            $bukuDipinjam = DetailPeminjaman::whereHas('peminjaman', function ($query) use ($anggota) {
                $query->where('id_anggota', $anggota->id_anggota)
                    ->where('status', 'dipinjam');
            })->sum('jumlah');

            $riwayat = Peminjaman::with('detailPeminjamans.buku')
                ->where('id_anggota', $anggota->id_anggota)
                ->latest()
                ->take(4)
                ->get();

            $rekomendasi = Buku::with('kategori', 'penerbit')
                ->latest()
                ->take(4)
                ->get();

            return view('anggota.dashboard', compact(
                'anggota',
                'totalBuku',
                'peminjamanAktif',
                'bukuDipinjam',
                'riwayat',
                'rekomendasi'
            ));
        })->name('anggota.dashboard');


        // Jelajahi Buku
        Route::get('/anggota/buku', function () {
            $bukus = Buku::with('kategori', 'penerbit')
                ->latest()
                ->paginate(8);

            return view('anggota.buku', compact('bukus'));
        })->name('anggota.buku');

        Route::post('/anggota/peminjaman', [PeminjamanController::class, 'storeAnggota'])
        ->name('anggota.peminjaman.store');


        // Riwayat Peminjaman
        Route::get('/anggota/riwayat', function () {
            $anggota = Auth::user()->anggota;

            $riwayat = Peminjaman::with('detailPeminjamans.buku')
                ->where('id_anggota', $anggota->id_anggota)
                ->latest()
                ->paginate(10);

            return view('anggota.riwayat', compact('riwayat'));
        })->name('anggota.riwayat');


        // Profil Anggota
        Route::get('/anggota/profil', function () {
            $anggota = Auth::user()->anggota;

            return view('anggota.profil', compact('anggota'));
        })->name('anggota.profil');

    });

});
