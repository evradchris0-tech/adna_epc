<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Paroissien;
use App\Models\Associations;
use Illuminate\Support\Facades\DB;

class MigrateAssociationsCommand extends Command
{
    protected $signature = 'associations:migrate-to-multiple 
                            {--dry-run : Simuler la migration sans l\'exécuter}
                            {--force : Forcer la migration même si des données existent}';

    protected $description = 'Migrer les associations simples vers le système d\'associations multiples';

    public function handle()
    {
        $this->info('🚀 Migration vers le système d\'associations multiples');
        
        if ($this->option('dry-run')) {
            $this->warn('⚠️  Mode simulation - aucune modification ne sera effectuée');
        }

        if (!$this->option('force') && !$this->confirm('Voulez-vous continuer la migration ?')) {
            $this->info('Migration annulée');
            return 0;
        }

        try {
            DB::beginTransaction();

            $this->migrateExistingAssociations();

            if (!$this->option('dry-run')) {
                DB::commit();
                $this->info('✅ Migration terminée avec succès');
            } else {
                DB::rollBack();
                $this->info('✅ Simulation terminée - aucune modification effectuée');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('❌ Erreur lors de la migration: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }

       private function migrateExistingAssociations(){
        $this->info('🔄 Migration des associations existantes...');
        
        // CORRECTION: Utiliser une requête plus simple pour éviter les problèmes de noms de colonnes
        $paroissiensAvecAssociation = Paroissien::whereNotNull('association_id')
            ->whereNotExists(function ($query) {
                $query->select(\DB::raw(1))
                      ->from('association_paroissien')
                      ->whereRaw('association_paroissien.paroissien_id = paroissiens.id');
            })
            ->with('association')
            ->get();
    
        $this->info("Paroissiens à migrer: " . $paroissiensAvecAssociation->count());
    
        if ($paroissiensAvecAssociation->count() === 0) {
            $this->info('✅ Aucune donnée à migrer ou migration déjà effectuée');
            return;
        }
    
        $progressBar = $this->output->createProgressBar($paroissiensAvecAssociation->count());
        $progressBar->start();
    
        $migrated = 0;
        $errors = 0;
    
        foreach ($paroissiensAvecAssociation as $paroissien) {
            try {
                if (!$this->option('dry-run')) {
                    // Vérifier que l'association existe toujours
                    $association = Associations::find($paroissien->association_id);
                    if (!$association) {
                        $this->error("Association {$paroissien->association_id} non trouvée pour le paroissien {$paroissien->new_matricule}");
                        $errors++;
                        continue;
                    }
    
                    // Ajouter à la table pivot
                    \DB::table('association_paroissien')->insert([
                        'paroissien_id' => $paroissien->id,
                        'association_id' => $paroissien->association_id,
                        'date_adhesion' => $paroissien->adhesion_date ?? now(),
                        'is_primary' => true,
                        'statut' => 'actif',
                        'notes' => null,
                        'created_at' => $paroissien->created_at ?? now(),
                        'updated_at' => now()
                    ]);
    
                    // Mettre à jour l'association principale
                    $paroissien->update(['primary_association_id' => $paroissien->association_id]);
                }
    
                $migrated++;
            } catch (\Exception $e) {
                $this->error("Erreur pour le paroissien {$paroissien->new_matricule}: " . $e->getMessage());
                $errors++;
            }
    
            $progressBar->advance();
        }
    
        $progressBar->finish();
        $this->newLine(2);
        
        $this->info("✅ Migration terminée: {$migrated} paroissiens migrés, {$errors} erreurs");
    }
}