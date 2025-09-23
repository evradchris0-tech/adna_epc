<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Routes pour la gestion des associations multiples
Route::prefix('v1')->group(function () {
    
    // Récupérer toutes les associations disponibles
    Route::get('/associations', [App\Http\Controllers\Api\AssociationManagementController::class, 'getAllAssociations'])
        ->name('api.associations.index');
    
    // Routes pour la gestion des associations des paroissiens
    Route::prefix('paroissiens/{paroissienId}/associations')->group(function () {
        
        // Récupérer toutes les associations d'un paroissien
        Route::get('/', [App\Http\Controllers\Api\AssociationManagementController::class, 'getParoissienAssociations'])
            ->name('api.paroissiens.associations.index');
        
        // Ajouter un paroissien à une association
        Route::post('/', [App\Http\Controllers\Api\AssociationManagementController::class, 'addToAssociation'])
            ->name('api.paroissiens.associations.store');
        
        // Définir l'association principale
        Route::post('/set-primary', [App\Http\Controllers\Api\AssociationManagementController::class, 'setPrimaryAssociation'])
            ->name('api.paroissiens.associations.set-primary');
        
        // Retirer un paroissien d'une association
        Route::delete('/remove', [App\Http\Controllers\Api\AssociationManagementController::class, 'removeFromAssociation'])
            ->name('api.paroissiens.associations.remove');
    });
});