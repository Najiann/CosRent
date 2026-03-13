<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CostumeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HistoryController;

Route::get('/', function () {
    $costumes = \App\Models\Costume::take(6)->get();
    return view('welcome', compact('costumes'));
});

Route::get('/catalog', [CostumeController::class, 'index'])->name('catalog');
Route::get('/catalog/{id}', [CostumeController::class, 'show'])->name('catalog.show');

Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store')->middleware('auth');

Route::get('/history', [HistoryController::class, 'index'])
    ->middleware('auth')
    ->name('history');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('about', function () {
    return view('about');
})->name('about');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
