<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // Penting untuk memanggil model User
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name'     => 'Admin Peminjaman',
                'password' => Hash::make('password123'),
            ]
        );
    }
}