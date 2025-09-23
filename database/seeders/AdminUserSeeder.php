<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'firstname' => 'Super',
            'lastname' => 'Admin',
            'email' => 'admin@adna-epc.com',
            'phone' => '+237655746714',
            'profil' => 'super_admin',
            'description' => 'Administrateur principal du système ADNA EPC',
            'password' => Hash::make('Admin@123'),
            'email_verified_at' => now(),
        ]);
    }
}