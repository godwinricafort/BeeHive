<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Create (or update) the Admin Account
        User::updateOrCreate(
            ['email' => 'admin@beehive.com'], // <-- 1. YOUR ADMIN EMAIL
            [
                'name' => 'Beehive Admin',
                'password' => Hash::make('adminbhive'), // <-- 2. YOUR ADMIN PASSWORD
                'is_admin' => true,
                'email_verified_at' => now(), // Auto-verify the admin
                'is_student_verified' => true, // Admins are always verified
            ]
        );
    }
}