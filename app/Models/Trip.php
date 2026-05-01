<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être remplis massivement.
     * On ajoute 'itinerary' pour permettre à l'IA d'enregistrer des données.
     */
    protected $fillable = [
        'user_id',
        'destination',
        'start_date',
        'end_date',
        'budget',
        'itinerary',
    ];

    /**
     * Le cast 'itinerary' => 'array' est CRUCIAL.
     * Il transforme le JSON de la base de données en tableau PHP utilisable dans tes vues.
     */
    protected $casts = [
        'itinerary' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Relation avec le modèle Expense (Dépenses).
     * Permet de faire $trip->expenses->sum('amount')
     */
    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    /**
     * Relation avec l'Utilisateur.
     * Un voyage appartient à un utilisateur.
     */
    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}