<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    // Nama tabel
    protected $table = 'resep';

    // Primary key
    protected $primaryKey = 'id_resep';

    // Kalau bukan auto-increment (misalnya UUID), set false
    public $incrementing = true;

    // Kalau primary key bukan integer, ganti jadi string
    protected $keyType = 'int';

    // Tabelmu gak ada created_at & updated_at → disable timestamps
    public $timestamps = false;

    // Kolom yang bisa diisi massal
    protected $fillable = [
        'id_user',
        'nama_makanan',
        'asal_makanan',
        'deskripsi',
        'gambar',
    ];
}
