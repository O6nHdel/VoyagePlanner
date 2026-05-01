<nav x-data="{ open: false }" class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex items-center gap-8">
                <a href="{{ route('voyages.index') }}" class="text-2xl font-black text-blue-600 tracking-tighter flex items-center gap-2">
                    <span class="bg-blue-600 text-white p-1.5 rounded-lg shadow-lg shadow-blue-200">VP</span>
                    <span class="text-gray-900">VOYAGE<span class="text-blue-600">PLANNER</span></span>
                </a>

                <div class="hidden sm:flex items-center space-x-4">
                    <a href="{{ route('voyages.index') }}" 
                       class="px-4 py-2 rounded-xl text-sm font-bold transition {{ request()->routeIs('voyages.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-500 hover:bg-gray-50' }}">
                        🌍 Mes Voyages
                    </a>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <div class="flex items-center gap-4 bg-gray-50 p-1.5 pr-4 rounded-2xl border border-gray-100">
                    <div class="h-10 w-10 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center text-white font-bold shadow-md">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    
                    <div class="flex flex-col">
                        <span class="text-xs font-bold text-gray-900 leading-tight">{{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-[10px] font-bold text-red-400 hover:text-red-600 uppercase tracking-widest text-left">
                                Déconnexion
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="p-2 rounded-xl bg-gray-50 text-gray-400">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-t border-gray-100 p-4">
        <a href="{{ route('voyages.index') }}" class="block px-4 py-3 rounded-xl text-base font-bold text-gray-700 hover:bg-gray-50">Mes Voyages</a>
        <div class="pt-4 mt-4 border-t border-gray-100">
            <div class="px-4 py-2 text-xs font-bold text-gray-400 uppercase">Compte</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-3 text-red-500 font-bold">Déconnexion</button>
            </form>
        </div>
    </div>
</nav>