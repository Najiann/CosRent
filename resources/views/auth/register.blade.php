<x-guest-layout>
    <div class="flex flex-col md:flex-row shadow-2xl overflow-hidden rounded-3xl bg-white min-h-[700px] my-4 md:my-10">
        
        <div class="hidden md:flex md:w-5/12 bg-gradient-to-br from-violet-700 to-indigo-800 p-10 flex-col relative overflow-hidden text-white">
            
            <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-violet-400/20 rounded-full -ml-24 -mb-24 blur-3xl"></div>

            <div class="relative z-10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-indigo-700 font-black text-xl shadow-lg">
                        C
                    </div>
                    <span class="text-xl font-bold tracking-tight text-white">Cos<span class="opacity-70">Rent</span></span>
                </div>
            </div>

            <div class="relative z-10 mt-10 flex-grow">
                <h2 class="text-3xl font-black leading-tight mb-6">
                    Mulai petualanganmu <br>
                    <span class="text-violet-200 text-2xl font-bold opacity-90">di dunia Cosplay.</span>
                </h2>

                <div class="mt-8 relative group">
                    <div class="absolute inset-0 bg-violet-400/30 blur-3xl rounded-full scale-75"></div>
                    
                    <img src="https://i.pinimg.com/736x/f0/13/c1/f013c15290610de079bac348f71015ad.jpg" 
                         alt="Register Character" 
                         class="relative z-10 w-full max-w-[250px] mx-auto rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.4)] border-4 border-white/20 transform rotate-3 group-hover:rotate-0 group-hover:scale-105 transition-all duration-500 ease-out">
                </div>
            </div>

            <div class="relative z-10 mt-auto pt-6">
                <p class="text-xs text-indigo-100 italic tracking-wide">"Satu akun untuk ribuan kostum impian."</p>
                <div class="h-1 w-12 bg-violet-300 mt-3 rounded-full"></div>
            </div>
        </div>

        <div class="w-full md:w-7/12 p-8 md:p-12 flex flex-col justify-center bg-white">
            <div class="mb-8 text-center md:text-left">
                <div class="md:hidden flex justify-center mb-6">
                    <div class="w-14 h-14 bg-indigo-600 rounded-2xl flex items-center justify-center text-white font-black text-3xl shadow-xl">
                        C
                    </div>
                </div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight text-center md:text-left">Join the Community!</h1>
                <p class="text-slate-500 mt-2 font-medium">Buat akun CosRent-mu sekarang.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div class="space-y-1.5">
                    <x-input-label for="name" :value="__('Full Name')" class="font-bold text-slate-700 ml-1" />
                    <x-text-input id="name" class="block w-full border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm h-11 px-4 text-sm" type="text" name="name" :value="old('name')" required autofocus placeholder="Nama Lengkap" />
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>

                <div class="space-y-1.5">
                    <x-input-label for="email" :value="__('Email Address')" class="font-bold text-slate-700 ml-1" />
                    <x-text-input id="email" class="block w-full border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm h-11 px-4 text-sm" type="email" name="email" :value="old('email')" required placeholder="email@contoh.com" />
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <x-input-label for="password" :value="__('Password')" class="font-bold text-slate-700 ml-1" />
                        <x-text-input id="password" class="block w-full border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm h-11 px-4 text-sm" type="password" name="password" required placeholder="••••••••" />
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    <div class="space-y-1.5">
                        <x-input-label for="password_confirmation" :value="__('Confirm')" class="font-bold text-slate-700 ml-1" />
                        <x-text-input id="password_confirmation" class="block w-full border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm h-11 px-4 text-sm" type="password" name="password_confirmation" required placeholder="••••••••" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-indigo-100 transform transition-all active:scale-[0.98] flex justify-center items-center gap-2">
                        <span>Create Account</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </button>
                </div>

                <div class="text-center mt-6">
                    <p class="text-sm text-slate-500 font-medium">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="text-indigo-600 font-bold hover:text-indigo-800 transition-colors">Masuk di sini</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>