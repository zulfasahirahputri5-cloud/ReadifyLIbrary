<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'     => 'Administrator Readify',
            'email'    => 'admin@gmail.com',
            'password' => Hash::make('admin123'), // Password kamu nanti: admin123
            'role'     => 'admin',
        ]);
    }
}