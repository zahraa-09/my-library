<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penerbit extends Model
{
    protected $primaryKey = 'id_penerbit';

    protected $fillable = [
        'nama_penerbit',
        'alamat',
    ];

    public function bukus()
    {
    return $this->hasMany(Buku::class, 'id_penerbit', 'id_penerbit');
    }
}