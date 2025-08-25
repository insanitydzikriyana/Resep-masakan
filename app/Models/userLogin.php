<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserLogin extends Model
{
    use HasFactory;

    protected $table = 'user_login';      // nama tabel
    protected $primaryKey = 'id_user';    // primary key custom
    protected $fillable = ['email', 'nama', 'password'];
}
