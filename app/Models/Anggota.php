<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    protected $primaryKey = 'id_anggota';

    protected $fillable = [
        'user_id',
        'nama_anggota',
        'no_telp',
        'alamat',
    ];

    public function peminjamans()
    {   
    return $this->hasMany(Peminjaman::class, 'id_anggota', 'id_anggota');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}