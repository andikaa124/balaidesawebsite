<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@desa.test'], // kalau email sudah ada, tidak dobel
            [
                'name' => 'Admin Desa',
                'password' => Hash::make('password123'), // ganti sesuai kebutuhan
                'role' => 'admin'
            ]
        );
    }
}
