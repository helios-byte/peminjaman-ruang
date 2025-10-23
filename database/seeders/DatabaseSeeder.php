<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin default
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Petugas default
        User::create([
            'name' => 'Petugas 1',
            'email' => 'petugas@example.com',
            'password' => Hash::make('petugas123'),
            'role' => 'petugas',
        ]);

        // Peminjam dummy
        User::create([
            'name' => 'User Peminjam',
            'email' => 'user@example.com',
            'password' => Hash::make('user123'),
            'role' => 'peminjam',
        ]);
    }
}
