<div class="space-y-6">
    {{-- Header --}}
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Hébergements</h2>
            <p class="text-gray-500">Gérez vos réservations d'hôtels et logements</p>
        </div>
        <button @click="showHotelModal = true" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-bold flex items-center gap-2 transition shadow-lg shadow-blue-100">
            <span class="text-xl">+</span> Ajouter un hébergement
        </button>
    </div>

    {{-- Liste des hébergements --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @forelse($trip->expenses->where('category', 'accommodation') as $hotel)
        
        @php
            // Calculs des dates et du nombre de nuits
            $checkIn = $hotel->start_time ? \Carbon\Carbon::parse($hotel->start_time) : null;
            $checkOut = $hotel->end_time ? \Carbon\Carbon::parse($hotel->end_time) : null;
            
            // Si on a les deux dates, on calcule la différence en jours (minimum 1)
            $nights = ($checkIn && $checkOut) ? max(1, $checkIn->diffInDays($checkOut)) : 1;
            $pricePerNight = $hotel->amount / $nights;
        @endphp

        {{-- Carte individuelle avec son propre état Alpine pour la modale --}}
        <div x-data="{ showEditModal: false }" class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 hover:border-blue-200 transition-colors group">
            
            {{-- Entête : Nom et Actions --}}
            <div class="flex justify-between items-start mb-8">
                <div class="flex items-center gap-4">
                    <div class="bg-blue-50 p-4 rounded-2xl text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-10V4a1 1 0 011-1h2a1 1 0 011 1v3M12 7h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold text-gray-800">{{ $hotel->label }}</h4>
                        <p class="text-sm text-gray-400 font-medium">Hébergement</p>
                    </div>
                </div>

                <div class="flex gap-2">
                    {{-- Bouton Modifier --}}
                    <button @click="showEditModal = true" class="p-2 text-gray-400 hover:text-blue-500 hover:bg-gray-50 rounded-lg border border-gray-100 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 font-bold" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                    </button>
                    {{-- Bouton Supprimer --}}
                    <form action="{{ route('expenses.destroy', $hotel->id) }}" method="POST" onsubmit="return confirm('Annuler cet hébergement ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg border border-gray-100 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 font-bold" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Détails du séjour --}}
            <div class="space-y-4 mb-8">
                <div class="flex items-center gap-3 text-gray-500">
                    <span class="text-lg">📍</span>
                    <span class="text-sm font-medium">{{ $hotel->location ?? 'Adresse non renseignée' }}</span>
                </div>
                <div class="flex items-center gap-3 text-gray-500">
                    <span class="text-lg">📅</span>
                    <span class="text-sm font-medium">
                        {{ $checkIn ? $checkIn->format('d/m/Y') : '?' }} - {{ $checkOut ? $checkOut->format('d/m/Y') : '?' }}
                    </span>
                </div>
                <div class="flex items-center gap-3 text-gray-500">
                    <span class="text-lg">👤</span>
                    <span class="text-sm font-medium">{{ $trip->users->count() }} occupant(s)</span>
                </div>
            </div>

            {{-- Footer du prix --}}
            <div class="pt-6 border-t border-gray-50 flex justify-between items-end">
                <div>
                    <p class="text-gray-900 font-bold">{{ $nights }} nuit(s)</p>
                    <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">{{ number_format($pricePerNight, 2, ',', ' ') }}€ / nuit</p>
                </div>
                <div class="text-right">
                    <p class="text-gray-900 font-bold text-xl"><span class="text-gray-400 font-medium text-lg mr-1">€</span> {{ number_format($hotel->amount, 2, ',', ' ') }}</p>
                </div>
            </div>

            {{-- ==========================================
                 MODALE D'ÉDITION POUR CET HÉBERGEMENT
                 ========================================== --}}
            <div x-show="showEditModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="showEditModal = false"></div>
                <div class="flex items-center justify-center min-h-screen p-4">
                    <div class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full p-8 relative z-10" @click.away="showEditModal = false">
                        <div class="flex justify-between items-center mb-8">
                            <h2 class="text-2xl font-bold text-gray-900">Modifier l'hébergement</h2>
                            <button @click="showEditModal = false" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                        </div>
                        <form action="{{ route('expenses.update', $hotel->id) }}" method="POST" class="space-y-6">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="category" value="accommodation">
                            
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-gray-700">Nom de l'établissement *</label>
                                <input type="text" name="label" value="{{ $hotel->label }}" class="w-full bg-gray-50 border-none rounded-xl p-3 focus:ring-2 focus:ring-blue-500" required>
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-gray-700">Lieu / Adresse *</label>
                                <input type="text" name="location" value="{{ $hotel->location }}" class="w-full bg-gray-50 border-none rounded-xl p-3 focus:ring-2 focus:ring-blue-500" required>
                            </div>
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <label class="text-sm font-bold text-gray-700">Date d'arrivée *</label>
                                    {{-- Pour les inputs de type 'date' (sans l'heure), le format est Y-m-d --}}
                                    <input type="date" name="start_time" value="{{ $checkIn ? $checkIn->format('Y-m-d') : '' }}" class="w-full bg-gray-50 border-none rounded-xl p-3 focus:ring-2 focus:ring-blue-500" required>
                                </div>
                                <div>
                                    <label class="text-sm font-bold text-gray-700">Date de départ *</label>
                                    <input type="date" name="end_time" value="{{ $checkOut ? $checkOut->format('Y-m-d') : '' }}" class="w-full bg-gray-50 border-none rounded-xl p-3 focus:ring-2 focus:ring-blue-500" required>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-gray-700">Coût total (€) *</label>
                                <input type="number" step="0.01" name="amount" value="{{ $hotel->amount }}" class="w-full bg-gray-50 border-none rounded-xl p-3 focus:ring-2 focus:ring-blue-500" required>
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
        <div class="col-span-full bg-white rounded-3xl p-12 text-center border border-dashed border-gray-200">
            <p class="text-gray-400 italic font-bold">Aucun hébergement réservé pour ce voyage.</p>
        </div>
        @endforelse
    </div>
</div>