<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
    Schema::create('bukus', function (Blueprint $table) {
        $table->id('id_buku');
        $table->unsignedBigInteger('id_kategori');
        $table->unsignedBigInteger('id_penerbit');
        $table->string('judul_buku');
        $table->string('penulis');
        $table->year('tahun_terbit')->nullable();
        $table->unsignedInteger('stok')->default(0);
        $table->string('cover')->nullable();
        $table->timestamps();

        $table->foreign('id_kategori')->references('id_kategori')->on('kategoris')->onDelete('cascade');
        $table->foreign('id_penerbit')->references('id_penerbit')->on('penerbits')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
};
