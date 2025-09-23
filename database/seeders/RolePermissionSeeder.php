<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Créer les permissions
        $permissions = [
            'view-users', 'create-users', 'edit-users', 'delete-users',
            'view-paroissiens', 'create-paroissiens', 'edit-paroissiens', 'delete-paroissiens',
            'view-associations', 'create-associations', 'edit-associations', 'delete-associations',
            'view-engagements', 'create-engagements', 'edit-engagements', 'delete-engagements',
            'view-cotisations', 'create-cotisations', 'edit-cotisations', 'delete-cotisations',
            'view-versements', 'create-versements', 'edit-versements', 'delete-versements',
            'view-offrandes', 'create-offrandes', 'edit-offrandes', 'delete-offrandes',
            'view-reports', 'export-data', 'manage-system'
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Créer les rôles
        $superAdmin = Role::create(['name' => 'super_admin']);
        $admin = Role::create(['name' => 'admin']);
        $gestionnaire = Role::create(['name' => 'gestionnaire']);
        $tresorier = Role::create(['name' => 'tresorier']);
        $secretaire = Role::create(['name' => 'secretaire']);

        // Attribuer toutes les permissions au super admin
        $superAdmin->givePermissionTo(Permission::all());

        // Admin - presque tout sauf la gestion système
        $admin->givePermissionTo([
            'view-users', 'create-users', 'edit-users',
            'view-paroissiens', 'create-paroissiens', 'edit-paroissiens', 'delete-paroissiens',
            'view-associations', 'create-associations', 'edit-associations',
            'view-engagements', 'create-engagements', 'edit-engagements',
            'view-cotisations', 'create-cotisations', 'edit-cotisations',
            'view-versements', 'create-versements', 'edit-versements',
            'view-offrandes', 'create-offrandes', 'edit-offrandes',
            'view-reports', 'export-data'
        ]);

        // Gestionnaire - gestion des paroissiens et associations
        $gestionnaire->givePermissionTo([
            'view-paroissiens', 'create-paroissiens', 'edit-paroissiens',
            'view-associations', 'view-engagements', 'create-engagements', 'edit-engagements',
            'view-reports'
        ]);

        // Trésorier - gestion financière
        $tresorier->givePermissionTo([
            'view-paroissiens', 'view-cotisations', 'create-cotisations', 'edit-cotisations',
            'view-versements', 'create-versements', 'edit-versements',
            'view-offrandes', 'create-offrandes', 'edit-offrandes',
            'view-reports', 'export-data'
        ]);

        // Secrétaire - lecture et saisie de base
        $secretaire->givePermissionTo([
            'view-paroissiens', 'create-paroissiens', 'edit-paroissiens',
            'view-associations', 'view-engagements', 'view-cotisations', 'view-versements',
            'view-reports'
        ]);
    }
}