<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Paroissien;
use App\Models\Associations;
use Illuminate\Support\Facades\DB;

echo "🚀 CRÉATION DE DONNÉES DE TEST\n";
echo "==============================\n\n";

try {
    DB::beginTransaction();

    // 1. Créer des associations de test
    echo "1. Création des associations...\n";
    $associations = [
        ['name' => 'Chorale Sainte-Cécile', 'sigle' => 'CSC'],
        ['name' => 'Légion de Marie', 'sigle' => 'LDM'],
        ['name' => 'Jeunesse Catholique', 'sigle' => 'JC'],
        ['name' => 'Conseil Paroissial', 'sigle' => 'CP'],
    ];

    $createdAssociations = [];
    foreach ($associations as $assocData) {
        $assoc = Associations::firstOrCreate(['name' => $assocData['name']], $assocData);
        $createdAssociations[] = $assoc;
        echo "   ✅ {$assoc->name} (ID: {$assoc->id})\n";
    }

    // 2. Créer des paroissiens de test
    echo "\n2. Création des paroissiens...\n";
    $paroissiens = [
        [
            'firstname' => 'Jean',
            'lastname' => 'Dupont',
            'email' => 'jean.dupont@example.com',
            'phone' => '123456789',
            'genre' => 'h',
            'situation' => 'Employé',
            'categorie' => 'Fidele',
            'new_matricule' => 'P001',
            'association_id' => $createdAssociations[0]->id
        ],
        [
            'firstname' => 'Marie',
            'lastname' => 'Martin',
            'email' => 'marie.martin@example.com',
            'phone' => '987654321',
            'genre' => 'f',
            'situation' => 'Fonctionnaire',
            'categorie' => 'Fidele',
            'new_matricule' => 'P002',
            'association_id' => $createdAssociations[1]->id
        ],
        [
            'firstname' => 'Pierre',
            'lastname' => 'Durand',
            'email' => 'pierre.durand@example.com',
            'phone' => '555666777',
            'genre' => 'h',
            'situation' => 'Étudiant',
            'categorie' => 'Fidele',
            'new_matricule' => 'P003',
            'association_id' => $createdAssociations[2]->id
        ]
    ];

    $createdParoissiens = [];
    foreach ($paroissiens as $paroissienData) {
        $paroissien = Paroissien::firstOrCreate(
            ['email' => $paroissienData['email']], 
            $paroissienData
        );
        $createdParoissiens[] = $paroissien;
        echo "   ✅ {$paroissien->firstname} {$paroissien->lastname} (ID: {$paroissien->id})\n";
    }

    DB::commit();
    
    echo "\n✅ DONNÉES DE TEST CRÉÉES AVEC SUCCÈS!\n";
    echo "\nRésumé:\n";
    echo "- " . count($createdAssociations) . " associations créées\n";
    echo "- " . count($createdParoissiens) . " paroissiens créés\n";
    
    echo "\n🎯 Vous pouvez maintenant tester la migration:\n";
    echo "php migrate_associations_simple.php\n";

} catch (\Exception $e) {
    DB::rollBack();
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
}