<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Models\Costume;
use Carbon\Carbon;


class BookingController extends Controller
{
    public function create(Request $request)
    {
        $costume = Costume::FindOrFail($request->costume);

        $start = $request->start;
        $end = $request->end;

        $durasi = Carbon::parse($start)->diffInDays(Carbon::parse($end)) + 1;

        $paket = ceil($durasi / 3);

        $total = $paket * $costume->harga_sewa;

        return view('booking', compact(
            'costume',
            'start',
            'end',
            'durasi',
            'total'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'no_hp' => 'required',
            'alamat' => 'required',
            'costume_id' => 'required|exists:costumes,id',
            'tanggal_pinjam' => 'required|date',
            'durasi' => 'required|integer|min:3'
        ]);

        // buat customer dulu
        $customer = Customer::create([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat
        ]);

        Rental::create([
            'user_id' => auth()->id(),
            'customer_id' => $customer->id,
            'costume_id' => $request->costume_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'durasi' => intval($request->durasi)
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Pesanan berhasil dibuat!');
    }
}
