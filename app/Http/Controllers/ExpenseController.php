<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    /**
     * AJOUTER UNE DÉPENSE
     */
    public function store(Request $request, Trip $trip)
    {
        // Sécurité : On vérifie que l'utilisateur connecté fait bien partie de ce voyage
        if (!Auth::user()->trips->contains($trip->id)) {
            abort(403, "Vous n'avez pas l'autorisation d'ajouter une dépense à ce voyage.");
        }

        // 1. Validation des données
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'category' => 'required|in:flight,activity,accommodation',
            'origin' => 'nullable|string|max:100',
            'destination_city' => 'nullable|string|max:100',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date',
            'transport_number' => 'nullable|string|max:50',
            'location' => 'nullable|string|max:255',
        ]);

        // 2. Création avec le VRAI utilisateur connecté
        $expense = new Expense($validated);
        $expense->trip_id = $trip->id;
        $expense->user_id = Auth::id(); // C'est ici que la magie opère !
        $expense->save();

        return back()->with('success', 'Élément ajouté avec succès !');
    }

    /**
     * MODIFIER UNE DÉPENSE
     */
    public function update(Request $request, Expense $expense)
    {
        // Sécurité : On vérifie que la dépense appartient bien à un voyage de l'utilisateur
        if (!Auth::user()->trips->contains($expense->trip_id)) {
            abort(403, "Vous n'avez pas l'autorisation de modifier cette dépense.");
        }

        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'origin' => 'nullable|string|max:100',
            'destination_city' => 'nullable|string|max:100',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date',
            'transport_number' => 'nullable|string|max:50',
            'location' => 'nullable|string|max:255',
        ]);

        $expense->update($validated);

        return back()->with('success', 'Les modifications ont bien été enregistrées !');
    }

    /**
     * SUPPRIMER UNE DÉPENSE
     */
    public function destroy(Expense $expense)
    {
        // Sécurité
        if (!Auth::user()->trips->contains($expense->trip_id)) {
            abort(403, "Vous n'avez pas l'autorisation de supprimer cette dépense.");
        }

        $expense->delete();

        return back()->with('success', 'L\'élément a bien été supprimé.');
    }
}