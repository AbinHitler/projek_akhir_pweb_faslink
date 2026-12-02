<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed akun admin awal. Data fasilitas dikelola lewat menu
     * Manajemen Fasilitas agar tidak menimpa data nyata.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@faslink.test'],
            [
                'name' => 'Admin Sarpras',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }
}
