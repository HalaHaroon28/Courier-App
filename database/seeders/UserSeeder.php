<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'usertype' => 'admin',
        ]);
        User::create([
            'name' => 'User',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'usertype' => 'user',
        ]);
        User::create([
            'name' => 'Rider',
            'email' => 'rider@example.com',
            'password' => Hash::make('password123'),
            'usertype' => 'rider',
        ]);

        User::create([
            'name' => 'Hala Rider',
            'email' => 'halaharoon56@gmail.com',
            'password' => Hash::make('password123'),
            'usertype' => 'rider',
        ]);
    }
}