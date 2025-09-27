<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('slug', 'super_admin')->first();
        $teacherRole = Role::where('slug', 'teacher')->first();
        $studentRole = Role::where('slug', 'student')->first();

        // Admin user
        User::firstOrCreate(
            ['email' => 'admin@islamiclms.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
                'email_verified_at' => now(),
            ]
        );

        // Teacher user
        User::firstOrCreate(
            ['email' => 'teacher@islamiclms.com'],
            [
                'name' => 'Teacher User',
                'password' => Hash::make('password'),
                'role_id' => $teacherRole->id,
                'email_verified_at' => now(),
            ]
        );

        // Student user
        User::firstOrCreate(
            ['email' => 'student@islamiclms.com'],
            [
                'name' => 'Student User',
                'password' => Hash::make('password'),
                'role_id' => $studentRole->id,
                'email_verified_at' => now(),
            ]
        );
    }
}