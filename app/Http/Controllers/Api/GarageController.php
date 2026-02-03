<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Intervention;
use App\Models\Reparation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GarageController extends Controller {
    
    public function index() {
        $enCours = Reparation::where('statut', 'en_cours')->count();
        return response()->json([
            'catalogue' => Intervention::all(),
            'stats' => [
                'occupation' => $enCours,
                'capacite_max' => 2,
                'is_full' => $enCours >= 2
            ],
            'total_clients' => User::where('role', 'Client')->count()
        ]);
    }

    // --- CETTE FONCTION SERT À CRÉER UN SERVICE (Vidange, Freins, etc.) ---
    public function store(Request $request) {
        $request->validate([
            'nom' => 'required|string',
            'prix' => 'required|numeric',
            'duree_secondes' => 'required|integer'
        ]);

        $intervention = Intervention::create($request->all());
        return response()->json($intervention, 201);
    }

    // --- CETTE FONCTION SERT À L'INSCRIPTION (User) ---
    // Note : Tu peux la mettre ici ou dans un UserController
    public function register(Request $request) {
        $request->validate([
            'nom' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:4',
            'role' => 'required'
        ]);

        $user = User::create([
            'name' => $request->nom, 
            'email' => $request->email,
            'password' => Hash::make($request->password), // Toujours hasher !
            'role' => $request->role,
        ]);

        return response()->json($user, 201);
    }

    public function update(Request $request, Intervention $intervention) {
        $intervention->update($request->all());
        return response()->json($intervention);
    }

    public function destroy(Intervention $intervention) {
        $intervention->delete();
        return response()->json(['message' => 'Supprimé !']);
    }

    public function historique() {
        return response()->json(Reparation::with(['user', 'intervention'])->latest()->get());
    }
}