<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Voyage Planner - Organisez vos voyages</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="antialiased bg-gray-50 font-sans selection:bg-purple-200 flex flex-col min-h-screen">
    
    {{-- BARRE DE NAVIGATION --}}
    <header class="absolute inset-x-0 top-0 z-50">
        <nav class="flex items-center justify-between p-4 lg:px-8" aria-label="Global">
            <div class="flex lg:flex-1 items-center gap-2">
                <span class="text-2xl">✈️</span>
                <span class="font-black text-xl text-purple-900 tracking-tight">Voyage<span class="text-purple-500">Planner</span></span>
            </div>
            
            <div class="flex flex-1 justify-end items-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('voyages.index') }}" class="text-sm font-bold text-gray-900 hover:text-purple-600 transition flex items-center gap-2">
                            Mes voyages <span aria-hidden="true">&rarr;</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-gray-600 hover:text-purple-600 transition">Connexion</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded-xl bg-purple-600 px-4 py-2 text-sm font-bold text-white shadow-lg shadow-purple-200 hover:bg-purple-700 transition-all">S'inscrire</a>
                        @endif
                    @endauth
                @endif
            </div>
        </nav>
    </header>

    {{-- SECTION PRINCIPALE (HERO COMPACT) --}}
    <div class="relative isolate px-6 pt-16 lg:px-8 bg-gradient-to-b from-purple-100/40 to-gray-50 flex-grow flex flex-col justify-center">
        
        <div class="mx-auto max-w-3xl py-8 lg:py-12 text-center">
            
            {{-- Petit badge --}}
            <div class="hidden sm:mb-6 sm:flex sm:justify-center">
                <div class="relative rounded-full px-4 py-1 text-xs leading-6 text-purple-700 font-medium bg-purple-100/50 ring-1 ring-inset ring-purple-200">
                    ✨ Nouveau : Votre itinéraire généré par IA !
                </div>
            </div>
            
            {{-- Titre et Sous-titre --}}
            <h1 class="text-4xl font-black tracking-tight text-gray-900 sm:text-6xl mb-4">
                Le voyage parfait, <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-indigo-500">sans le stress.</span>
            </h1>
            
            <p class="mt-4 text-base leading-7 text-gray-600 max-w-2xl mx-auto font-medium">
                Organisez vos itinéraires, maîtrisez votre budget au centime près et collaborez avec vos amis. Laissez notre IA transformer vos envies en un carnet de voyage sur-mesure.
            </p>
            
            {{-- Bouton principal d'action --}}
            <div class="mt-8 flex items-center justify-center gap-x-6">
                @auth
                    <a href="{{ route('voyages.index') }}" class="rounded-2xl bg-purple-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-purple-200 hover:bg-purple-700 hover:scale-105 transition-all">
                        Reprendre mes préparatifs
                    </a>
                @else
                    <a href="{{ route('register') }}" class="rounded-2xl bg-purple-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-purple-200 hover:bg-purple-700 hover:scale-105 transition-all">
                        Commencer l'aventure
                    </a>
                @endauth
            </div>
        </div>
        
        {{-- SECTION DES 3 FONCTIONNALITÉS --}}
        <div class="mx-auto max-w-5xl px-6 lg:px-8 pb-12 text-center">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Carte 1 --}}
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-purple-50 hover:shadow-md transition-shadow">
                    <div class="text-4xl mb-3">🪄</div>
                    <h3 class="font-bold text-gray-900 text-base mb-1">Itinéraires IA</h3>
                    <p class="text-xs text-gray-500 leading-relaxed">Planning jour par jour sur-mesure selon votre rythme.</p>
                </div>
                {{-- Carte 2 --}}
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-purple-50 hover:shadow-md transition-shadow">
                    <div class="text-4xl mb-3">💰</div>
                    <h3 class="font-bold text-gray-900 text-base mb-1">Budget</h3>
                    <p class="text-xs text-gray-500 leading-relaxed">Suivez vos dépenses en temps réel pour ne jamais dépasser.</p>
                </div>
                {{-- Carte 3 --}}
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-purple-50 hover:shadow-md transition-shadow">
                    <div class="text-4xl mb-3">👥</div>
                    <h3 class="font-bold text-gray-900 text-base mb-1">Collaboratif</h3>
                    <p class="text-xs text-gray-500 leading-relaxed">Invitez vos amis et organisez vos vacances ensemble.</p>
                </div>
            </div>
        </div>

    </div>
</body>
</html>