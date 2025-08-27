<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    use HasFactory;

    protected $table = 'resep';
    protected $primaryKey = 'id_resep';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'nama_makanan',
        'asal_makanan',
        'deskripsi',
        'gambar',
    ];

    // Relasi ke UserLogin (setiap resep dimiliki oleh 1 user)
    public function user()
    {
        return $this->belongsTo(UserLogin::class, 'id_user', 'id');
    }
}
