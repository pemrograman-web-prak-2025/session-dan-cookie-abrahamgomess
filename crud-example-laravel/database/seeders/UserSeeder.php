<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Sistem',
            'email' => 'admin@peminjaman.com',
            'password' => Hash::make('password123'),
            'phone' => '081234567890',
            'address' => 'Jl. Admin No. 1, Jakarta',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Ahmad Wijaya',
            'email' => 'ahmad@peminjaman.com',
            'password' => Hash::make('password123'),
            'phone' => '084567890123',
            'address' => 'Jl. Gatot Subroto No. 20, Medan',
            'role' => 'user',
        ]);

        User::create([
            'name' => 'Rina Kusuma',
            'email' => 'rina@peminjaman.com',
            'password' => Hash::make('password123'),
            'phone' => '085678901234',
            'address' => 'Jl. Ahmad Yani No. 15, Yogyakarta',
            'role' => 'user',
        ]);
    }
}
