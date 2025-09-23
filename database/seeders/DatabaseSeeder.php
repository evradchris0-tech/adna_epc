<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            RolePermissionSeeder::class,
            AssociationSeeder::class,
            UserSeeder::class,
            ParoissiensSeeder::class,
            EngagementSeeder::class,
            CotisationSeeder::class,
            VersementSeeder::class,
            OffrandeSeeder::class,
            GestionnaireSeeder::class,
        ]);
    }
}