<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth; // N'oublie pas d'ajouter cet import en haut


class UserController extends Controller
{
    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'nom' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required'
        ]);

        // Création de l'utilisateur
        User::create([
            'nom' => $request->nom,
            'email' => $request->email,
            'password' => Hash::make($request->password), // sécurité !
            'role' => $request->role
        ]);

        return redirect()->back()->with('success', 'Utilisateur créé avec succès');
    }


public function showLoginForm()
{
    return view('users.login');
}
public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        // Redirection spécifique vers les interventions
        return redirect()->route('interventions.index');
    }

    return back()->withErrors(['email' => 'Identifiants incorrects.']);
}
}
