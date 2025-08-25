<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
       use HasFactory;

    protected $table = 'resep';        // nama tabel
    protected $primaryKey = 'id_resep'; // primary key custom

    protected $fillable = ['deskripsi', 'asal_makanan', 'nama_makanan'];
}
