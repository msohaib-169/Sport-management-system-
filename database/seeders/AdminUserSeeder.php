<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Create user for authentication
        $user = User::firstOrCreate(
            [
                'email' => 'admin303@gmail.com'
            ],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin@303'),
                'email_verified_at' => now()
            ]
        );

        // Create admin record pointing to the user
        Admin::firstOrCreate(
            [
                'user_id' => $user->id
            ],
            [
                'user_id' => $user->id,
                'username' => 'admin303',
                'role' => 'admin'
            ]
        );
    }
}