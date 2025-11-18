<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'CapeAh',
            'email' => 'cape2@gmail.com',
            'password' => Hash::make('gaktaumaungapain'),
            'role' => 'admin'
        ]);
    }
}
