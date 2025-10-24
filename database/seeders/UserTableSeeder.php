<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'name' => 'P3KUM',
            'email' => 'p3kum@example.com',
            'password' => Hash::make('password'),
            'role' => 'anggota',
            'is_admin' => false,
        ]);

        User::create([
            'name' => 'PENTA',
            'email' => 'penta@example.com',
            'password' => Hash::make('password'),
            'role' => 'anggota',
            'is_admin' => false,
        ]);

        User::create([
            'name' => 'SEKRETARIAT',
            'email' => 'sekretariat@example.com',
            'password' => Hash::make('password'),
            'role' => 'anggota',
            'is_admin' => false,
        ]);
        
        User::create([
            'name' => 'PENDAMPING',
            'email' => 'pendamping@example.com',
            'password' => Hash::make('password'),
            'role' => 'anggota',
            'is_admin' => false,
        ]);

        User::create([
            'name' => 'HI',
            'email' => 'hi@example.com',
            'password' => Hash::make('password'),
            'role' => 'anggota',
            'is_admin' => false,
        ]);
        
        User::create([
            'name' => 'LEMBAGA',
            'email' => 'lembaga@example.com',
            'password' => Hash::make('password'),
            'role' => 'anggota',
            'is_admin' => false,
        ]);
    }
}