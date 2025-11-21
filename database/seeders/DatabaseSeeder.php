<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Seed jurusan first
        $this->call(JurusanSeeder::class);
        
        // Create admin users
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@smkbaktinusantara.sch.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'email_verified_at' => now()
        ]);

        User::create([
            'name' => 'Kepala Sekolah',
            'email' => 'kepsek@smkbaktinusantara.sch.id',
            'password' => Hash::make('kepsek123'),
            'role' => 'kepsek',
            'email_verified_at' => now()
        ]);

        User::create([
            'name' => 'Staff Keuangan',
            'email' => 'keuangan@smkbaktinusantara.sch.id',
            'password' => Hash::make('keuangan123'),
            'role' => 'keuangan',
            'email_verified_at' => now()
        ]);

        User::create([
            'name' => 'Verifikator',
            'email' => 'verifikator@smkbaktinusantara.sch.id',
            'password' => Hash::make('verifikator123'),
            'role' => 'verifikator',
            'email_verified_at' => now()
        ]);
    }
}