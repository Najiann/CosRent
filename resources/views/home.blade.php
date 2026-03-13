@extends('layouts.main')

@section('title', 'Rent Your Favorite Cosplay - CosRent')

@section('content')
    <div class="space-y-20 pb-20">
        <!-- Hero Section -->
        <section class="relative pt-12 pb-20 lg:pt-24 lg:pb-32 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="lg:grid lg:grid-cols-2 lg:gap-12 items-center">
                    <div>
                        <div
                            class="inline-flex items-center space-x-2 bg-indigo-50 text-indigo-600 px-4 py-2 rounded-full text-sm font-bold mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="currentColor" class="text-amber-400">
                                <polygon
                                    points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                </polygon>
                            </svg>
                            <span>Premium Anime Costumes</span>
                        </div>
                        <h1 class="text-5xl lg:text-7xl font-extrabold text-slate-900 leading-tight mb-8">

                            <span class="block">Rent Your</span>
                            <span class="block">Favorite</span>

                            <span class="relative inline-block">
                                <span class="relative z-10">Cosplay</span>
                                <span class="absolute inset-0 anime-gradient rounded-xl opacity-30 blur-md"></span>
                            </span>

                            <span class="block">Costume</span>

                        </h1>
                        <p class="text-lg text-slate-600 mb-10 max-w-lg leading-relaxed">
                            Step into the shoes of your favorite characters with our high-quality,
                            authentic cosplay rentals. Perfect for conventions, shoots, and parties.
                        </p>
                        <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                            <a href="/catalog"
                                class="px-8 py-4 bg-indigo-600 text-white rounded-2xl font-bold text-lg shadow-xl shadow-indigo-200 hover:scale-105 transition-transform flex items-center justify-center">
                                Explore Catalog
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="ml-2">
                                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
                                    <path d="M3 6h18"></path>
                                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                                </svg>
                            </a>
                            <button
                                class="px-8 py-4 bg-white text-slate-900 border border-slate-200 rounded-2xl font-bold text-lg hover:bg-slate-50 transition-colors">
                                How it Works
                            </button>
                        </div>
                    </div>

                    <div class="mt-16 lg:mt-0 relative">
                        <div class="absolute -top-10 -left-10 w-40 h-40 bg-pink-500/10 rounded-full blur-3xl"></div>
                        <div class="absolute -bottom-10 -right-10 w-60 h-60 bg-indigo-600/10 rounded-full blur-3xl"></div>
                        <div
                            class="relative rounded-[2.5rem] overflow-hidden shadow-2xl rotate-3 hover:rotate-0 transition-transform duration-700">
                            <img src="https://i.pinimg.com/1200x/7a/3d/99/7a3d9958d8bcd748525270589c8a735a.jpg"
                                alt="Hero Cosplay" class="w-full h-auto">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Section -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-3xl font-bold text-slate-900 mb-2">Featured Costumes</h2>
                    <p class="text-slate-500">Handpicked favorites from our community</p>
                </div>
                <a href="/catalog" class="text-indigo-600 font-bold flex items-center hover:underline">
                    See All <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="ml-1">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </a>
            </div>

            <!-- Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">

                @foreach ($costumes as $costume)
                    <div
                        class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all border border-slate-100 group">

                        <div class="relative aspect-[3/4] overflow-hidden">

                            <img src="{{ asset('storage/' . $costume->image) }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">

                            <div
                                class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-indigo-600 shadow-sm">
                                Size {{ $costume->ukuran }}
                            </div>

                            <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/60 to-transparent">
                                <p class="text-white/80 text-xs font-medium">
                                    {{ $costume->karakter }}
                                </p>

                                <h3 class="text-white font-bold text-lg leading-tight">
                                    {{ $costume->nama_kostum }}
                                </h3>
                            </div>

                        </div>

                        <div class="p-5">

                            <div class="flex justify-between items-center mb-4">

                                <div>
                                    <span class="text-2xl font-bold text-slate-900">
                                        Rp {{ number_format($costume->harga_sewa, 0, ',', '.') }}
                                    </span>

                                    <span class="text-slate-500 text-sm">
                                        / 5 day
                                    </span>
                                </div>

                            </div>

                            <a href="{{ route('catalog.show', $costume->id) }}"
                                class="w-full py-3 bg-slate-50 hover:bg-indigo-600 hover:text-white text-slate-900 font-bold rounded-2xl transition-colors flex items-center justify-center group">

                                View Details

                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="ml-1 group-hover:translate-x-1 transition-transform">

                                    <polyline points="9 18 15 12 9 6"></polyline>

                                </svg>

                            </a>

                        </div>

                    </div>
                @endforeach

            </div>
        </section>
    </div>
@endsection
