<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Api\GarageController;

// --- ROUTES POUR REACT (API) ---

// Inscription (Celle utilisée par ton formulaire React)
// On choisit GarageController@register car c'est là qu'on a mis la logique JSON
Route::post('/register', [GarageController::class, 'register']);

// Authentification
Route::post('/login', [UserController::class, 'login']);

// Gestion du Garage (Catalogue et Stats)
Route::get('/garage/status', [GarageController::class, 'index']);
Route::get('/garage/historique', [GarageController::class, 'historique']);
Route::post('/garage/intervention', [GarageController::class, 'store']);
Route::put('/garage/intervention/{intervention}', [GarageController::class, 'update']);
Route::delete('/garage/intervention/{intervention}', [GarageController::class, 'destroy']);
Route::post('/garage/simuler/{intervention}', [GarageController::class, 'simulerVente']);


// --- ROUTES BLADE (Si tu en as encore besoin pour les tests) ---

Route::get('/login', [UserController::class, 'showLoginForm'])->name('login');

// Note: On commente ou supprime les anciennes routes qui font doublon
// Route::get('/register', [UserController::class, 'create']);
// Route::post('/register', [UserController::class, 'store']);