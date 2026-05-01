{{-- Grille du haut (Infos + Résumé) --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
    {{-- Bloc Gauche : Informations Générales --}}
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-50 h-full">
        <h3 class="text-xl font-bold text-gray-800 mb-8">Informations générales</h3>
        <div class="space-y-6">
            <div>
                <p class="text-sm text-gray-400 mb-1">Destination</p>
                <p class="text-lg font-bold text-gray-800">{{ $trip->destination }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-400 mb-1">Dates</p>
                <p class="text-lg font-bold text-gray-800">Du {{ $startDate->format('d/m/Y') }} au {{ $endDate->format('d/m/Y') }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-400 mb-1">Participants</p>
                <p class="text-lg font-bold text-gray-800">
                    {{-- Boucle dynamique pour afficher les prénoms séparés par une virgule --}}
                    @foreach($trip->users as $user)
                        {{ explode(' ', trim($user->name))[0] }}@if(!$loop->last), @endif
                    @endforeach
                </p>
            </div>
        </div>
    </div>

    {{-- Bloc Droite : Résumé des Dépenses --}}
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-50 h-full">
        <h3 class="text-xl font-bold text-gray-800 mb-8">Résumé des dépenses</h3>
        <div class="space-y-5">
            <div class="flex justify-between items-center">
                <span class="text-gray-500 font-medium">Activités</span>
                <span class="font-bold text-gray-800">{{ number_format($trip->expenses->where('category', 'activity')->sum('amount'), 0) }}€</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-500 font-medium">Vols</span>
                <span class="font-bold text-gray-800">{{ number_format($trip->expenses->where('category', 'flight')->sum('amount'), 0) }}€</span>
            </div>
            <div class="flex justify-between items-center pb-4 border-b border-gray-50">
                <span class="text-gray-500 font-medium">Hébergements</span>
                <span class="font-bold text-gray-800">{{ number_format($trip->expenses->where('category', 'accommodation')->sum('amount'), 0) }}€</span>
            </div>
            <div class="flex justify-between items-center pt-2">
                <span class="font-bold text-gray-800">Total dépensé</span>
                <span class="font-bold text-gray-900 text-lg">{{ number_format($totalSpent, 0) }}€</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="font-bold text-gray-800">Budget restant</span>
                <span class="font-bold text-green-500 text-lg">{{ number_format($trip->budget - $totalSpent, 0) }}€</span>
            </div>
        </div>
    </div>
</div>

{{-- Nouveau Bloc : Carte Interactive --}}
<div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-50">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold text-gray-800">Carte interactive</h3>
        <span class="bg-gray-50 text-gray-500 px-4 py-1 rounded-full text-xs font-bold border border-gray-100 flex items-center gap-2">
            📍 3 points d'intérêt
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        {{-- Emplacement Carte (Simulé) --}}
        <div class="md:col-span-2 h-80 bg-slate-50 rounded-2xl border border-dashed border-gray-200 flex items-center justify-center relative overflow-hidden">
            {{-- Petit badge de localisation simulé --}}
            <div class="bg-white px-4 py-2 rounded-xl shadow-md border border-gray-100 flex items-center gap-2">
                <span class="text-red-500">📍</span>
                <span class="font-bold text-sm">{{ $trip->destination }}</span>
            </div>
            {{-- Texture de grille pour faire "map" --}}
            <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(#444 1px, transparent 1px); background-size: 20px 20px;"></div>
        </div>

        {{-- Légende --}}
        <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100 h-fit">
            <p class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-6">Légende</p>
            <ul class="space-y-4">
                <li class="flex items-center gap-3">
                    <span class="w-3 h-3 rounded-full bg-red-500"></span>
                    <span class="text-sm font-medium text-gray-600">Destination</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="w-3 h-3 rounded-full bg-blue-500"></span>
                    <span class="text-sm font-medium text-gray-600">Activités</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="w-3 h-3 rounded-full bg-purple-500"></span>
                    <span class="text-sm font-medium text-gray-600">Hébergements</span>
                </li>
            </ul>
        </div>
    </div>
</div>