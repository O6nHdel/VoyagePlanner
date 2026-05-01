<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - VoyagePlanner</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="antialiased bg-white font-sans flex min-h-screen">

    {{-- CÔTÉ GAUCHE : FORMULAIRE --}}
    <div class="w-full lg:w-1/2 flex flex-col justify-center px-8 sm:px-16 lg:px-24">
        <div class="max-w-md w-full mx-auto">
            
            {{-- Logo --}}
            <a href="/" class="flex items-center gap-2 mb-12 hover:scale-105 transition-transform w-fit">
                <span class="text-3xl">✈️</span>
                <span class="font-black text-2xl text-purple-900 tracking-tight">Voyage<span class="text-purple-500">Planner</span></span>
            </a>

            <h2 class="text-3xl font-black text-gray-900 mb-2">Bon retour ! 👋</h2>
            <p class="text-gray-500 mb-8 font-medium">Connectez-vous pour retrouver vos carnets de voyage.</p>

            {{-- Statut de session (ex: mot de passe réinitialisé) --}}
            <x-auth-session-status class="mb-4 text-green-600 font-bold bg-green-50 p-4 rounded-xl" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                {{-- Email --}}
                <div class="space-y-2">
                    <label for="email" class="text-sm font-bold text-gray-700">Adresse e-mail</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                        class="w-full bg-gray-50 border border-gray-200 rounded-xl p-4 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition outline-none" 
                        placeholder="vous@exemple.com">
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-sm font-medium" />
                </div>

                {{-- Mot de passe --}}
                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <label for="password" class="text-sm font-bold text-gray-700">Mot de passe</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm font-bold text-purple-600 hover:text-purple-700 transition">Mot de passe oublié ?</a>
                        @endif
                    </div>
                    <input id="password" type="password" name="password" required autocomplete="current-password" 
                        class="w-full bg-gray-50 border border-gray-200 rounded-xl p-4 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition outline-none" 
                        placeholder="••••••••">
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-sm font-medium" />
                </div>

                {{-- Se souvenir de moi --}}
                <div class="flex items-center">
                    <input id="remember_me" type="checkbox" name="remember" class="w-5 h-5 rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                    <label for="remember_me" class="ml-3 text-sm text-gray-600 font-medium cursor-pointer">Se souvenir de moi</label>
                </div>

                {{-- Bouton de soumission --}}
                <button type="submit" class="w-full bg-purple-600 text-white font-bold py-4 rounded-xl shadow-lg shadow-purple-200 hover:bg-purple-700 hover:scale-[1.02] transition-all">
                    Se connecter
                </button>
            </form>

            <p class="mt-8 text-center text-sm text-gray-600 font-medium">
                Pas encore de compte ? 
                <a href="{{ route('register') }}" class="font-bold text-purple-600 hover:text-purple-700 underline decoration-2 underline-offset-4">S'inscrire</a>
            </p>
        </div>
    </div>

    {{-- CÔTÉ DROIT : IMAGE ILLUSTRATIVE --}}
    <div class="hidden lg:block lg:w-1/2 relative">
        <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" alt="Avion en vol" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-purple-900/90 via-purple-900/20 to-transparent"></div>
        <div class="absolute bottom-12 left-12 right-12 text-white">
            <h3 class="text-4xl font-black mb-3">Prêt pour l'aventure ?</h3>
            <p class="text-purple-100 text-lg font-medium">Laissez l'IA organiser votre itinéraire pendant que vous bouclez vos valises.</p>
        </div>
    </div>

</body>
</html>