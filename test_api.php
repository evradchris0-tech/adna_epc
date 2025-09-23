<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Paroissien;
use App\Models\Associations;

echo "🧪 TEST DE L'API ASSOCIATIONS\n";
echo "=============================\n\n";

try {
    // 1. Test d'ajout d'une deuxième association à Jean Dupont
    $jean = Paroissien::where('firstname', 'Jean')->first();
    $legionMarie = Associations::where('name', 'Légion de Marie')->first();
    
    if ($jean && $legionMarie) {
        echo "1. Test d'ajout d'association:\n";
        echo "   Paroissien: {$jean->name}\n";
        echo "   Nouvelle association: {$legionMarie->name}\n";
        
        // Vérifier si Jean n'est pas déjà dans la Légion de Marie
        $alreadyMember = $jean->associations()->where('association_id', $legionMarie->id)->exists();
        
        if (!$alreadyMember) {
            // Ajouter Jean à la Légion de Marie
            $jean->addToAssociation($legionMarie->id, false, now(), 'actif');
            echo "   ✅ Association ajoutée\n\n";
        } else {
            echo "   ⚠️  Jean est déjà membre de cette association\n\n";
        }
        
        // 2. Vérifier le résultat
        echo "2. Vérification des associations de Jean:\n";
        $associations = $jean->associations;
        echo "   Nombre total: {$associations->count()}\n";
        
        foreach ($associations as $assoc) {
            echo "   - {$assoc->name} (Principal: " . ($assoc->pivot->is_primary ? 'Oui' : 'Non') . ", Statut: {$assoc->pivot->statut})\n";
        }
        echo "\n";
        
        // 3. Test de changement d'association principale (seulement si Jean a plusieurs associations)
        if ($associations->count() > 1) {
            echo "3. Test de changement d'association principale:\n";
            $jean->setPrimaryAssociation($legionMarie->id);
            
            // Recharger les données
            $jean->refresh();
            $associations = $jean->associations;
            
            echo "   Nouvelle association principale:\n";
            foreach ($associations as $assoc) {
                if ($assoc->pivot->is_primary) {
                    echo "   ✅ {$assoc->name} est maintenant principale\n";
                }
            }
            echo "\n";
        } else {
            echo "3. Jean n'a qu'une association, pas de test de changement\n\n";
        }
        
        // 4. Test des méthodes utilitaires
        echo "4. Test des méthodes utilitaires:\n";
        echo "   Noms des associations: " . $jean->getAssociationsNames() . "\n";
        echo "   Primary association ID: {$jean->primary_association_id}\n";
        
        // 5. Test avec Marie et Pierre
        echo "\n5. Test avec les autres paroissiens:\n";
        $marie = Paroissien::where('firstname', 'Marie')->first();
        $pierre = Paroissien::where('firstname', 'Pierre')->first();
        
        if ($marie) {
            echo "   Marie a " . $marie->associations()->count() . " association(s): " . $marie->getAssociationsNames() . "\n";
        }
        
        if ($pierre) {
            echo "   Pierre a " . $pierre->associations()->count() . " association(s): " . $pierre->getAssociationsNames() . "\n";
        }
        
    } else {
        echo "❌ Données de test non trouvées\n";
        echo "Jean trouvé: " . ($jean ? 'Oui' : 'Non') . "\n";
        echo "Légion de Marie trouvée: " . ($legionMarie ? 'Oui' : 'Non') . "\n";
    }

} catch (\Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}

echo "\n🎉 Test terminé\n";