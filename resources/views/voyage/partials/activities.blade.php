<div class="space-y-6">
    {{-- Header de la section --}}
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Activités planifiées</h2>
            <p class="text-gray-500">Organisez votre programme quotidien</p>
        </div>
        <button @click="showActivityModal = true" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-bold flex items-center gap-2 transition shadow-lg shadow-blue-100">
            <span class="text-xl">+</span> Ajouter une activité
        </button>
    </div>

    {{-- Boucle sur les activités groupées par jour (basé sur start_time ou created_at) --}}
    @forelse($trip->expenses->where('category', 'activity')->groupBy(function($item) {
        return $item->start_time ? \Carbon\Carbon::parse($item->start_time)->format('Y-m-d') : \Carbon\Carbon::parse($item->created_at)->format('Y-m-d');
    }) as $date => $dayActivities)
        
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
            {{-- Entête du jour --}}
            <div class="flex items-center gap-4 mb-8 pb-4 border-b border-gray-50">
                <div class="bg-blue-50 p-3 rounded-xl text-blue-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800">{{ \Carbon\Carbon::parse($date)->translatedFormat('l d F Y') }}</h3>
                    <p class="text-sm text-gray-400">{{ $dayActivities->count() }} activité(s)</p>
                </div>
            </div>

            {{-- Liste des activités du jour --}}
            <div class="space-y-8">
                @foreach($dayActivities as $index => $activity)
                    
                    {{-- Alpine.js : On déclare la modale pour CETTE activité --}}
                    <div x-data="{ showEditModal: false }" class="flex gap-6 relative">
                        
                        {{-- Numéro de l'activité avec ligne verticale --}}
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold z-10">
                                {{ $index + 1 }}
                            </div>
                            @if(!$loop->last)
                                <div class="w-px h-full bg-gray-100 absolute top-10"></div>
                            @endif
                        </div>

                        {{-- Carte de l'activité --}}
                        <div class="flex-1 border border-gray-100 rounded-2xl p-6 hover:border-blue-200 transition-colors relative">
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex items-center gap-3">
                                    <h4 class="text-lg font-bold text-gray-800">{{ $activity->label }}</h4>
                                    <span class="bg-purple-50 text-purple-600 text-xs font-bold px-3 py-1 rounded-lg">Activité</span>
                                </div>
                                
                                {{-- Boutons Actions --}}
                                <div class="flex gap-2">
                                    {{-- Bouton Modifier --}}
                                    <button @click="showEditModal = true" class="p-2 text-gray-400 hover:text-blue-500 hover:bg-gray-50 rounded-lg border border-gray-100 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                    </button>
                                    
                                    {{-- Bouton Supprimer --}}
                                    <form action="{{ route('expenses.destroy', $activity->id) }}" method="POST" onsubmit="return confirm('Supprimer cette activité ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg border border-gray-100 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            {{-- Détails (Heure, Lieu, Prix réels) --}}
                            <div class="space-y-2 mb-4 text-sm text-gray-500">
                                <div class="flex items-center gap-2">
                                    <span>🕒</span> {{ $activity->start_time ? \Carbon\Carbon::parse($activity->start_time)->format('H:i') : 'Heure non définie' }}
                                </div>
                                <div class="flex items-center gap-2">
                                    <span>📍</span> {{ $activity->location ?? 'Lieu non renseigné' }}
                                </div>
                                <div class="flex items-center gap-2 font-bold text-gray-700">
                                    <span>€</span> {{ number_format($activity->amount, 2, ',', ' ') }}€
                                </div>
                            </div>
                        </div>

                        {{-- ==========================================
                             MODALE D'ÉDITION POUR CETTE ACTIVITÉ
                             ========================================== --}}
                        <div x-show="showEditModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="showEditModal = false"></div>
                            <div class="flex items-center justify-center min-h-screen p-4">
                                <div class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full p-8 relative z-10" @click.away="showEditModal = false">
                                    <div class="flex justify-between items-center mb-8">
                                        <h2 class="text-2xl font-bold text-gray-900">Modifier l'activité</h2>
                                        <button @click="showEditModal = false" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                                    </div>
                                    <form action="{{ route('expenses.update', $activity->id) }}" method="POST" class="space-y-6">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="category" value="activity">
                                        
                                        <div class="space-y-2">
                                            <label class="text-sm font-bold text-gray-700">Nom de l'activité *</label>
                                            <input type="text" name="label" value="{{ $activity->label }}" class="w-full bg-gray-50 border-none rounded-xl p-3 focus:ring-2 focus:ring-blue-500" required>
                                        </div>
                                        <div class="space-y-2">
                                            <label class="text-sm font-bold text-gray-700">Lieu *</label>
                                            <input type="text" name="location" value="{{ $activity->location }}" class="w-full bg-gray-50 border-none rounded-xl p-3 focus:ring-2 focus:ring-blue-500" required>
                                        </div>
                                        <div class="grid grid-cols-2 gap-6">
                                            <div class="space-y-2">
                                                <label class="text-sm font-bold text-gray-700">Date et heure *</label>
                                                <input type="datetime-local" name="start_time" 
                                                    value="{{ $activity->start_time ? \Carbon\Carbon::parse($activity->start_time)->format('Y-m-d\TH:i') : '' }}" 
                                                    class="w-full bg-gray-50 border-none rounded-xl p-3 focus:ring-2 focus:ring-blue-500" required>
                                            </div>
                                            <div class="space-y-2">
                                                <label class="text-sm font-bold text-gray-700">Coût (€) *</label>
                                                <input type="number" step="0.01" name="amount" value="{{ $activity->amount }}" class="w-full bg-gray-50 border-none rounded-xl p-3 focus:ring-2 focus:ring-blue-500" required>
                                            </div>
                                        </div>
                                        <button type="submit" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-blue-700 transition">
                                            Enregistrer les modifications
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="bg-white rounded-3xl p-12 text-center border border-dashed border-gray-200">
            <p class="text-gray-400 italic font-bold">Aucune activité planifiée pour le moment.</p>
        </div>
    @endforelse
</div>