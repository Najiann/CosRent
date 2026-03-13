<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Costume;

class CostumeController extends Controller
{
    public function index()
    {
        return Costume::all();
    }

    public function show($id)
    {
        return Costume::with('rentals')->findOrFail($id);
    }

    public function availability($id)
    {
        $costume = Costume::findOrFail($id);

        $bookedDates = [];

        foreach ($costume->rentals as $rental) {

            $start = $rental->tanggal_pinjam;
            $end = $rental->tanggal_kembali;

            while ($start <= $end) {

                $bookedDates[] = $start;

                $start = date('Y-m-d', strtotime($start . ' +1 day'));
            }   
        }

        return [
            "booked_dates" => $bookedDates
        ];
    }
}