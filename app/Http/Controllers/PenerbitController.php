<?php

namespace App\Http\Controllers;

use App\Models\Penerbit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenerbitController extends Controller
{
    public function index()
    {
        $penerbits = Penerbit::latest()->paginate(10);
        return view('penerbit.index', compact('penerbits'));
    }

    public function create()
    {
        return view('penerbit.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_penerbit' => 'required|string|max:255|unique:penerbits,nama_penerbit',
            'alamat' => 'nullable|string',
        ]);

        Penerbit::create($data);

        return redirect()->route('penerbit.index')
            ->with('success', 'Penerbit berhasil ditambahkan.');
    }

    public function show(Penerbit $penerbit)
    {
        $penerbit->load('bukus');
        return view('penerbit.show', compact('penerbit'));
    }

    public function edit(Penerbit $penerbit)
    {
        return view('penerbit.edit', compact('penerbit'));
    }

    public function update(Request $request, Penerbit $penerbit)
    {
        $data = $request->validate([
            'nama_penerbit' => [
                'required',
                'string',
                'max:255',
                Rule::unique('penerbits', 'nama_penerbit')->ignore($penerbit->id_penerbit, 'id_penerbit'),
            ],
            'alamat' => 'nullable|string',
        ]);

        $penerbit->update($data);

        return redirect()->route('penerbit.index')
            ->with('success', 'Penerbit berhasil diperbarui.');
    }

    public function destroy(Penerbit $penerbit)
    {
        if ($penerbit->bukus()->exists()) {
            return redirect()->route('penerbit.index')
                ->with('error', 'Penerbit tidak bisa dihapus karena masih digunakan oleh buku.');
        }

        $penerbit->delete();

        return redirect()->route('penerbit.index')
            ->with('success', 'Penerbit berhasil dihapus.');
    }
}
