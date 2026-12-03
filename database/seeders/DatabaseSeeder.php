<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    // 1. Admin mayor de edad
    \App\Models\User::create([
        'name' => 'Admin Boss',
        'email' => 'admin@resort.com',
        'password' => bcrypt('password'),
        'is_admin' => true,
        'age' => 35
    ]);

    // 2. Usuario normal mayor de edad
    \App\Models\User::create([
        'name' => 'Adult Client',
        'email' => 'adulto@resort.com',
        'password' => bcrypt('password'),
        'is_admin' => false,
        'age' => 25
    ]);

    // 3. Usuario normal menor de edad
    \App\Models\User::create([
        'name' => 'Young Client',
        'email' => 'menor@resort.com',
        'password' => bcrypt('password'),
        'is_admin' => false,
        'age' => 16
    ]);
}
}
