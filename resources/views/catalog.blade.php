@extends('layouts.main')

@section('title', 'Costume Catalog - CosRent')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-12">
            <h1 class="text-4xl font-bold text-slate-900 mb-4">Costume Catalog</h1>
            <p class="text-slate-600">Find the perfect outfit for your next event</p>
        </div>

        <!-- Filters -->
        <div class="flex flex-col md:flex-row gap-6 mb-12">
            <div class="relative flex-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="text" placeholder="Search by character, anime, or name..."
                    class="w-full pl-12 pr-4 py-4 bg-white border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none transition-all">
            </div>
            <div class="flex gap-2 overflow-x-auto pb-2 md:pb-0">
                <button
                    class="px-6 py-4 rounded-2xl font-bold bg-indigo-600 text-white shadow-lg shadow-indigo-200 whitespace-nowrap">All
                    Sizes</button>
                <button
                    class="px-6 py-4 rounded-2xl font-bold bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 whitespace-nowrap">Size
                    S</button>
                <button
                    class="px-6 py-4 rounded-2xl font-bold bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 whitespace-nowrap">Size
                    M</button>
                <button
                    class="px-6 py-4 rounded-2xl font-bold bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 whitespace-nowrap">Size
                    L</button>
                <button
                    class="px-6 py-4 rounded-2xl font-bold bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 whitespace-nowrap">Size
                    XL</button>
            </div>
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
                                    / 3 day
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
    </div>
@endsection
