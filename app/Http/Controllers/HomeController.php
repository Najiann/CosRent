<?php

namespace App\Http\Controllers;

use App\Models\Costume;
class HomeController extends Controller
{
    public function index()
    {
        $costumes = Costume::latest()->take(6)->get();
        return view('home', compact('costumes'));
    }
}
