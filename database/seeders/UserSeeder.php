<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // hanya 1 data jika dengan create
        User::create([
            // User default (misalnya admin)
            'name' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'), // default password
            'role' => 'admin', // set role sebagai admin
        ]);
        
        // banyak data jika dengan insert
        User::insert([
            [
            'name' => 'putra',
            'email' => 'putra@example.com',
            'password' => Hash::make('putra123'), // default password
            'role' => 'user', // set role sebagai admin
            ],
            [
                'name' => 'user',
                'email' => 'user@example.com',
                'password' => Hash::make('user123'), // default password
                'role' => 'user', // set role sebagai user
            ],
        ],
    );
    }
}
