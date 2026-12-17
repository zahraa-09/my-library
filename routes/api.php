<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BukuController;
use App\Models\Buku;
use App\Models\Peminjaman;

Route::prefix('v1')->group(function () {

    Route::get('/ringkasan', function () {
        return response()->json([
            'success' => true,
            'message' => 'Ringkasan perpustakaan berhasil diambil',
            'data' => [
                'total_buku' => Buku::count(),
                'total_stok' => Buku::sum('stok'),
                'buku_tersedia' => Buku::where('stok', '>', 0)->count(),
                'peminjaman_aktif' => Peminjaman::where('status', 'dipinjam')->count(),
            ]
        ]);
    });

    Route::apiResource('bukus', BukuController::class);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
