@extends('layouts.app')

@section('content')
    @php
        // --- LOGIQUE DE CALCUL ---
        // Somme de toutes les dépenses liées à ce voyage
        $totalSpent = $trip->expenses->sum('amount');
        $budget = $trip->budget;

        // Calcul du pourcentage du budget consommé pour la barre de progression
        $percent = ($budget > 0) ? ($totalSpent / $budget) * 100 : 0;

        // Gestion des dates avec Carbon
        $startDate = \Carbon\Carbon::parse($trip->start_date);
        $endDate = \Carbon\Carbon::parse($trip->end_date);
        $duration = $startDate->diffInDays($endDate);
    @endphp

    <div x-data="{ 
            currentTab: 'overview', 
            showFlightModal: false,
            showActivityModal: false,
            showHotelModal: false,
            showInviteModal: false 
        }" class="max-w-7xl mx-auto py-8 px-4">

        {{-- Affichage des messages de succès ou d'erreur après un ajout --}}
        @if(session('success'))
            <div class="bg-green-500 text-white p-4 rounded-2xl mb-6 shadow-lg shadow-green-100 flex justify-between items-center">
                <span class="font-bold">✨ {{ session('success') }}</span>
                <button class="opacity-70 hover:opacity-100" @click="$el.parentElement.remove()">✕</button>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-500 text-white p-4 rounded-2xl mb-6 shadow-lg shadow-red-100 flex justify-between items-center">
                <span class="font-bold">🛑 {{ session('error') }}</span>
                <button class="opacity-70 hover:opacity-100" @click="$el.parentElement.remove()">✕</button>
            </div>
        @endif

        {{-- 1. BANNIÈRE PRINCIPALE --}}
        <div class="relative h-64 rounded-3xl overflow-hidden shadow-lg mb-8">
            <img src="https://loremflickr.com/1600/500/{{ urlencode($trip->destination) }},travel,landscape,panoramic/all?lock={{ $trip->id }}"
                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                alt="Photo de {{ $trip->destination }}">

            <div class="absolute inset-0 bg-black/40 p-10 flex flex-col justify-end">
                <h1 class="text-3xl font-bold text-white mb-2">Vacances d'été à {{ $trip->destination }}</h1>
                <div class="flex flex-wrap items-center gap-6 text-white/90 text-sm">
                    <span class="flex items-center gap-2">📍 {{ $trip->destination }}</span>
                    <span class="flex items-center gap-2">📅 {{ $startDate->format('d/m/Y') }} - {{ $endDate->format('d/m/Y') }}</span>
                    
                    {{-- Liste visuelle des vrais participants et Bouton d'invitation --}}
                    <div class="flex items-center gap-4 ml-2 pl-6 border-l border-white/30">
                        <div class="flex -space-x-3">
                            @foreach($trip->users as $user)
                                <div class="h-9 w-9 rounded-full ring-2 ring-white bg-gradient-to-br from-purple-500 to-indigo-500 flex items-center justify-center text-sm font-bold text-white shadow-md cursor-help" title="{{ $user->name }}">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endforeach
                        </div>
                        <button @click="showInviteModal = true" class="bg-white/20 hover:bg-white/30 px-3 py-2 rounded-xl text-xs font-bold transition-all border border-white/30 backdrop-blur-sm flex items-center gap-1 shadow-sm">
                            <span class="text-lg leading-none">+</span> Inviter
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. STATISTIQUES (Cartes du haut) --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            {{-- Durée --}}
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-50 flex justify-between items-center">
                <div>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-wider">Durée</p>
                    <p class="text-xl font-bold text-gray-800">{{ $duration }} jours</p>
                </div>
                <div class="bg-blue-50 p-3 rounded-xl text-blue-500 text-xl">📅</div>
            </div>

            {{-- Budget --}}
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-50">
                <div class="flex justify-between items-center mb-3">
                    <div>
                        <p class="text-gray-400 text-xs font-bold uppercase tracking-wider">Budget</p>
                        <p class="text-xl font-bold text-gray-800">{{ number_format($totalSpent, 0, ',', ' ') }}€ /
                            {{ number_format($budget, 0, ',', ' ') }}€
                        </p>
                    </div>
                    <div class="bg-green-50 p-3 rounded-xl text-green-500 text-xl">💰</div>
                </div>
                <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                    <div class="h-full transition-all duration-500 {{ $percent >= 100 ? 'bg-red-500' : ($percent >= 60 ? 'bg-orange-500' : 'bg-green-500') }}"
                        style="width: {{ min($percent, 100) }}%">
                    </div>
                </div>
            </div>

            {{-- Compteurs filtrés par catégorie --}}
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-50 flex justify-between items-center">
                <div>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-wider">Activités</p>
                    <p class="text-xl font-bold text-gray-800">{{ $trip->expenses->where('category', 'activity')->count() }} planifiées</p>
                </div>
                <div class="bg-purple-50 p-3 rounded-xl text-purple-500 text-xl">📍</div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-50 flex justify-between items-center">
                <div>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-wider">Transports</p>
                    <p class="text-xl font-bold text-gray-800">{{ $trip->expenses->where('category', 'flight')->count() }} vol(s)</p>
                </div>
                <div class="bg-orange-50 p-3 rounded-xl text-orange-500 text-xl">✈️</div>
            </div>
        </div>

        {{-- 3. NAVIGATION (Onglets) --}}
        <div class="bg-white p-2 rounded-2xl shadow-sm mb-8 flex gap-2 overflow-x-auto border border-gray-100 no-scrollbar">
            <button @click="currentTab = 'overview'"
                :class="currentTab === 'overview' ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:bg-gray-50'"
                class="px-5 py-2 rounded-xl font-bold text-sm transition flex items-center gap-2 whitespace-nowrap">📍 Vue d'ensemble</button>
            <button @click="currentTab = 'budget'"
                :class="currentTab === 'budget' ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:bg-gray-50'"
                class="px-5 py-2 rounded-xl font-bold text-sm transition flex items-center gap-2 whitespace-nowrap">$ Budget</button>
            <button @click="currentTab = 'activities'"
                :class="currentTab === 'activities' ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:bg-gray-50'"
                class="px-5 py-2 rounded-xl font-bold text-sm transition flex items-center gap-2 whitespace-nowrap">📅 Activités</button>
            <button @click="currentTab = 'flights'"
                :class="currentTab === 'flights' ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:bg-gray-50'"
                class="px-5 py-2 rounded-xl font-bold text-sm transition flex items-center gap-2 whitespace-nowrap">✈️ Vols</button>
            <button @click="currentTab = 'accommodations'"
                :class="currentTab === 'accommodations' ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:bg-gray-50'"
                class="px-5 py-2 rounded-xl font-bold text-sm transition flex items-center gap-2 whitespace-nowrap">🏨 Hébergements</button>
            <button @click="currentTab = 'ia'"
                :class="currentTab === 'ia' ? 'bg-purple-100 text-purple-700' : 'text-purple-400 hover:bg-purple-50'"
                class="px-5 py-2 rounded-xl font-bold text-sm transition ml-auto flex items-center gap-2 whitespace-nowrap">✨ Itinéraire IA</button>
        </div>

        {{-- 4. CONTENUS DES ONGLETS --}}
        <div x-show="currentTab === 'overview'" x-transition> @include('voyage.partials.overview') </div>
        <div x-show="currentTab === 'budget'" x-transition style="display: none;"> @include('voyage.partials.budget') </div>
        <div x-show="currentTab === 'activities'" x-transition style="display: none;"> @include('voyage.partials.activities') </div>
        <div x-show="currentTab === 'flights'" x-transition style="display: none;"> @include('voyage.partials.flights') </div>
        <div x-show="currentTab === 'accommodations'" x-transition style="display: none;"> @include('voyage.partials.accommodations') </div>
        <div x-show="currentTab === 'ia'" x-transition style="display: none;"> @include('voyage.partials.ia') </div>

        {{-- ===========================================================
        LES MODAUX (Formulaires d'ajout)
        =========================================================== --}}

        {{-- MODAL : VOL --}}
        <div x-show="showFlightModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="showFlightModal = false"></div>
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full p-8 relative z-10" @click.away="showFlightModal = false">
                    <div class="flex justify-between items-center mb-8">
                        <h2 class="text-2xl font-bold text-gray-900">Nouveau vol</h2>
                        <button @click="showFlightModal = false" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                    </div>
                    <form action="{{ route('expenses.store', $trip->id) }}" method="POST" class="space-y-6">
                        @csrf
                        <input type="hidden" name="category" value="flight">
                        <div class="grid grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-gray-700">Compagnie aérienne *</label>
                                <input type="text" name="label" placeholder="ex: Air France" class="w-full bg-gray-50 border-none rounded-xl p-3 focus:ring-2 focus:ring-blue-500" required>
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-gray-700">Numéro de vol</label>
                                <input type="text" name="transport_number" placeholder="ex: AF1234" class="w-full bg-gray-50 border-none rounded-xl p-3">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-gray-700">Départ *</label>
                                <input type="text" name="origin" placeholder="ex: Lyon" class="w-full bg-gray-50 border-none rounded-xl p-3" required>
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-gray-700">Arrivée *</label>
                                <input type="text" name="destination_city" placeholder="ex: Paris CDG" class="w-full bg-gray-50 border-none rounded-xl p-3" required>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="text-sm font-bold text-gray-700">Départ (Date/Heure) *</label>
                                <input type="datetime-local" name="start_time" class="w-full bg-gray-50 border-none rounded-xl p-3" required>
                            </div>
                            <div>
                                <label class="text-sm font-bold text-gray-700">Arrivée (Date/Heure) *</label>
                                <input type="datetime-local" name="end_time" class="w-full bg-gray-50 border-none rounded-xl p-3" required>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700">Coût (€)</label>
                            <input type="number" step="0.01" name="amount" class="w-full bg-gray-50 border-none rounded-xl p-3" required>
                        </div>
                        <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-4 rounded-xl shadow-lg">Ajouter le vol</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- MODAL : ACTIVITÉ --}}
        <div x-show="showActivityModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="showActivityModal = false"></div>
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full p-8 relative z-10" @click.away="showActivityModal = false">
                    <div class="flex justify-between items-center mb-8">
                        <h2 class="text-2xl font-bold text-gray-900">Nouvelle activité</h2>
                        <button @click="showActivityModal = false" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                    </div>
                    <form action="{{ route('expenses.store', $trip->id) }}" method="POST" class="space-y-6">
                        @csrf
                        <input type="hidden" name="category" value="activity">
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700">Nom de l'activité *</label>
                            <input type="text" name="label" placeholder="ex: Musée du Louvre" class="w-full bg-gray-50 border-none rounded-xl p-3" required>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700">Lieu *</label>
                            <input type="text" name="location" class="w-full bg-gray-50 border-none rounded-xl p-3" required>
                        </div>
                        <div class="grid grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-gray-700">Date et heure *</label>
                                <input type="datetime-local" name="start_time" class="w-full bg-gray-50 border-none rounded-xl p-3" required>
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-gray-700">Coût (€)</label>
                                <input type="number" step="0.01" name="amount" class="w-full bg-gray-50 border-none rounded-xl p-3" required>
                            </div>
                        </div>
                        <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-4 rounded-xl shadow-lg">Ajouter l'activité</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- MODAL : HÉBERGEMENT --}}
        <div x-show="showHotelModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="showHotelModal = false"></div>
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full p-8 relative z-10" @click.away="showHotelModal = false">
                    <div class="flex justify-between items-center mb-8">
                        <h2 class="text-2xl font-bold text-gray-900">Nouvel hébergement</h2>
                        <button @click="showHotelModal = false" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                    </div>
                    <form action="{{ route('expenses.store', $trip->id) }}" method="POST" class="space-y-6">
                        @csrf
                        <input type="hidden" name="category" value="accommodation">
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700">Nom de l'établissement *</label>
                            <input type="text" name="label" placeholder="ex: Hôtel Le Marais" class="w-full bg-gray-50 border-none rounded-xl p-3" required>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700">Lieu / Adresse *</label>
                            <input type="text" name="location" class="w-full bg-gray-50 border-none rounded-xl p-3" required>
                        </div>
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="text-sm font-bold text-gray-700">Date d'arrivée *</label>
                                <input type="date" name="start_time" class="w-full bg-gray-50 border-none rounded-xl p-3" required>
                            </div>
                            <div>
                                <label class="text-sm font-bold text-gray-700">Date de départ *</label>
                                <input type="date" name="end_time" class="w-full bg-gray-50 border-none rounded-xl p-3" required>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700">Coût total (€) *</label>
                            <input type="number" step="0.01" name="amount" class="w-full bg-gray-50 border-none rounded-xl p-3" required>
                        </div>
                        <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-4 rounded-xl shadow-lg">Ajouter l'hébergement</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- MODAL : INVITATION (NOUVEAU) --}}
        <div x-show="showInviteModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="showInviteModal = false"></div>
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full p-8 relative z-10" @click.away="showInviteModal = false">
                    
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-900">👥 Inviter un ami</h2>
                        <button @click="showInviteModal = false" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                    </div>
                    
                    <p class="text-sm text-gray-500 mb-6">Partagez ce voyage avec un ami en saisissant son adresse e-mail. (Il doit déjà avoir un compte sur l'application).</p>

                    <form action="{{ route('voyage.invite', $trip->id) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="text-sm font-bold text-gray-700">Adresse e-mail *</label>
                            <input type="email" name="email" placeholder="ami@exemple.com"
                                class="w-full bg-gray-50 border-none rounded-xl p-3 focus:ring-2 focus:ring-purple-500 mt-2" required>
                        </div>
                        <button type="submit" class="w-full bg-purple-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-purple-700 transition-all">
                            Envoyer l'invitation
                        </button>
                    </form>

                    {{-- Liste des participants actuels --}}
                    <div class="mt-8 pt-6 border-t border-gray-100">
                        <p class="text-xs font-bold text-gray-400 uppercase mb-3">Dans l'équipage :</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($trip->users as $user)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-purple-50 text-purple-700 rounded-full text-xs font-bold border border-purple-100">
                                    {{ $user->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
@endsection