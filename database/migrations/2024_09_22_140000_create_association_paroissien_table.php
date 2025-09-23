<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Créer la table pivot pour la relation many-to-many
        Schema::create('association_paroissien', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paroissien_id')->constrained('paroissiens')->onDelete('cascade');
            $table->foreignId('association_id')->constrained('associations')->onDelete('cascade');
            $table->date('date_adhesion')->nullable(); // Date d'adhésion à cette association spécifique
            $table->boolean('is_primary')->default(false); // Association principale
            $table->enum('statut', ['actif', 'inactif', 'suspendu'])->default('actif');
            $table->text('notes')->nullable(); // Notes spécifiques à cette affiliation
            $table->timestamps();
            
            // Index pour optimiser les performances
            $table->index(['paroissien_id', 'association_id']);
            $table->unique(['paroissien_id', 'association_id']); // Éviter les doublons
        });

        // 2. Créer une nouvelle colonne pour l'association principale (optionnel)
        Schema::table('paroissiens', function (Blueprint $table) {
            $table->foreignId('primary_association_id')->nullable()->after('association_id')->constrained('associations');
        });
    }

    public function down(): void
    {
        Schema::table('paroissiens', function (Blueprint $table) {
            $table->dropForeign(['primary_association_id']);
            $table->dropColumn('primary_association_id');
        });

        Schema::dropIfExists('association_paroissien');
    }
};