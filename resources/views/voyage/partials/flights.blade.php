<div class="space-y-6">
    {{-- Header --}}
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Vols et transports</h2>
            <p class="text-gray-500">Gérez tous vos billets d'avion</p>
        </div>
        <button @click="showFlightModal = true" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-bold flex items-center gap-2 transition shadow-lg shadow-blue-100">
            <span class="text-xl">+</span> Ajouter un vol
        </button>
    </div>

    {{-- Liste des vols --}}
    <div class="space-y-4">
        @forelse($trip->expenses->where('category', 'flight') as $flight)
            
            @php
                // Calculs avec Carbon pour les dates et la durée
                $startFlight = \Carbon\Carbon::parse($flight->start_time);
                $endFlight = \Carbon\Carbon::parse($flight->end_time);
                
                // Calcul intelligent de la durée
                $hours = $startFlight->diffInHours($endFlight);
                $minutes = $startFlight->diffInMinutes($endFlight) % 60;
                
                if ($hours > 0 && $minutes > 0) {
                    $duration = $hours . 'h ' . $minutes . 'm';
                } elseif ($hours > 0) {
                    $duration = $hours . 'h';
                } else {
                    $duration = $minutes . 'm';
                }
            @endphp

            {{-- Chaque carte gère sa propre Modale d'édition via Alpine --}}
            <div x-data="{ showEditModal: false }"
                class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 relative overflow-hidden group hover:border-blue-200 transition-colors">

                {{-- Ligne du haut : Compagnie et Actions --}}
                <div class="flex justify-between items-start mb-8">
                    <div class="flex items-center gap-4">
                        <div class="bg-blue-50 p-4 rounded-2xl text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-lg font-bold text-gray-800">{{ $flight->label }}</h4>
                            <p class="text-sm text-gray-400">
                                {{ $flight->transport_number ? 'Vol ' . $flight->transport_number : 'Numéro non renseigné' }}
                            </p>
                        </div>
                    </div>

                    {{-- Boutons Actions (Modifier / Supprimer) --}}
                    <div class="flex gap-2">
                        {{-- Bouton Modifier --}}
                        <button @click="showEditModal = true"
                            class="p-2 text-gray-400 hover:bg-gray-50 hover:text-blue-500 rounded-lg border border-gray-100 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 font-bold" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </button>
                        
                        {{-- Bouton Supprimer --}}
                        <form action="{{ route('expenses.destroy', $flight->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce vol ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-red-400 hover:bg-red-50 hover:text-red-600 rounded-lg border border-gray-100 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 font-bold" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Corps du billet : Trajet --}}
                <div class="flex flex-col md:flex-row justify-between items-center gap-8 mb-8">
                    {{-- Départ --}}
                    <div class="text-center md:text-left space-y-1">
                        <p class="text-sm text-gray-400 font-medium tracking-wide">Départ</p>
                        <p class="text-xl font-bold text-gray-800">{{ $flight->origin ?? 'N/A' }}</p>
                        <p class="text-sm text-gray-500 flex items-center justify-center md:justify-start gap-1">
                            <span class="opacity-70">🕒</span>
                            {{ $startFlight->translatedFormat('d M') }}, {{ $startFlight->format('H:i') }}
                        </p>
                    </div>

                    {{-- Icône de vol au milieu et Durée --}}
                    <div class="flex flex-col items-center flex-1">
                        <div class="flex items-center gap-4 w-full">
                            <div class="h-[1px] bg-gray-100 flex-1"></div>
                            <div class="text-gray-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 rotate-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </div>
                            <div class="h-[1px] bg-gray-100 flex-1"></div>
                        </div>
                        <p class="text-xs font-bold text-gray-400 mt-2 uppercase tracking-widest">{{ $duration }}</p>
                    </div>

                    {{-- Arrivée --}}
                    <div class="text-center md:text-right space-y-1">
                        <p class="text-sm text-gray-400 font-medium tracking-wide">Arrivée</p>
                        <p class="text-xl font-bold text-gray-800">{{ $flight->destination_city ?? 'N/A' }}</p>
                        <p class="text-sm text-gray-500 flex items-center justify-center md:justify-end gap-1">
                            <span class="opacity-70">🕒</span>
                            {{ $endFlight->translatedFormat('d M') }}, {{ $endFlight->format('H:i') }}
                        </p>
                    </div>
                </div>

                {{-- Footer du billet : Passagers et Prix --}}
                <div class="pt-6 border-t border-gray-50 flex justify-between items-center text-sm">
                    <div class="flex items-center gap-4 text-gray-500">
                        {{-- On utilise le vrai nombre de participants du voyage --}}
                        <span class="flex items-center gap-1 font-medium">👥 {{ $trip->users->count() }} passager(s)</span>
                    </div>
                    <div class="text-gray-900 font-bold text-lg">
                        {{ number_format($flight->amount, 2, ',', ' ') }} <span class="text-gray-400 font-medium ml-1">€</span>
                    </div>
                </div>

                {{-- ==========================================
                     MODALE D'ÉDITION POUR CE VOL PRÉCIS
                     ========================================== --}}
                <div x-show="showEditModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="showEditModal = false"></div>
                    <div class="flex items-center justify-center min-h-screen p-4">
                        <div class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full p-8 relative z-10" @click.away="showEditModal = false">
                            <div class="flex justify-between items-center mb-8">
                                <h2 class="text-2xl font-bold text-gray-900">Modifier le vol</h2>
                                <button @click="showEditModal = false" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                            </div>
                            
                            {{-- Formulaire vers la route update avec @method('PUT') --}}
                            <form action="{{ route('expenses.update', $flight->id) }}" method="POST" class="space-y-6">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="category" value="flight">
                                
                                <div class="grid grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label class="text-sm font-bold text-gray-700">Compagnie aérienne *</label>
                                        <input type="text" name="label" value="{{ $flight->label }}" class="w-full bg-gray-50 border-none rounded-xl p-3 focus:ring-2 focus:ring-blue-500" required>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-sm font-bold text-gray-700">Numéro de vol</label>
                                        <input type="text" name="transport_number" value="{{ $flight->transport_number }}" class="w-full bg-gray-50 border-none rounded-xl p-3">
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label class="text-sm font-bold text-gray-700">Départ *</label>
                                        <input type="text" name="origin" value="{{ $flight->origin }}" class="w-full bg-gray-50 border-none rounded-xl p-3" required>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-sm font-bold text-gray-700">Arrivée *</label>
                                        <input type="text" name="destination_city" value="{{ $flight->destination_city }}" class="w-full bg-gray-50 border-none rounded-xl p-3" required>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-6">
                                    <div>
                                        <label class="text-sm font-bold text-gray-700">Départ (Date/Heure) *</label>
                                        {{-- Le format HTML pour un champ datetime-local est Y-m-d\TH:i --}}
                                        <input type="datetime-local" name="start_time" value="{{ $startFlight->format('Y-m-d\TH:i') }}" class="w-full bg-gray-50 border-none rounded-xl p-3" required>
                                    </div>
                                    <div>
                                        <label class="text-sm font-bold text-gray-700">Arrivée (Date/Heure) *</label>
                                        <input type="datetime-local" name="end_time" value="{{ $endFlight->format('Y-m-d\TH:i') }}" class="w-full bg-gray-50 border-none rounded-xl p-3" required>
                                    </div>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-bold text-gray-700">Coût (€) *</label>
                                    <input type="number" step="0.01" name="amount" value="{{ $flight->amount }}" class="w-full bg-gray-50 border-none rounded-xl p-3" required>
                                </div>
                                <button type="submit" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-blue-700 transition">
                                    Enregistrer les modifications
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        @empty
            <div class="bg-white rounded-3xl p-12 text-center border border-dashed border-gray-200">
                <p class="text-gray-400 italic font-bold">Aucun vol enregistré pour ce voyage.</p>
            </div>
        @endforelse
    </div>
</div>