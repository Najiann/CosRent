<?php

namespace App\Http\Controllers;

use App\Models\Costume;
use App\Models\Rental;

class CostumeController extends Controller
{
    public function index()
    {
        $costumes = Costume::all();

        return view('catalog', compact('costumes'));
    }

    public function show($id)
{
    $costume = Costume::findOrFail($id);

    $rentals = Rental::where('costume_id',$id)
    ->where('status','dipinjam')
    ->get(['tanggal_pinjam','tanggal_kembali','tanggal_ready']);
    
    return view('detail', compact('costume', 'rentals'));
}

}