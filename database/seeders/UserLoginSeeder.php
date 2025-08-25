<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\UserLogin; // panggil model
use Illuminate\Support\Facades\Hash;

class UserLoginSeeder extends Seeder
{
    public function run(): void
    {
        UserLogin::create([
            'email' => 'admin@mail.com',
            'nama' => 'Administrator',
            'password' => Hash::make('123456'), // password: 123456
        ]);
    }
}
