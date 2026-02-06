<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'admin@gmail.com',
        ], [
            'name' => 'Mr. Lee',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
            'approved' => true,
            'is_super' => false,
        ]);

        // Super admin account you requested
        User::updateOrCreate([
            'email' => 'ali@gmail.com',
        ], [
            'name' => 'Ali (Super Admin)',
            'password' => Hash::make('ali12345'),
            'role' => 'admin',
            'approved' => true,
            'is_super' => true,
        ]);
    }
}
