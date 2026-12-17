<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BukuApiTest extends TestCase
{
    use RefreshDatabase;

    private $kategori;
    private $penerbit;

    protected function setUp(): void
    {
        parent::setUp();

        $this->kategori = DB::table('kategoris')->insertGetId([
            'nama_kategori' => 'Novel',
            'created_at' => now(),
            'updated_at' => now(),
        ], 'id_kategori');

        $this->penerbit = DB::table('penerbits')->insertGetId([
            'nama_penerbit' => 'Gramedia',
            'created_at' => now(),
            'updated_at' => now(),
        ], 'id_penerbit');
    }

    private function buatBuku()
    {
        $response = $this->postJson('/api/v1/bukus', [
            'id_kategori' => $this->kategori,
            'id_penerbit' => $this->penerbit,
            'judul_buku' => 'Buku Pengujian',
            'penulis' => 'Ananda',
            'tahun_terbit' => 2025,
            'stok' => 5,
        ]);

        $response->assertCreated();

        return $response->json('data.id_buku');
    }

    public function test_menampilkan_daftar_buku(): void
    {
        $this->getJson('/api/v1/bukus')
            ->assertOk()
            ->assertJson(['success' => true]);
    }

    public function test_menampilkan_ringkasan_perpustakaan(): void
    {
        $this->getJson('/api/v1/ringkasan')
            ->assertOk()
            ->assertJson(['success' => true]);
    }

    public function test_menambahkan_buku(): void
    {
        $this->postJson('/api/v1/bukus', [
            'id_kategori' => $this->kategori,
            'id_penerbit' => $this->penerbit,
            'judul_buku' => 'Buku Baru',
            'penulis' => 'Ananda',
            'tahun_terbit' => 2025,
            'stok' => 5,
        ])->assertCreated();
    }

    public function test_validasi_buku_tidak_lengkap(): void
    {
        $this->postJson('/api/v1/bukus', [
            'judul_buku' => 'Buku Tanpa Data Lengkap',
        ])->assertUnprocessable();
    }

    public function test_menampilkan_detail_buku(): void
    {
        $id = $this->buatBuku();

        $this->getJson("/api/v1/bukus/$id")
            ->assertOk();
    }

    public function test_memperbarui_buku(): void
    {
        $id = $this->buatBuku();

        $this->putJson("/api/v1/bukus/$id", [
            'judul_buku' => 'Buku Diperbarui',
            'stok' => 8,
        ])->assertOk();
    }

    public function test_menghapus_buku(): void
    {
        $id = $this->buatBuku();

        $this->deleteJson("/api/v1/bukus/$id")
            ->assertOk();
    }
}
