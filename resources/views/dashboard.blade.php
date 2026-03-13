@extends('layouts.main')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    @if(session('success'))
    <div class="bg-emerald-500 text-white p-4 rounded-xl mb-6 shadow-lg shadow-emerald-100 flex items-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-indigo-600 rounded-2xl p-8 text-white shadow-xl shadow-indigo-100 mb-8">
        <h2 class="text-3xl font-bold">Halo, {{ Auth::user()->name }}! 👋</h2>  
        <p class="text-indigo-100 mt-2 text-lg">Senang melihatmu kembali. Mau sewa kostum apa hari ini?</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <a href="/catalog" class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow group">
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center text-orange-600 mb-4 group-hover:scale-110 transition-transform">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                </svg>
            </div>
            <h3 class="font-bold text-slate-800 text-lg">Lihat Katalog</h3>
            <p class="text-slate-500 text-sm mt-1">Cari kostum anime atau baju adat favoritmu.</p>
        </a>

        <a href="/history" class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow group">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 mb-4 group-hover:scale-110 transition-transform">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="font-bold text-slate-800 text-lg">Riwayat Sewa</h3>
            <p class="text-slate-500 text-sm mt-1">Cek status kostum yang sedang kamu pinjam.</p>
        </a>

        <a href="{{ route('profile.edit') }}" class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow group">
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center text-purple-600 mb-4 group-hover:scale-110 transition-transform">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <h3 class="font-bold text-slate-800 text-lg">Edit Profil</h3>
            <p class="text-slate-500 text-sm mt-1">Update data diri atau ganti password akunmu.</p>
        </a>

    </div>

    <div class="mt-8 bg-slate-50 border border-slate-200 border-dashed rounded-2xl p-6 text-center">
        <p class="text-slate-600 italic">"Gunakan kostum terbaikmu dan jadilah bintang di acara tersebut!" - CosRent Team</p>
    </div>

</div>
@endsection