<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create superadmin user
        User::create([
            'name' => 'Superadmin',
            'email' => 'superadmin@quiz.com',
            'password' => Hash::make('password123'),
            'role' => 'superadmin',
            'email_verified_at' => now(),
        ]);

        // Create sample guru user
        User::create([
            'name' => 'Guru Sains',
            'email' => 'guru.sains@quiz.com',
            'password' => Hash::make('password123'),
            'role' => 'guru',
            'email_verified_at' => now(),
        ]);

        // Create sample siswa user
        User::create([
            'name' => 'Siswa Demo',
            'email' => 'siswa@quiz.com',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
            'email_verified_at' => now(),
        ]);
    }
}
