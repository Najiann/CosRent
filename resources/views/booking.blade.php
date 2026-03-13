@extends('layouts.main')
@if ($errors->any())
    <div style="background:red;color:white;padding:10px">
        {{ $errors }}
    </div>
@endif
@section('title', 'Booking - CosRent')

@section('content')
    <div class="max-w-4xl mx-auto px-4 py-12">
        <div class="lg:grid lg:grid-cols-3 lg:gap-12">
            <!-- Summary -->
            <div class="lg:col-span-1 mb-12 lg:mb-0">
                <div class="bg-white    p-6 rounded-3xl border border-slate-100 shadow-sm sticky top-24">
                    <h3 class="text-lg font-bold text-slate-900 mb-6">Booking Summary</h3>
                    <div class="flex items-center space-x-4 mb-6">
                        <img src="{{ asset('storage/' . $costume->image) }}" class="w-16 h-16 rounded-xl object-cover">
                        <div>
                            <p class="font-bold text-slate-900 leading-tight">{{ $costume->nama_kostum }}</p>
                            <p class="text-slate-500 text-xs">{{ $costume->size }}</p>
                        </div>
                    </div>
                    <div class="space-y-3 py-4 border-y border-slate-50">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Price per 3 day</span>
                            <span class="font-bold text-slate-900">Rp.
                                {{ number_format($costume->harga_sewa, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Service Fee</span>
                            <span class="font-bold text-slate-900">Rp. 5.000</span>
                        </div>
                    </div>
                    <div class="flex justify-between items-center pt-4">
                        <span class="font-bold text-slate-900">Total</span>
                        <span class="text-2xl font-black text-indigo-600">Rp.
                            {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div class="lg:col-span-2">
                <div class="bg-white p-8 lg:p-12 rounded-[2.5rem] border border-slate-100 shadow-sm">
                    <h2 class="text-3xl font-black text-slate-900 mb-8">Rental Details</h2>
                    <form action="{{ route('booking.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <input type="hidden" name="costume_id" value="{{ $costume->id }}">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-slate-700 ml-1">Full Name</label>
                                <input required type="text" name="nama" placeholder="Enter your name"
                                    class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-indigo-600 outline-none transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-slate-700 ml-1">Phone Number</label>
                                <input required type="tel" name="no_hp" placeholder="+1 (555) 000-0000"
                                    class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-indigo-600 outline-none transition-all">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-700 ml-1">Delivery Address</label>
                            <textarea required rows="3" name="alamat" placeholder="Enter your full shipping address"
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-indigo-600 outline-none transition-all resize-none"></textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-slate-700 ml-1">Rental Start Date</label>
                                <input type="date" name="tanggal_pinjam" value="{{ $start }}" readonly
                                    class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-indigo-600 outline-none transition-all">
                            </div>
                            <div class="space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="text-slate-500">Duration</span>
                                    <span class="font-bold text-slate-900">
                                        {{ $durasi }} days
                                    </span>
                                </div>
                                <input type="text" name="durasi" value="{{ $durasi }}" readonly
                                    class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-indigo-600 outline-none transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-slate-700 ml-1">Return Date</label>
                                <input type="date" value="{{ $end }}" readonly
                                    class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-indigo-600 outline-none transition-all">
                            </div>
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full py-5 bg-indigo-600 text-white rounded-2xl font-black text-xl shadow-xl shadow-indigo-200 hover:scale-[1.01] transition-transform active:scale-95">
                            Confirm Booking
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
