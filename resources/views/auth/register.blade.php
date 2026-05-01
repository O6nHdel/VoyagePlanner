<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription - VoyagePlanner</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="antialiased bg-white font-sans flex min-h-screen overflow-hidden">

    {{-- CÔTÉ GAUCHE : FORMULAIRE COMPACT --}}
    <div class="w-full lg:w-1/2 flex flex-col justify-center px-8 sm:px-12 lg:px-20 py-6 max-h-screen overflow-y-auto">
        <div class="max-w-md w-full mx-auto">
            
            {{-- Logo --}}
            <a href="/" class="flex items-center gap-2 mb-6 hover:scale-105 transition-transform w-fit">
                <span class="text-3xl">✈️</span>
                <span class="font-black text-2xl text-purple-900 tracking-tight">Voyage<span class="text-purple-500">Planner</span></span>
            </a>

            <h2 class="text-2xl font-black text-gray-900 mb-1">Rejoignez l'équipage ! 🌍</h2>
            <p class="text-gray-500 mb-6 font-medium text-sm">Créez votre compte gratuitement pour commencer à planifier.</p>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                {{-- Nom --}}
                <div class="space-y-1">
                    <label for="name" class="text-sm font-bold text-gray-700">Nom complet</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" 
                        class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition outline-none text-sm" 
                        placeholder="Ex: Jean Dupont">
                    <x-input-error :messages="$errors->get('name')" class="text-red-500 text-xs font-bold mt-1" />
                </div>

                {{-- Email --}}
                <div class="space-y-1">
                    <label for="email" class="text-sm font-bold text-gray-700">Adresse e-mail</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" 
                        class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition outline-none text-sm" 
                        placeholder="vous@exemple.com">
                    <x-input-error :messages="$errors->get('email')" class="text-red-500 text-xs font-bold mt-1" />
                </div>

                {{-- Ligne des mots de passe (Côte à côte pour gagner de la place) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label for="password" class="text-sm font-bold text-gray-700">Mot de passe</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password" 
                            class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition outline-none text-sm" 
                            placeholder="••••••••">
                        <x-input-error :messages="$errors->get('password')" class="text-red-500 text-xs font-bold mt-1" />
                    </div>

                    <div class="space-y-1">
                        <label for="password_confirmation" class="text-sm font-bold text-gray-700">Confirmer</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" 
                            class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition outline-none text-sm" 
                            placeholder="••••••••">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="text-red-500 text-xs font-bold mt-1" />
                    </div>
                </div>

                {{-- Bouton de soumission --}}
                <button type="submit" class="w-full bg-purple-600 text-white font-bold py-3 mt-2 rounded-xl shadow-lg shadow-purple-200 hover:bg-purple-700 hover:scale-[1.02] transition-all">
                    Créer mon compte
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-gray-600 font-medium">
                Déjà membre ? 
                <a href="{{ route('login') }}" class="font-bold text-purple-600 hover:text-purple-700 underline decoration-2 underline-offset-4">Se connecter</a>
            </p>
        </div>
    </div>

    {{-- CÔTÉ DROIT : IMAGE ILLUSTRATIVE --}}
    <div class="hidden lg:block lg:w-1/2 relative h-screen">
        <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" alt="Paysage de voyage" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-purple-900/90 via-purple-900/20 to-transparent"></div>
        <div class="absolute bottom-12 left-12 right-12 text-white">
            <h3 class="text-4xl font-black mb-3">Le monde n'attend que vous.</h3>
            <p class="text-purple-100 text-lg font-medium">Rejoignez des milliers de voyageurs et organisez vos vacances sans stress.</p>
        </div>
    </div>

</body>
</html>