<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;

class TransactionController extends Controller
{
    // 📌 Liste des transactions
    public function index(Request $request)
    {
        if (!$request->association_id) {
            return response()->json([
                'message' => 'association_id est requis'
            ], 400);
        }

        $transactions = Transaction::where('association_id', $request->association_id)
            ->latest()
            ->get();

        return response()->json($transactions);
    }

    // 📌 Ajouter une transaction (recette ou dépense)
    public function store(Request $request)
    {
        $request->validate([
            'association_id' => 'required|exists:associations,id',
            'type' => 'required|in:recette,depense',
            'montant' => 'required|numeric|min:0',
            'date' => 'required|date',
            'membre_id' => 'nullable|exists:membres,id',
            'categorie' => 'nullable|string',
            'description' => 'nullable|string',
            'mode_paiement' => 'nullable|string',
            'reference' => 'nullable|string',
        ]);

        $transaction = Transaction::create([
            'association_id' => $request->association_id,
            'membre_id' => $request->membre_id,
            'type' => $request->type,
            'categorie' => $request->categorie,
            'description' => $request->description,
            'montant' => $request->montant,
            'date' => $request->date,
            'mode_paiement' => $request->mode_paiement,
            'reference' => $request->reference,
        ]);

        return response()->json([
            'message' => 'Transaction ajoutée avec succès',
            'data' => $transaction
        ], 201);
    }

    // 📌 Calcul du solde
    public function solde(Request $request)
    {
        if (!$request->association_id) {
            return response()->json([
                'message' => 'association_id est requis'
            ], 400);
        }

        $recettes = Transaction::where('association_id', $request->association_id)
            ->where('type', 'recette')
            ->sum('montant');

        $depenses = Transaction::where('association_id', $request->association_id)
            ->where('type', 'depense')
            ->sum('montant');

        return response()->json([
            'recettes' => $recettes,
            'depenses' => $depenses,
            'solde' => $recettes - $depenses
        ]);
    }

      public function statsMensuelles(Request $request)
    {
        $data = Transaction::selectRaw("
            MONTH(date) as mois,
            SUM(CASE WHEN type='recette' THEN montant ELSE 0 END) as recettes,
            SUM(CASE WHEN type='depense' THEN montant ELSE 0 END) as depenses
        ")
        ->where('association_id', $request->association_id)
        ->groupBy('mois')
        ->orderBy('mois')
        ->get();

        return response()->json($data);
    }
}
