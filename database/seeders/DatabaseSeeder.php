<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun admin/petugas default untuk login ke SIMPUS.
        // GANTI password ini sebelum submit / deploy ke publik!
        \App\Models\User::firstOrCreate(
            ['email' => 'admin@simpus.test'],
            [
                'name' => 'Admin Perpustakaan',
                'password' => \Illuminate\Support\Facades\Hash::make('password123'),
            ]
        );
    }
}
