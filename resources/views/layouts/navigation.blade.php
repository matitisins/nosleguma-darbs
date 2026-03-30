<nav x-data="{ open: false }" class="bg-slate-900 border-b border-slate-800 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div class="p-2 bg-indigo-600 rounded-xl group-hover:rotate-12 transition-transform shadow-lg shadow-indigo-500/30">
                        <img src="{{ asset('images/logo.png') }}" class="w-8 h-8 invert" alt="Logo">
                    </div>
                    <span class="text-2xl font-black text-white tracking-tight">Quizzinho</span>
                </a>

                <div class="hidden space-x-4 sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-slate-300 hover:text-white border-indigo-500">
                        Play Game
                    </x-nav-link>
                    <x-nav-link :href="route('leaderboard')" :active="request()->routeIs('leaderboard')" class="text-slate-300 hover:text-white border-indigo-500">
                        Leaderboard
                    </x-nav-link>
                </div>
            </div>

            <div class="flex items-center">
                <div class="flex items-center gap-3 px-4 py-2 bg-slate-800 rounded-full border border-slate-700 shadow-inner">
                    <div class="w-7 h-7 rounded-full overflow-hidden bg-indigo-500 flex items-center justify-center">
                        @if(Auth::user()->profile_photo_path)
                            <img src="{{ asset('storage/'.Auth::user()->profile_photo_path) }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-[10px] font-black text-white">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                        @endif
                    </div>
                    <span class="text-sm font-bold text-slate-200">{{ Auth::user()->name }}</span>
                </div>
                
                <form method="POST" action="{{ route('logout') }}" class="ms-4">
                    @csrf
                    <button type="submit" class="text-slate-500 hover:text-red-400 text-xs font-bold uppercase tracking-wider transition-colors">Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>