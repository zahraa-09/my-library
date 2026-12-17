<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::with(['kategori', 'penerbit'])
            ->latest()
            ->paginate(8);

        return response()->json([
            'success' => true,
            'message' => 'Data buku berhasil diambil',
            'data' => $buku
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kategori' => 'required|exists:kategoris,id_kategori',
            'id_penerbit' => 'required|exists:penerbits,id_penerbit',
            'judul_buku' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'tahun_terbit' => 'nullable|integer',
            'stok' => 'required|integer|min:0',
        ]);

        $buku = Buku::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil ditambahkan',
            'data' => $buku
        ], 201);
    }

    public function show(string $id)
    {
        $buku = Buku::with(['kategori', 'penerbit'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $buku
        ]);
    }

    public function update(Request $request, string $id)
    {
        $buku = Buku::findOrFail($id);

        $validated = $request->validate([
            'id_kategori' => 'sometimes|required|exists:kategoris,id_kategori',
            'id_penerbit' => 'sometimes|required|exists:penerbits,id_penerbit',
            'judul_buku' => 'sometimes|required|string|max:255',
            'penulis' => 'sometimes|required|string|max:255',
            'tahun_terbit' => 'nullable|integer',
            'stok' => 'sometimes|required|integer|min:0',
        ]);

        $buku->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil diperbarui',
            'data' => $buku
        ]);
    }

    public function destroy(string $id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil dihapus'
        ]);
    }
}
