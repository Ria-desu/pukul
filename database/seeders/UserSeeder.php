<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat akun Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_admin' => true,
        ]);

        // Buat akun Anggota
        User::create([
            'name' => 'Anggota User',
            'email' => 'anggota@example.com',
            'password' => Hash::make('password'),
            'role' => 'anggota',
            'is_admin' => false,
        ]);
    }
}
