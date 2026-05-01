<div class="bg-purple-50 p-8 rounded-3xl border border-purple-100">
    {{-- HEADER DE LA SECTION IA --}}
    <div class="flex items-center gap-3 mb-6">
        <div class="bg-purple-600 p-2 rounded-xl shadow-lg shadow-purple-200">
            <span class="text-xl text-white">✨</span>
        </div>
        <div>
            <h3 class="text-xl font-bold text-purple-900">Générateur d'itinéraire IA</h3>
            <p class="text-xs text-purple-400 font-medium uppercase tracking-wider">Propulsé par Intelligence Artificielle</p>
        </div>
    </div>

    {{-- NOUVEAU : LE FORMULAIRE DE PRÉFÉRENCES --}}
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-purple-100 mb-10">
        <h4 class="font-bold text-purple-900 mb-4 text-sm uppercase tracking-wide">Vos préférences</h4>
        
        <form action="{{ route('voyage.generate', $trip->id) }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                {{-- Centres d'intérêt --}}
                <div>
                    <label for="interests" class="block text-sm font-bold text-gray-700 mb-2">Centres d'intérêt</label>
                    <input type="text" name="interests" id="interests" 
                        class="w-full px-4 py-3 border border-purple-100 rounded-xl bg-gray-50 focus:bg-white focus:ring-2 focus:ring-purple-400 outline-none transition-all text-sm text-gray-700" 
                        placeholder="ex: histoire, gastronomie, nature, art..." 
                        value="">
                    <p class="text-[10px] text-gray-400 mt-1 ml-1">Décrivez vos envies pour personnaliser l'itinéraire.</p>
                </div>

                {{-- Rythme du voyage --}}
                <div>
                    <label for="pace" class="block text-sm font-bold text-gray-700 mb-2">Rythme du voyage</label>
                    <select name="pace" id="pace" 
                        class="w-full px-4 py-3 border border-purple-100 rounded-xl bg-gray-50 focus:bg-white focus:ring-2 focus:ring-purple-400 outline-none transition-all text-sm text-gray-700">
                        <option value="Détente - Beaucoup de temps libre">Détente - Beaucoup de temps libre</option>
                        <option value="Modéré - Équilibre entre activités et repos" selected>Modéré - Équilibre entre activités et repos</option>
                        <option value="Intense - Un maximum de visites">Intense - Un maximum de visites</option>
                    </select>
                </div>
            </div>

            {{-- BOUTON DE GÉNÉRATION --}}
            <div class="flex justify-end border-t border-gray-100 pt-4">
                <button type="submit" class="group bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-xl font-bold text-sm transition-all shadow-lg shadow-purple-200 flex items-center gap-2">
                    <span>🪄</span>
                    {{ $trip->itinerary ? 'Régénérer l\'itinéraire' : 'Générer l\'itinéraire' }}
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </button>
            </div>
        </form>
    </div>

    {{-- CONDITION : SI L'ITINÉRAIRE EXISTE --}}
    @if($trip->itinerary && is_array($trip->itinerary))
        <div class="space-y-8 relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-purple-200 before:to-transparent">
            
            @foreach($trip->itinerary as $step)
                <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                    
                    {{-- Rond avec le numéro du jour --}}
                    <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-purple-50 bg-purple-600 text-white text-sm font-bold shadow-xl shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10">
                        {{ $step['day'] ?? $loop->iteration }}
                    </div>

                    {{-- Carte du contenu --}}
                    <div class="w-[calc(100%-4rem)] md:w-[45%] bg-white p-6 rounded-3xl shadow-sm border border-purple-100 transition-all hover:shadow-xl hover:-translate-y-1">
                        <div class="flex items-center gap-2 mb-2 text-purple-600">
                            <span class="text-xs font-black uppercase tracking-widest">Jour {{ $step['day'] ?? $loop->iteration }}</span>
                            <span class="h-1 w-1 bg-purple-200 rounded-full"></span>
                            <span class="text-xs font-bold text-gray-400 uppercase">{{ $step['time_of_day'] ?? 'Matin & Après-midi' }}</span>
                        </div>
                        
                        <h4 class="font-bold text-purple-900 text-lg mb-2 leading-tight">
                            {{ $step['title'] ?? 'Étape du voyage' }}
                        </h4>
                        
                        <p class="text-sm text-gray-600 leading-relaxed">
                            {{ $step['desc'] ?? 'Découverte des merveilles locales et immersion culturelle.' }}
                        </p>

                        {{-- Petit badge budget si l'IA le propose --}}
                        @if(isset($step['cost_estimate']) && $step['cost_estimate'] > 0)
                            <div class="mt-4 inline-flex items-center gap-1.5 bg-green-50 text-green-700 px-3 py-1 rounded-lg text-[10px] font-bold uppercase">
                                💰 Est. {{ $step['cost_estimate'] }}€
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach

        </div>
    @else
        {{-- ÉTAT VIDE : SI RIEN N'A ÉTÉ GÉNÉRÉ --}}
        <div class="bg-white border-2 border-dashed border-purple-200 rounded-3xl p-12 text-center">
            <div class="bg-purple-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                <span class="text-4xl">🤖</span>
            </div>
            <h4 class="text-xl font-bold text-purple-900 mb-2">Votre itinéraire vous attend</h4>
            <p class="text-gray-500 max-w-sm mx-auto mb-8">
                L'intelligence artificielle analyse votre budget et votre destination pour vous créer un voyage sur-mesure.
            </p>
            <div class="flex flex-wrap justify-center gap-3">
                <span class="px-4 py-2 bg-gray-50 text-gray-400 rounded-full text-xs font-bold border border-gray-100">Optimisation du temps</span>
                <span class="px-4 py-2 bg-gray-50 text-gray-400 rounded-full text-xs font-bold border border-gray-100">Calcul du budget</span>
                <span class="px-4 py-2 bg-gray-50 text-gray-400 rounded-full text-xs font-bold border border-gray-100">Lieux secrets</span>
            </div>
        </div>
    @endif
</div>