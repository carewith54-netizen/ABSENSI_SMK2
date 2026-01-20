<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder // <--- PERBAIKAN: JANGAN PAKE 'S', HARUS SAMA DENGAN NAMA FILE
{
    /**
     * Jalankan seed database.
     */
    public function run(): void
    {
        // Data admin default
        \App\Models\Admin::create([
            'nama' => 'Angga Saputra',
            'username' => 'anggasaputra',
            'password' => \Illuminate\Support\Facades\Hash::make('angga123'),
            'level' => 'admin',
            'id_admin' => (string) \Illuminate\Support\Str::uuid(),
        ]);
    }
}
