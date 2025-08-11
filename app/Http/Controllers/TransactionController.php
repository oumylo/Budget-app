<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        return Transaction::with('category')->get()->map(function ($t) {
            return [
                'id' => $t->id,
                'montant' => $t->montant,
                'type' => $t->type,
                'date' => $t->date,
                'categorie' => $t->category->nom ?? 'Sans catégorie',
                'description' => $t->description,
            ];
        });
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:revenu,dépense',
            'montant' => 'required|numeric',
            'date' => 'required|date',
            'categorie' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $category = Category::firstOrCreate(['nom' => $request->categorie]);

        $transaction = Transaction::create([
            'montant' => $request->montant,
            'type' => $request->type,
            'date' => $request->date,
            'categorie_id' => $category->id,
            'description' => $request->description,
        ]);

        return response()->json([
            'id' => $transaction->id,
            'montant' => $transaction->montant,
            'type' => $transaction->type,
            'date' => $transaction->date,
            'categorie' => $category->nom ?? 'Sans catégorie',
            'description' => $transaction->description,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'type' => 'sometimes|in:revenu,dépense',
            'montant' => 'sometimes|numeric',
            'date' => 'sometimes|date',
            'categorie' => 'sometimes|string',
            'description' => 'nullable|string',
        ]);

        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json(['message' => 'Transaction non trouvée'], 404);
        }

        if ($request->has('categorie')) {
            $category = Category::firstOrCreate(['nom' => $request->categorie]);
            $transaction->categorie_id = $category->id;
        }

        $transaction->update($request->only(['montant', 'type', 'date', 'description']));

        return response()->json([
            'id' => $transaction->id,
            'montant' => $transaction->montant,
            'type' => $transaction->type,
            'date' => $transaction->date,
            'categorie' => $transaction->category->nom ?? 'Sans catégorie',
            'description' => $transaction->description,
        ]);
    }

    public function destroy($id)
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json(['message' => 'Transaction non trouvée'], 404);
        }

        $transaction->delete();

        return response()->json(['message' => 'Transaction supprimée avec succès']);
    }
}
