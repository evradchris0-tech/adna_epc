<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $users = [
            [
                'firstname' => 'Marie',
                'lastname' => 'Ngounou',
                'email' => 'marie.ngounou@adna-epc.com',
                'phone' => '+237677123456',
                'profil' => 'admin',
                'description' => 'Administratrice générale',
                'password' => Hash::make('password123'),
                'email_verified_at' => now()
            ],
            [
                'firstname' => 'Jean',
                'lastname' => 'Mballa',
                'email' => 'jean.mballa@adna-epc.com',
                'phone' => '+237699234567',
                'profil' => 'gestionnaire',
                'description' => 'Gestionnaire des associations',
                'password' => Hash::make('password123'),
                'email_verified_at' => now()
            ],
            [
                'firstname' => 'Grace',
                'lastname' => 'Fotso',
                'email' => 'grace.fotso@adna-epc.com',
                'phone' => '+237655345678',
                'profil' => 'tresorier',
                'description' => 'Trésorière paroissiale',
                'password' => Hash::make('password123'),
                'email_verified_at' => now()
            ],
            [
                'firstname' => 'Paul',
                'lastname' => 'Kamdem',
                'email' => 'paul.kamdem@adna-epc.com',
                'phone' => '+237666456789',
                'profil' => 'secretaire',
                'description' => 'Secrétaire paroissial',
                'password' => Hash::make('password123'),
                'email_verified_at' => now()
            ],
            [
                'firstname' => 'Elisabeth',
                'lastname' => 'Tchouate',
                'email' => 'elisabeth.tchouate@adna-epc.com',
                'phone' => '+237688567890',
                'profil' => 'gestionnaire',
                'description' => 'Responsable des femmes',
                'password' => Hash::make('password123'),
                'email_verified_at' => now()
            ]
        ];

        foreach ($users as $userData) {
            $user = User::create($userData);
            
            // Attribuer les rôles selon le profil
            switch ($userData['profil']) {
                case 'admin':
                    $user->assignRole('admin');
                    break;
                case 'gestionnaire':
                    $user->assignRole('gestionnaire');
                    break;
                case 'tresorier':
                    $user->assignRole('tresorier');
                    break;
                case 'secretaire':
                    $user->assignRole('secretaire');
                    break;
            }
        }

        // Attribuer le rôle super_admin à l'utilisateur existant
        $superAdmin = User::where('email', 'admin@adna-epc.com')->first();
        if ($superAdmin) {
            $superAdmin->assignRole('super_admin');
        }
    }
}