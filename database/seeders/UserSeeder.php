<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Buat Akun Admin
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@sekolah.com', // Email dummy saja
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Buat Akun Guru
        User::create([
            'name' => 'Guru Piket',
            'username' => 'guru',
            'email' => 'guru@sekolah.com', // Email dummy saja
            'password' => Hash::make('guru123'),
            'role' => 'guru',
        ]);
    }
}