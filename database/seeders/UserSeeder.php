<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
	use Illuminate\Support\Facades\Hash; 
	use App\Models\User;
class UserSeeder extends Seeder
{
    
    public function run(): void
    {
        User::create([ 
    'name' => 'Administrator Toko', 
	'email' => 'admin@tokokita.com', 
	// Hash::make() digunakan untuk mengenkripsi password 
	// Jangan pernah menyimpan password dalam bentuk teks asli (plaintext)! 
	'password' => Hash::make('rahasia123'),  
]); 
    }
    	
}
