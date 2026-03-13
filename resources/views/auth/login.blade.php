<x-guest-layout>
    <div class="flex flex-col md:flex-row shadow-2xl overflow-hidden rounded-3xl bg-white min-h-[650px] my-4 md:my-10">
        
        <div class="hidden md:flex md:w-5/12 bg-gradient-to-br from-indigo-600 to-violet-800 p-10 flex-col relative overflow-hidden text-white">
            
            <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-indigo-400/20 rounded-full -ml-24 -mb-24 blur-3xl"></div>

            <div class="relative z-10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-indigo-700 font-black text-xl shadow-lg">
                        C
                    </div>
                    <span class="text-xl font-bold tracking-tight text-white">Cos<span class="opacity-70">Rent</span></span>
                </div>
            </div>

            <div class="relative z-10 mt-12 flex-grow">
                <h2 class="text-3xl font-black leading-tight mb-8">
                    Masuk dan pilih <br>
                    <span class="text-indigo-200">Karakter favoritmu.</span>
                </h2>

                <div class="mt-10 relative group">
                    <div class="absolute inset-0 bg-indigo-400/30 blur-3xl rounded-full scale-75 group-hover:scale-90 transition-transform duration-700"></div>
                    
                    <img src="https://i.pinimg.com/736x/92/26/ca/9226cacaf43523883c6ed55637b659f0.jpg" 
                         alt="Cosplay Character" 
                         class="relative z-10 w-full max-w-[260px] mx-auto rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.3)] border-4 border-white/20 transform -rotate-3 group-hover:rotate-0 group-hover:scale-105 transition-all duration-500 ease-out">
                </div>
            </div>

            <div class="relative z-10 mt-auto pt-6">
                <p class="text-xs text-indigo-100 italic tracking-wide">"Gunakan kostum terbaikmu dan jadilah bintang!"</p>
                <div class="h-1 w-12 bg-indigo-300 mt-3 rounded-full"></div>
            </div>
        </div>

        <div class="w-full md:w-7/12 p-8 md:p-14 flex flex-col justify-center bg-white">
            <div class="mb-10 text-center md:text-left">
                <div class="md:hidden flex justify-center mb-6">
                    <div class="w-14 h-14 bg-indigo-600 rounded-2xl flex items-center justify-center text-white font-black text-3xl shadow-xl shadow-indigo-100">
                        C
                    </div>
                </div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Welcome Back!</h1>
                <p class="text-slate-500 mt-2 font-medium">Senang melihatmu kembali di CosRent.</p>
            </div>

            <x-auth-session-status class="mb-6" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div class="space-y-1.5">
                    <x-input-label for="email" :value="__('Email Address')" class="font-bold text-slate-700 ml-1" />
                    <x-text-input id="email" class="block w-full border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm h-12 px-4 transition-all" 
                                   type="email" name="email" :value="old('email')" required autofocus placeholder="name@email.com" />
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <div class="space-y-1.5">
                    <div class="flex justify-between items-center px-1">
                        <x-input-label for="password" :value="__('Password')" class="font-bold text-slate-700" />
                        @if (Route::has('password.request'))
                            <a class="text-xs font-bold text-indigo-600 hover:underline" href="{{ route('password.request') }}">
                                Lupa Password?
                            </a>
                        @endif
                    </div>
                    <x-text-input id="password" class="block w-full border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm h-12 px-4 transition-all"
                                    type="password" name="password" required placeholder="••••••••" />
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <div class="flex items-center ml-1">
                    <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500 w-5 h-5 transition-all" name="remember">
                    <span class="ms-3 text-sm font-semibold text-slate-600 italic">{{ __('Biarkan saya tetap masuk') }}</span>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-indigo-100 transform transition-all active:scale-[0.98] flex justify-center items-center gap-2">
                        <span>Sign In to CosRent</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </button>
                </div>

                <div class="text-center mt-10">
                    <p class="text-sm text-slate-500 font-medium">
                        Belum punya akun? 
                        <a href="{{ route('register') }}" class="text-indigo-600 font-bold hover:text-indigo-800 transition-colors">Daftar Sekarang</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>