<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Member;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@library.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create Librarian
        User::create([
            'name' => 'Petugas Perpustakaan',
            'email' => 'librarian@library.com',
            'password' => Hash::make('password'),
            'role' => 'librarian',
            'phone' => '081234567890',
            'is_active' => true,
        ]);

        // Create Member
        $memberUser = User::create([
            'name' => 'Anggota Perpustakaan',
            'email' => 'member@library.com',
            'password' => Hash::make('password'),
            'role' => 'member',
            'is_active' => true,
        ]);

        // Create Member Data
        Member::create([
            'user_id' => $memberUser->id,
            'member_code' => 'MBR' . str_pad('1', 5, '0', STR_PAD_LEFT),
            'student_id' => '301220037',
            'join_date' => now(),
            'expired_date' => now()->addYear(),
            'status' => 'active',
            'max_borrow' => 3,
            'current_borrow' => 0,
            'total_fines' => 0,
        ]);
    }
}
