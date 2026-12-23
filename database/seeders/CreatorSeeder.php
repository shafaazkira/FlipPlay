<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class CreatorSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Creator Studio',
            'email' => 'creator@gmail.com',
            'password' => bcrypt('password123'),
            'role' => 'creator',
        ]);
    } 
} 