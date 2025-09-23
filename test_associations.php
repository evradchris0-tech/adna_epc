<?php

require_once __DIR__ . '/vendor/autoload.php';

// Test simple pour vérifier que tout fonctionne
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Paroissien;
use App\Models\Associations;

// Test basique
$paroissien = Paroissien::first();
if ($paroissien) {
    echo "Paroissien: " . $paroissien->name . "\n";
    echo "Nombre d'associations: " . $paroissien->associations()->count() . "\n";
    
    foreach ($paroissien->associations as $assoc) {
        echo "- " . $assoc->name . " (Principal: " . ($assoc->pivot->is_primary ? 'Oui' : 'Non') . ")\n";
    }
} else {
    echo "Aucun paroissien trouvé\n";
}