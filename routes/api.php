<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CostumeController;

Route::get('/costumes', [CostumeController::class, 'index']);
Route::get('/costumes/{id}', [CostumeController::class, 'show']);
Route::get('/costumes/{id}/availability', [CostumeController::class, 'availability']);