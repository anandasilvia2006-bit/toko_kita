<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Pustakawan',
            'email' => 'pustakawan@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'pustakawan',
        ]);

        User::create([
            'name' => 'Anggota',
            'email' => 'anggota@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'anggota',
        ]);

         User::create([
            'name' => 'Customer',
            'email' => 'customer@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);
    }
}