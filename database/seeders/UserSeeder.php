<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin Panitia
        User::create([
            'name' => 'Admin Panitia',
            'email' => 'admin@baktinusantara666.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'admin'
        ]);

        // Verifikator
        User::create([
            'name' => 'Verifikator',
            'email' => 'verifikator@baktinusantara666.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'verifikator'
        ]);

        // Keuangan
        User::create([
            'name' => 'Keuangan',
            'email' => 'keuangan@baktinusantara666.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'keuangan'
        ]);

        // Kepsek
        User::create([
            'name' => 'Kepala Sekolah',
            'email' => 'kepsek@baktinusantara666.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'kepsek'
        ]);
    }
}