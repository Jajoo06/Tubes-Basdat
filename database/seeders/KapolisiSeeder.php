<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // ⬅️ INI WAJIB
use Illuminate\Support\Facades\Hash; // ⬅️ INI WAJIB

class KapolisiSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Kapolisi',
            'email' => 'kapolisi@example.com',
            'password' => Hash::make('password123'),
            'role' => 'kapolisi',
        ]);
    }
}