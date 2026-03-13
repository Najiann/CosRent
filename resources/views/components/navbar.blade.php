<nav x-data="{ open: false, userMenu: false }" 
     class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-slate-200 shadow-sm">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <a href="/" class="flex items-center group">
                <div class="w-10 h-10 bg-gradient-to-br from-indigo-600 to-violet-700 rounded-xl flex items-center justify-center text-white font-black text-xl shadow-lg shadow-indigo-200 group-hover:rotate-6 transition-all duration-300">
                    C
                </div>
                <div class="ml-3 flex flex-col">
                    <span class="text-xl font-bold tracking-tight text-slate-900 leading-none">
                        Cos<span class="text-indigo-600">Rent</span>
                    </span>
                    <span class="text-[10px] font-semibold text-slate-400 tracking-widest uppercase italic">Premium Costume</span>
                </div>
            </a>

            <div class="hidden md:flex items-center space-x-8">
                <a href="/" class="text-sm font-semibold {{ request()->is('/') ? 'text-indigo-600' : 'text-slate-600 hover:text-indigo-600' }} transition-colors">Home</a>
                <a href="/catalog" class="text-sm font-semibold {{ request()->is('catalog*') ? 'text-indigo-600' : 'text-slate-600 hover:text-indigo-600' }} transition-colors">Catalog</a>
                <a href="/about" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 transition-colors">About</a>

                @guest
                    <div class="flex items-center space-x-4 ml-4">
                        <a href="{{ route('login') }}" class="text-sm font-bold text-slate-700 hover:text-indigo-600 transition-colors">Login</a>
                        <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-6 py-2.5 rounded-full text-sm font-bold shadow-md shadow-indigo-100 hover:bg-indigo-700 hover:shadow-lg transition-all active:scale-95">
                            Register
                        </a>
                    </div>
                @endguest

                @auth
                <div class="relative ml-4">
                    <button @click="userMenu = !userMenu" 
                            @click.away="userMenu = false"
                            class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-slate-50 transition-all border border-transparent hover:border-slate-100 focus:outline-none">
                        <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-xs border border-indigo-200">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <span class="text-sm font-bold text-slate-700">{{ Auth::user()->name }}</span>
                        <svg class="w-4 h-4 text-slate-400 transition-transform duration-200" :class="userMenu ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="userMenu" 
                         x-cloak
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-[100] origin-top-right">
                        
                        <div class="px-4 py-2 border-b border-slate-50 mb-1">
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Main Menu</p>
                        </div>

                        <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2.5 text-sm text-slate-700 hover:bg-indigo-50 hover:text-indigo-600 transition-colors">
                            <span class="mr-3 text-base">📊</span> Dashboard
                        </a>

                        <a href="/history" class="flex items-center px-4 py-2.5 text-sm text-slate-700 hover:bg-indigo-50 hover:text-indigo-600 transition-colors">
                            <span class="mr-3 text-base">🕒</span> Rental History
                        </a>

                        <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2.5 text-sm text-slate-700 hover:bg-indigo-50 hover:text-indigo-600 transition-colors">
                            <span class="mr-3 text-base">👤</span> My Profile
                        </a>

                        <div class="border-t border-slate-50 my-1"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 transition-colors font-bold text-left">
                                <span class="mr-3 text-base">🚪</span> Logout Account
                            </button>
                        </form>
                    </div>
                </div>
                @endauth
            </div>

            <div class="md:hidden flex items-center">
                <button @click="open = !open" class="p-2 rounded-lg text-slate-600 hover:bg-slate-100 focus:outline-none">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path :class="{'hidden': open, 'inline-flex': !open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</nav>