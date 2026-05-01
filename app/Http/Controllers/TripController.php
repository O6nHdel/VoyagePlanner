<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Gemini\Laravel\Facades\Gemini;

class TripController extends Controller
{
    public function index()
    {
        $trips = Auth::user()->trips()->with('expenses')->get();
        return view('voyage.index', compact('trips'));
    }

    public function create()
    {
        return view('voyage.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'destination' => 'required|string|max:255',
            'budget' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $trip = Trip::create($validated);
        Auth::user()->trips()->attach($trip->id);

        return redirect()->route('voyages.index')->with('success', 'Votre nouveau voyage est prêt !');
    }

    public function show(Trip $trip)
    {
        if (!Auth::user()->trips->contains($trip->id)) {
            abort(403, "Désolé, ce voyage ne vous appartient pas.");
        }

        $trip->load('expenses');
        return view('voyage.show', compact('trip'));
    }

    // --- ON AJOUTE "Request $request" ICI POUR LIRE LE FORMULAIRE ---
    public function generateItinerary(Request $request, Trip $trip)
    {
        set_time_limit(120);
        $apiKey = env('GEMINI_API_KEY');
        
        $interests = $request->input('interests', 'les incontournables et la culture locale');
        $pace = $request->input('pace', 'Rythme modéré');
        
        try {
            // SÉCURITÉ DES DATES ET CALCUL DES JOURS
            $start = \Carbon\Carbon::parse($trip->start_date);
            $end = \Carbon\Carbon::parse($trip->end_date);
            $nbDays = $start->diffInDays($end) + 1;

            $totalExpenses = $trip->expenses()->sum('amount');
            $remainingBudget = $trip->budget - $totalExpenses;

            if ($remainingBudget <= 0) {
                return back()->with('error', "Votre budget est déjà épuisé par les dépenses ! L'IA ne peut rien planifier.");
            }

            $prompt = "Agis comme un guide expert. Génère un itinéraire de {$nbDays} jours EXACTEMENT pour un voyage à {$trip->destination}.
            Le budget RESTANT pour les dépenses sur place est de {$remainingBudget}€. Dates : du {$start->format('d/m/Y')} au {$end->format('d/m/Y')}.
            
            CONTRAINTES :
            - Centres d'intérêt : {$interests}.
            - Rythme souhaité : {$pace}. Adapte le nombre d'activités par jour pour respecter ce rythme.
            
            Réponds UNIQUEMENT avec un tableau JSON. 
            Format : [{'day':1, 'time_of_day':'Matin', 'title':'...', 'desc':'...', 'cost_estimate':0}].";

            // Le modèle qui fonctionne !
            $modelName = "models/gemini-2.5-flash"; 
            $url = "https://generativelanguage.googleapis.com/v1beta/{$modelName}:generateContent?key={$apiKey}";

            $response = Http::timeout(120)->withoutVerifying()
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post($url, [
                    'contents' => [
                        ['parts' => [['text' => $prompt]]]
                    ]
                ]);

            // --- GESTION PROPRE DES ERREURS GOOGLE ---
            if ($response->failed()) {
                if ($response->status() === 503 || $response->status() === 429) {
                    return back()->with('error', "L'IA de Google est très sollicitée en ce moment. Veuillez patienter une minute et réessayer. ⏳");
                }
                return back()->with('error', "Google a refusé la requête (Code : " . $response->status() . "). Réessayez plus tard.");
            }

            $responseData = $response->json();
            $text = $responseData['candidates'][0]['content']['parts'][0]['text'] ?? '';

            // Nettoyage des balises Markdown (```json) que l'IA rajoute parfois
            $cleanJson = preg_replace('/^```json|```$/m', '', $text);
            $itinerary = json_decode(trim($cleanJson), true);

            if (is_array($itinerary)) {
                $trip->update(['itinerary' => $itinerary]);
                return back()->with('success', "Votre itinéraire sur-mesure de {$nbDays} jours est prêt ! ✨");
            }

            return back()->with('error', "L'IA a généré un format illisible. Cliquez à nouveau sur Générer.");

        } catch (\Exception $e) {
            Log::error("Erreur IA : " . $e->getMessage());
            return back()->with('error', "Une erreur technique interne est survenue.");
        }
    }


    public function invite(Request $request, Trip $trip)
    {
        // 1. Vérifier que la personne qui invite fait bien partie du voyage
        if (!Auth::user()->trips->contains($trip->id)) {
            abort(403, "Désolé, ce voyage ne vous appartient pas.");
        }

        // 2. Valider l'e-mail saisi
        $request->validate([
            'email' => 'required|email'
        ]);

        // 3. Chercher l'utilisateur dans la base de données
        $guest = \App\Models\User::where('email', $request->email)->first();

        if (!$guest) {
            return back()->with('error', "Aucun utilisateur trouvé avec cette adresse e-mail. Il doit d'abord créer un compte.");
        }

        // 4. Vérifier s'il n'est pas DÉJÀ dans le voyage pour éviter les doublons
        if ($trip->users->contains($guest->id)) {
            return back()->with('error', "Cet utilisateur participe déjà à ce voyage !");
        }

        // 5. On l'attache au voyage !
        $trip->users()->attach($guest->id);

        return back()->with('success', "{$guest->name} a été ajouté à l'équipage avec succès ! ✈️");
    }
}