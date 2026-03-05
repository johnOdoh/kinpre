<?php

namespace Database\Seeders;

use App\Enums\Departments;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'firstname' => 'Test',
            'lastname' => 'User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'department' => Departments::HR,
            'position' => 'HR Manager',
            'address' => '123 Main St, Anytown, USA',
            'state' => 'Abuja',
            'phone' => '1234567890',
            'dob' => '1990-01-01',
        ]);
    }
}
