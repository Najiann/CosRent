@extends('layouts.main')

@section('title', 'Costume Detail - CosRent')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <a href="/catalog" class="flex items-center text-slate-600 font-bold mb-8 hover:text-indigo-600 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Back to Catalog
        </a>

        <div class="lg:grid lg:grid-cols-2 lg:gap-16 items-start">
            <!-- Left: Image -->
            <div class="rounded-[2.5rem] overflow-hidden shadow-2xl mb-12 lg:mb-0">
                <img src="{{ asset('storage/' . $costume->image) }}" alt="Costume" class="w-full h-auto">
            </div>

            <!-- Right: Info -->
            <div class="space-y-8">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <span
                            class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">{{ $costume->karakter }}</span>
                        <span
                            class="bg-pink-50 text-pink-600 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">Size:
                            {{ $costume->ukuran }}</span>
                    </div>
                    <h1 class="text-4xl font-black text-slate-900 mb-2">{{ $costume->nama_kostum }}</h1>
                    <p class="text-xl text-slate-500 font-medium">Character: {{ $costume->karakter }}</p>
                </div>

                <div class="flex items-center space-x-6 py-6 border-y border-slate-100">
                    <div>
                        <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Price</p>
                        <p class="text-3xl font-black text-slate-900">Rp {{ number_format($costume->harga_sewa, 2) }}<span
                                class="text-lg text-slate-400 font-normal"> / 3 day</span></p>
                    </div>
                    <div class="w-px h-12 bg-slate-100"></div>
                    <div>
                        <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Rating</p>
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="currentColor" class="text-amber-400 mr-1">
                                <polygon
                                    points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                </polygon>
                            </svg>
                            <span class="text-xl font-bold text-slate-900">4.9</span>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 className="text-lg font-bold text-slate-900">Description</h3>
                    <p class="text-slate-600 leading-relaxed">
                        {{ $costume->deskripsi ?? 'No description available for this costume.' }}
                    </p>
                </div>

                <!-- Availability Calendar Mockup -->
                <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">

                    <!-- Navigation -->
                    <div class="flex justify-between items-center mb-6">
                        <button id="prevMonth" class="px-3 py-1 bg-slate-200 rounded-lg">Prev</button>

                        <h3 id="monthTitle" class="text-lg font-bold text-slate-900"></h3>

                        <button id="nextMonth" class="px-3 py-1 bg-slate-200 rounded-lg">Next</button>
                    </div>

                    <!-- Legend -->
                    <div class="flex gap-4 mb-4">
                        <div class="flex items-center gap-2">
                            <span class="w-4 h-4 bg-red-500 rounded"></span>
                            <span class="text-sm text-slate-600">Rented</span>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="w-4 h-4 bg-orange-500 rounded"></span>
                            <span class="text-sm text-slate-600">Cleaning</span>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="w-4 h-4 bg-green-500 rounded"></span>
                            <span class="text-sm text-slate-600">Selected</span>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="w-4 h-4 bg-indigo-300 rounded"></span>
                            <span class="text-sm text-slate-600">Available</span>
                        </div>
                    </div>

                    <!-- Calendar Grid -->
                    <div id="calendarGrid" class="grid grid-cols-7 gap-2 text-center"></div>

                </div>
                <a id="bookBtn" class="block w-full py-5 bg-indigo-600 text-white text-center rounded-2xl">
                    Book Now
                </a>
            </div>
        </div>
    </div>

    <script>
        window.rentalsData = @json($rentals);
        window.costumeId = {{ $costume->id }};
    </script>

@endsection
