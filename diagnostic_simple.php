<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "🔍 DIAGNOSTIC SIMPLE DE LA BASE DE DONNÉES\n";
echo "==========================================\n\n";

try {
    // 1. Vérifier les tables existantes
    echo "1. TABLES EXISTANTES:\n";
    $tables = DB::select('SHOW TABLES');
    $tableNames = [];
    foreach ($tables as $table) {
        $tableName = array_values((array)$table)[0];
        $tableNames[] = $tableName;
        $count = DB::table($tableName)->count();
        echo "   ✅ {$tableName} - {$count} enregistrements\n";
    }
    echo "\n";

    // 2. Structure de la table paroissiens
    if (in_array('paroissiens', $tableNames)) {
        echo "2. STRUCTURE TABLE PAROISSIENS:\n";
        $columns = DB::select("DESCRIBE paroissiens");
        foreach ($columns as $column) {
            $nullable = $column->Null === 'YES' ? 'NULLABLE' : 'NOT NULL';
            $default = $column->Default !== null ? "DEFAULT: {$column->Default}" : 'NO DEFAULT';
            echo "   - {$column->Field} ({$column->Type}) - {$nullable} - {$default}\n";
        }
        echo "\n";
    }

    // 3. Structure de la table associations
    if (in_array('associations', $tableNames)) {
        echo "3. STRUCTURE TABLE ASSOCIATIONS:\n";
        $columns = DB::select("DESCRIBE associations");
        foreach ($columns as $column) {
            $nullable = $column->Null === 'YES' ? 'NULLABLE' : 'NOT NULL';
            $default = $column->Default !== null ? "DEFAULT: {$column->Default}" : 'NO DEFAULT';
            echo "   - {$column->Field} ({$column->Type}) - {$nullable} - {$default}\n";
        }
        echo "\n";
    }

    // 4. Structure de la table association_paroissien
    if (in_array('association_paroissien', $tableNames)) {
        echo "4. STRUCTURE TABLE ASSOCIATION_PAROISSIEN:\n";
        $columns = DB::select("DESCRIBE association_paroissien");
        foreach ($columns as $column) {
            $nullable = $column->Null === 'YES' ? 'NULLABLE' : 'NOT NULL';
            $default = $column->Default !== null ? "DEFAULT: {$column->Default}" : 'NO DEFAULT';
            echo "   - {$column->Field} ({$column->Type}) - {$nullable} - {$default}\n";
        }
        echo "\n";
    }

} catch (\Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
}

echo "🎉 DIAGNOSTIC TERMINÉ\n";