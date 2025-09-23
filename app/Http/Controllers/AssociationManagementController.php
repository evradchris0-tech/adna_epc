<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Paroissien;
use App\Models\Associations;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AssociationManagementController extends Controller
{
    /**
     * Ajouter un paroissien à une association
     */
    public function addToAssociation(Request $request, $paroissienId): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'association_id' => 'required|exists:associations,id',
            'is_primary' => 'boolean',
            'date_adhesion' => 'nullable|date',
            'statut' => 'in:actif,inactif,suspendu',
            'notes' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $paroissien = Paroissien::findOrFail($paroissienId);
            $associationId = $request->association_id;

            // Vérifier si l'association n'est pas déjà liée
            if ($paroissien->associations()->where('association_id', $associationId)->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce paroissien est déjà membre de cette association'
                ], 409);
            }

            DB::beginTransaction();

            // Ajouter à l'association
            $paroissien->addToAssociation(
                $associationId,
                $request->get('is_primary', false),
                $request->date_adhesion ?? now(),
                $request->get('statut', 'actif')
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Paroissien ajouté à l\'association avec succès'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'ajout à l\'association: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Récupérer toutes les associations d'un paroissien
     */
    public function getParoissienAssociations($paroissienId): JsonResponse
    {
        try {
            $paroissien = Paroissien::with(['associations' => function($query) {
                $query->withPivot(['date_adhesion', 'is_primary', 'statut', 'notes']);
            }])->findOrFail($paroissienId);

            return response()->json([
                'success' => true,
                'data' => [
                    'paroissien' => [
                        'id' => $paroissien->id,
                        'name' => $paroissien->name,
                        'matricule' => $paroissien->new_matricule
                    ],
                    'associations' => $paroissien->associations->map(function($association) {
                        return [
                            'id' => $association->id,
                            'name' => $association->name,
                            'membership' => [
                                'date_adhesion' => $association->pivot->date_adhesion,
                                'is_primary' => $association->pivot->is_primary,
                                'statut' => $association->pivot->statut,
                                'notes' => $association->pivot->notes,
                            ]
                        ];
                    })
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des associations: ' . $e->getMessage()
            ], 500);
        }
    }
}