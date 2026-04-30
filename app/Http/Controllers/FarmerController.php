<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use App\Models\Debt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FarmerController extends Controller
{
    /**
     * Enregistre un nouveau fermier avec sa limite de crédit.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'identifier' => 'required|unique:farmers',
            'firstname' => 'required',
            'lastname' => 'required',
            'phone' => 'required|unique:farmers',
            'credit_limit' => 'required|numeric|min:0',
        ]);

        $farmer = Farmer::create($validated);

        return response()->json(['message' => 'Fermier créé avec succès', 'data' => $farmer], 201);
    }

    /**
     * Logique de Remboursement FIFO (First In, First Out)
     * Conversion Cacao (kg) -> FCFA -> Apurement des dettes
     */
    public function repayDebt(Request $request, $id)
    {
        $request->validate([
            'cacao_kg' => 'required|numeric|min:1',
            'price_per_kg' => 'required|numeric|min:1',
        ]);

        $farmer = Farmer::findOrFail($id);
        
        // 1. Calcul de la valeur totale apportée en FCFA
        $repaymentAmount = $request->cacao_kg * $request->price_per_kg;
        $initialAmount = $repaymentAmount;

        // 2. Récupération des dettes non payées, de la plus ancienne à la plus récente
        $debts = $farmer->debts()->where('is_paid', false)->orderBy('created_at', 'asc')->get();

        if ($debts->isEmpty()) {
            return response()->json(['message' => 'Ce fermier n\'a aucune dette active.'], 200);
        }

        DB::beginTransaction();
        try {
            foreach ($debts as $debt) {
                if ($repaymentAmount <= 0) break;

                if ($repaymentAmount >= $debt->remaining_amount) {
                    // Le remboursement couvre toute cette dette
                    $repaymentAmount -= $debt->remaining_amount;
                    $debt->update([
                        'remaining_amount' => 0,
                        'is_paid' => true
                    ]);
                } else {
                    // Le remboursement est partiel pour cette dette
                    $debt->update([
                        'remaining_amount' => $debt->remaining_amount - $repaymentAmount
                    ]);
                    $repaymentAmount = 0;
                }
            }

            DB::commit();

            return response()->json([
                'message' => 'Remboursement effectué avec succès',
                'valeur_cacao_fcfa' => $initialAmount,
                'solde_restant_fermier' => $farmer->total_outstanding,
                'surplus_a_rendre' => $repaymentAmount // Si le cacao vaut plus que la dette
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Erreur lors du remboursement'], 500);
        }
    }
}