<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Membuat Akun Admin Otomatis
        User::create([
            'name' => 'Admin Firgi',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345678'), // Passwordnya 12345678
            'role' => 'admin',
            'expired_at' => Carbon::now()->addYears(5), // Akun admin diset lama biar ga expired
        ]);

    }
}