<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Paroissien;
use App\Models\Associations;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "🚀 CRÉATION DE DONNÉES DE TEST COMPLÈTES (CORRIGÉE)\n";
echo "==================================================\n\n";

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

    // 2. Créer des paroissiens de test avec TOUS les champs requis (même les NOT NULL)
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
            'old_matricule' => 'A001',
            'birthdate' => Carbon::parse('1980-01-15'),
            'birthplace' => 'Paris',
            'address' => '123 Rue de la Paix',
            'school_level' => 'Universitaire',
            'marital_status' => 'm',
            'nb_children' => '2', // STRING car la DB attend VARCHAR
            'father_name' => 'Paul Dupont',
            'mother_name' => 'Anne Dupont',
            'wife_or_husban_name' => 'Claire Dupont', // NOT NULL donc on met une valeur
            'job' => 'Ingénieur',
            'job_poste' => 'Chef de projet',
            'service_place' => 'Entreprise ABC',
            'baptise_date' => Carbon::parse('1980-02-15'),
            'confirm_date' => Carbon::parse('1995-05-20'),
            'adhesion_date' => Carbon::parse('2020-01-10'),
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
            'old_matricule' => 'A002',
            'birthdate' => Carbon::parse('1985-03-22'),
            'birthplace' => 'Lyon',
            'address' => '456 Avenue des Fleurs',
            'school_level' => 'Secondaire',
            'marital_status' => 'c',
            'nb_children' => '0', // STRING
            'father_name' => 'Michel Martin',
            'mother_name' => 'Sophie Martin',
            'wife_or_husban_name' => 'Non marié(e)', // On met une valeur par défaut car NOT NULL
            'job' => 'Professeur',
            'job_poste' => 'Enseignant',
            'service_place' => 'École primaire',
            'baptise_date' => Carbon::parse('1985-04-22'),
            'confirm_date' => Carbon::parse('2000-06-15'),
            'adhesion_date' => Carbon::parse('2019-09-05'),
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
            'old_matricule' => 'A003',
            'birthdate' => Carbon::parse('2000-07-10'),
            'birthplace' => 'Marseille',
            'address' => '789 Rue du Soleil',
            'school_level' => 'Universitaire',
            'marital_status' => 'c',
            'nb_children' => '0', // STRING
            'father_name' => 'Jacques Durand',
            'mother_name' => 'Isabelle Durand',
            'wife_or_husban_name' => 'Non marié(e)', // Valeur par défaut
            'job' => 'Étudiant',
            'job_poste' => 'Étudiant en informatique',
            'service_place' => 'Université',
            'baptise_date' => Carbon::parse('2000-08-10'),
            'confirm_date' => Carbon::parse('2015-04-12'),
            'adhesion_date' => Carbon::parse('2021-10-01'),
            'association_id' => $createdAssociations[2]->id
        ]
    ];

    $createdParoissiens = [];
    foreach ($paroissiens as $paroissienData) {
        // Vérifier si le paroissien existe déjà
        $existing = Paroissien::where('email', $paroissienData['email'])->first();
        if ($existing) {
            echo "   ⚠️  {$paroissienData['firstname']} {$paroissienData['lastname']} existe déjà (ID: {$existing->id})\n";
            $createdParoissiens[] = $existing;
        } else {
            $paroissien = Paroissien::create($paroissienData);
            $createdParoissiens[] = $paroissien;
            echo "   ✅ {$paroissien->firstname} {$paroissien->lastname} créé (ID: {$paroissien->id})\n";
        }
    }

    DB::commit();
    
    echo "\n✅ DONNÉES DE TEST CRÉÉES AVEC SUCCÈS!\n";
    echo "\nRésumé:\n";
    echo "- " . count($createdAssociations) . " associations\n";
    echo "- " . count($createdParoissiens) . " paroissiens\n";
    
    echo "\n🎯 Prochaine étape: Migration des associations\n";

} catch (\Exception $e) {
    DB::rollBack();
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
}