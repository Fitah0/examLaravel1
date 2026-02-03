<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\GarageController; // Un seul import suffit

/*
|--------------------------------------------------------------------------
| API Routes pour React
|--------------------------------------------------------------------------
*/

// Récupérer l'état du garage et le catalogue
Route::get('/garage/status', [GarageController::class, 'index']);
