<?php

namespace App\Http\Controllers;

use App\Models\Rental;

class HistoryController extends Controller
{
    public function index()
    {
        // Filter berdasarkan user yang login (ID: 2)
        $rentals = Rental::with('costume')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('history', compact('rentals'));
    }
}
