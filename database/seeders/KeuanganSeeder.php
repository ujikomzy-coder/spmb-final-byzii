<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class KeuanganSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Keuangan SPMB',
            'email' => 'keuangan@smkbn666.sch.id',
            'password' => Hash::make('keuangan123'),
            'role' => 'keuangan',
            'email_verified_at' => now(),
        ]);
    }
}