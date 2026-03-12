<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Membuat Akun Administrator
        User::create([
            'username' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'), // Password default: password123
            'nama_lengkap' => 'Admin Perpustakaan',
            'alamat' => 'Perpustakaan Merdeka',
            'role' => 'administrator'
        ]);

        // 2. Membuat Akun Petugas (Sebagai tambahan)
        User::create([
            'username' => 'petugas',
            'email' => 'petugas@gmail.com',
            'password' => Hash::make('petugas123'), // Password default: password123
            'nama_lengkap' => 'Petugas Perpuustakaan',
            'alamat' => 'Meja Layanan Perpustakaan',
            'role' => 'petugas'
        ]);
    }
}