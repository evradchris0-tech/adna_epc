<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\Paroissien;

echo "🚀 MIGRATION SIMPLE DES ASSOCIATIONS\n";
echo "====================================\n\n";

try {
    DB::beginTransaction();

    // 1. Compter les paroissiens avec association_id mais sans entrée dans la table pivot
    $count = DB::select("
        SELECT COUNT(*) as total 
        FROM paroissiens p 
        WHERE p.association_id IS NOT NULL 
        AND NOT EXISTS (
            SELECT 1 FROM association_paroissien ap 
            WHERE ap.paroissien_id = p.id
        )
    ")[0]->total;

    echo "Paroissiens à migrer: {$count}\n";

    if ($count > 0) {
        // 2. Insérer dans la table pivot
        echo "Insertion dans la table pivot...\n";
        
        $result = DB::insert("
            INSERT INTO association_paroissien 
            (paroissien_id, association_id, date_adhesion, is_primary, statut, created_at, updated_at)
            SELECT 
                p.id,
                p.association_id,
                COALESCE(p.adhesion_date, NOW()),
                1,
                'actif',
                COALESCE(p.created_at, NOW()),
                NOW()
            FROM paroissiens p 
            WHERE p.association_id IS NOT NULL 
            AND NOT EXISTS (
                SELECT 1 FROM association_paroissien ap 
                WHERE ap.paroissien_id = p.id
            )
        ");

        // 3. Mettre à jour primary_association_id
        echo "Mise à jour des associations principales...\n";
        
        $updated = DB::update("
            UPDATE paroissiens 
            SET primary_association_id = association_id 
            WHERE association_id IS NOT NULL 
            AND primary_association_id IS NULL
        ");

        echo "✅ Migration réussie:\n";
        echo "- Entrées créées dans association_paroissien: {$count}\n";
        echo "- primary_association_id mis à jour: {$updated}\n";
    } else {
        echo "✅ Aucune donnée à migrer ou migration déjà effectuée\n";
    }

    // 4. Vérification finale
    echo "\n📊 Vérification post-migration:\n";
    $pivotTotal = DB::table('association_paroissien')->count();
    $primaryTotal = DB::table('paroissiens')->whereNotNull('primary_association_id')->count();
    
    echo "- Total relations dans association_paroissien: {$pivotTotal}\n";
    echo "- Total paroissiens avec primary_association_id: {$primaryTotal}\n";

    DB::commit();

} catch (\Exception $e) {
    DB::rollBack();
    echo "❌ Erreur: " . $e->getMessage() . "\n";
}

echo "\n🎉 Terminé!\n";