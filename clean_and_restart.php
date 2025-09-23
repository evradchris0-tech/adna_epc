<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "🧹 NETTOYAGE DE LA BASE DE DONNÉES\n";
echo "==================================\n\n";

try {
    DB::beginTransaction();

    // Supprimer toutes les données de test
    DB::table('association_paroissien')->delete();
    DB::table('paroissiens')->delete();
    DB::table('associations')->delete();

    echo "✅ Base de données nettoyée\n";
    echo "Vous pouvez maintenant exécuter create_complete_test_data.php\n";

    DB::commit();

} catch (\Exception $e) {
    DB::rollBack();
    echo "❌ Erreur: " . $e->getMessage() . "\n";
}