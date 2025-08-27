<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class UserLogin extends Authenticatable
{
    use HasFactory;

    protected $table = 'user_login';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nama',
        'email',
        'password',
    ];

    // Relasi ke Resep (1 user bisa punya banyak resep)
    public function resep()
    {
        return $this->hasMany(Resep::class, 'id_user', 'id');
    }
}
