<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Association;

class AssociationSeeder extends Seeder
{
    public function run()
    {
        $associations = [
            [
                'name' => 'Association des Hommes',
                'sigle' => 'ADH'
            ],
            [
                'name' => 'Association des Femmes',
                'sigle' => 'ADF'
            ],
            [
                'name' => 'Association des Jeunes',
                'sigle' => 'ADJ'
            ],
            [
                'name' => 'Association des Enfants',
                'sigle' => 'ADE'
            ],
            [
                'name' => 'Chorale Paroissiale',
                'sigle' => 'CHOPA'
            ],
            [
                'name' => 'Groupe de Prière',
                'sigle' => 'GDP'
            ],
            [
                'name' => 'Commission Liturgique',
                'sigle' => 'COMLIT'
            ],
            [
                'name' => 'Caritas Paroissiale',
                'sigle' => 'CARITAS'
            ],
            [
                'name' => 'Legion of Mary',
                'sigle' => 'LOM'
            ],
            [
                'name' => 'Association des Catéchistes',
                'sigle' => 'ADCAT'
            ]
        ];

        foreach ($associations as $association) {
            Association::create($association);
        }
    }
}