<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat user admin pertama
        User::create([
            'name' => 'Admin',
            'email' => 'admin@tokohebat.com',
            'password' => Hash::make('rahasia123'),
            'is_admin' => true,
        ]);
    }
}
