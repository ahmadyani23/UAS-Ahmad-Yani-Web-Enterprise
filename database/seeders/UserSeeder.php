<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Membuat user dummy untuk testing
        User::create([
            'name' => 'Test User',
            'email' => 'user@gmail.com',
            'password' => Hash::make('password123'), // password minimal 8 karakter
        ]);

        User::create([
            'name' => 'Admin Panda',
            'email' => 'admin@sleepypanda.com',
            'password' => Hash::make('admin12345'),
        ]);
    }
}