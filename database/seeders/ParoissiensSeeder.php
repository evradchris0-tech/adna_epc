<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Paroissiens;
use Faker\Factory as Faker;

class ParoissiensSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('fr_FR');
        
        $noms_camerounais = [
            'Mballa', 'Ngounou', 'Fotso', 'Kamdem', 'Tchouate', 'Nkomo', 'Biya', 'Essomba',
            'Mvondo', 'Owona', 'Ondo', 'Mebara', 'Fouda', 'Atangana', 'Mendomo', 'Belinga',
            'Onana', 'Olama', 'Abena', 'Zomo', 'Ebode', 'Akono', 'Manga', 'Mveng'
        ];
        
        $prenoms_masculins = [
            'Jean', 'Paul', 'Pierre', 'André', 'Martin', 'François', 'Michel', 'David',
            'Emmanuel', 'Joseph', 'Samuel', 'Daniel', 'Pascal', 'Alain', 'Roger', 'Charles'
        ];
        
        $prenoms_feminins = [
            'Marie', 'Grace', 'Elisabeth', 'Berthe', 'Jeanne', 'Catherine', 'Angeline', 'Pauline',
            'Marguerite', 'Georgette', 'Claudine', 'Françoise', 'Rose', 'Sylvie', 'Nicole', 'Christine'
        ];

        $villes_cameroun = [
            'Yaoundé', 'Douala', 'Bafoussam', 'Bamenda', 'Garoua', 'Maroua', 'Ngaoundéré', 'Bertoua',
            'Ebolowa', 'Kribi', 'Limbe', 'Buea', 'Kumba', 'Foumban', 'Mbouda', 'Dschang'
        ];

        $quartiers_yaounde = [
            'Bastos', 'Melen', 'Emana', 'Ekounou', 'Mvog-Mbi', 'Nlongkak', 'Biyem-Assi', 'Essos',
            'Omnisport', 'Mokolo', 'Briqueterie', 'Tsinga', 'Nkomo', 'Nkoldongo', 'Ahala'
        ];

        for ($i = 0; $i < 100; $i++) {
            $genre = $faker->randomElement(['M', 'F']);
            $prenoms = $genre == 'M' ? $prenoms_masculins : $prenoms_feminins;
            
            $birthdate = $faker->dateTimeBetween('-80 years', '-5 years');
            $age = date('Y') - $birthdate->format('Y');
            
            // Déterminer l'association selon l'âge et le genre
            if ($age <= 12) {
                $association_id = 4; // Association des Enfants
            } elseif ($age <= 30) {
                $association_id = 3; // Association des Jeunes
            } elseif ($genre == 'M') {
                $association_id = 1; // Association des Hommes
            } else {
                $association_id = 2; // Association des Femmes
            }

            // Parfois assigner à des associations spéciales
            if ($faker->boolean(20)) {
                $association_id = $faker->numberBetween(5, 10);
            }

            $matrimonial_status = $age < 18 ? 'célibataire' : $faker->randomElement([
                'célibataire', 'marié(e)', 'veuf(ve)', 'divorcé(e)'
            ]);

            $old_matricule = 'MAT' . str_pad($i + 1, 4, '0', STR_PAD_LEFT);
            $new_matricule = 'ADNA' . date('Y') . str_pad($i + 1, 4, '0', STR_PAD_LEFT);

            Paroissiens::create([
                'firstname' => $faker->randomElement($prenoms),
                'lastname' => $faker->randomElement($noms_camerounais),
                'genre' => $genre,
                'birthdate' => $birthdate->format('Y-m-d'),
                'birthplace' => $faker->randomElement($villes_cameroun),
                'email' => $faker->unique()->email,
                'school_level' => $faker->randomElement([
                    'Primaire', 'Secondaire 1er cycle', 'Secondaire 2nd cycle', 
                    'Supérieur', 'Universitaire', 'Post-universitaire', 'Aucun'
                ]),
                'address' => $faker->randomElement($quartiers_yaounde) . ', ' . $faker->streetAddress,
                'phone' => '+237' . $faker->randomElement(['650', '655', '670', '675', '680', '685']) . $faker->numerify('######'),
                'old_matricule' => $old_matricule,
                'new_matricule' => $new_matricule,
                'association_id' => $association_id,
                'categorie' => $faker->randomElement(['Actif', 'Sympathisant', 'Honoraire']),
                'confirm_date' => $age >= 12 ? $faker->dateTimeBetween($birthdate, 'now')->format('Y-m-d') : null,
                'adhesion_date' => $faker->dateTimeBetween('-10 years', 'now')->format('Y-m-d'),
                'baptise_date' => $age >= 1 ? $faker->dateTimeBetween($birthdate, 'now')->format('Y-m-d') : null,
                'father_name' => $faker->randomElement($prenoms_masculins) . ' ' . $faker->randomElement($noms_camerounais),
                'mother_name' => $faker->randomElement($prenoms_feminins) . ' ' . $faker->randomElement($noms_camerounais),
                'wife_or_husban_name' => $matrimonial_status == 'marié(e)' ? 
                    $faker->randomElement($genre == 'M' ? $prenoms_feminins : $prenoms_masculins) . ' ' . $faker->randomElement($noms_camerounais) : '',
                'marital_status' => $matrimonial_status,
                'nb_children' => $matrimonial_status == 'marié(e)' ? $faker->numberBetween(0, 8) : 0,
                'job' => $faker->randomElement([
                    'Fonctionnaire', 'Enseignant', 'Commerçant', 'Agriculteur', 'Artisan',
                    'Chauffeur', 'Infirmier', 'Mécanicien', 'Étudiant', 'Retraité', 'Sans emploi'
                ]),
                'job_poste' => $faker->randomElement([
                    'Directeur', 'Responsable', 'Agent', 'Assistant', 'Stagiaire', null
                ]),
                'service_place' => $faker->randomElement([
                    'Ministère', 'École', 'Hôpital', 'Entreprise privée', 'ONG', 'Indépendant', null
                ]),
                'situation' => $faker->randomElement(['Actif', 'Inactif', 'En congé', 'Transféré'])
            ]);
        }
    }
}