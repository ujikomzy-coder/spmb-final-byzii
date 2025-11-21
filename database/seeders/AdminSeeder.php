<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Admin utama
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@smkbaktinusantara.sch.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);

        // Verifikator
        User::create([
            'name' => 'Verifikator',
            'email' => 'verifikator@smkbaktinusantara.sch.id',
            'password' => Hash::make('verifikator123'),
            'role' => 'verifikator'
        ]);

        // Keuangan
        User::create([
            'name' => 'Staff Keuangan',
            'email' => 'keuangan@smkbaktinusantara.sch.id',
            'password' => Hash::make('keuangan123'),
            'role' => 'keuangan'
        ]);

        // Kepala Sekolah
        User::create([
            'name' => 'Kepala Sekolah',
            'email' => 'kepsek@smkbaktinusantara.sch.id',
            'password' => Hash::make('kepsek123'),
            'role' => 'kepsek'
        ]);
    }
}