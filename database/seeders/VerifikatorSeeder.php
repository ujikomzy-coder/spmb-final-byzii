<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class VerifikatorSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Verifikator SPMB',
            'email' => 'verifikator@smkbn666.sch.id',
            'password' => Hash::make('verifikator123'),
            'role' => 'verifikator',
            'email_verified_at' => now(),
        ]);
    }
}