@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto mt-8">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Mes Voyages</h1>
                <p class="text-gray-500 mt-1">Gérez et planifiez tous vos voyages en un seul endroit</p>
            </div>
            <a href="{{ route('voyage.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-bold flex items-center gap-2 transition">
                <span class="text-xl">+</span> Nouveau voyage
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($trips as $trip)
                @php
                    $totalSpent = $trip->expenses->sum('amount');
                    $percent = ($trip->budget > 0) ? ($totalSpent / $trip->budget) * 100 : 0;

                    // On définit la couleur en fonction du pourcentage
                    $colorClass = 'bg-green-500';
                    $textTheme = 'text-gray-900';

                    if ($percent >= 100) {
                        $colorClass = 'bg-red-500';
                        $textTheme = 'text-red-600';
                    } elseif ($percent >= 60) {
                        $colorClass = 'bg-orange-500';
                        $textTheme = 'text-orange-600';
                    }
                @endphp

                <a href="{{ url('/voyage/' . $trip->id) }}"
                    class="group block bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all border border-gray-100">
                    {{-- Image --}}
                    <div class="relative h-48">
                        <img src="https://loremflickr.com/800/600/{{ urlencode($trip->destination) }},city,landscape,travel/all?lock={{ $trip->id }}" 
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" 
                            loading="lazy"
                            alt="Voyage à {{ $trip->destination }}">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent p-6 flex flex-col justify-end">
                            <h2 class="text-xl font-bold text-white">Vacances direction {{ $trip->destination }}</h2>
                            <p class="text-white/80 text-sm flex items-center gap-1">📍 {{ $trip->destination }}</p>
                        </div>
                    </div>

                    {{-- Infos --}}
                    <div class="p-6 space-y-4">
                        <div class="flex items-center gap-2 text-gray-500 text-sm">
                            <span>📅</span> {{ \Carbon\Carbon::parse($trip->start_date)->format('d/m/Y') }} -
                            {{ \Carbon\Carbon::parse($trip->end_date)->format('d/m/Y') }}
                        </div>

                        <div class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500 font-medium">€ Budget</span>
                                {{-- Le montant change de couleur si on dépasse 60% ou 100% --}}
                                <span class="font-bold {{ $textTheme }}">{{ number_format($totalSpent, 0, ',', ' ') }}€ /
                                    {{ number_format($trip->budget, 0, ',', ' ') }}€</span>
                            </div>
                            <div class="w-full bg-gray-100 h-2.5 rounded-full overflow-hidden">
                                {{-- La barre change de couleur dynamiquement --}}
                                <div class="{{ $colorClass }} h-full transition-all duration-500"
                                    style="width: {{ min($percent, 100) }}%"></div>
                            </div>
                        </div>

                        <div class="flex gap-2 pt-2">
                            <span class="bg-blue-50 text-blue-600 text-xs font-bold px-3 py-1 rounded-full">
                                {{ \Carbon\Carbon::parse($trip->start_date)->diffInDays(\Carbon\Carbon::parse($trip->end_date)) }}
                                jours
                            </span>
                            <span class="bg-purple-50 text-purple-600 text-xs font-bold px-3 py-1 rounded-full">
                                {{ $trip->expenses->where('category', 'activity')->count() }} activités
                            </span>
                            <span class="bg-orange-50 text-orange-600 text-xs font-bold px-3 py-1 rounded-full">
                                {{ $trip->expenses->where('category', 'flight')->count() }} vol(s)
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
@endsection