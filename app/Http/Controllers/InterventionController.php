<?php

namespace App\Http\Controllers;

use App\Models\Intervention;
use App\Models\User; // Importation nécessaire pour compter les clients
use Illuminate\Http\Request;
use App\Models\Reparation; // N'oublie pas l'import en haut !

class InterventionController extends Controller
{
    // Afficher la liste (READ) avec STATISTIQUES
    public function index() {
    $interventions = Intervention::all();
    $montantTotal = $interventions->sum('prix');
    $nombreClients = User::where('role', '!=', 'garage')->count();

    // --- CALCUL RÉEL DE LA CAPACITÉ ---
    $capaciteMax = 2;
    // On compte combien de réparations ont le statut 'en_cours'
    $enCours = Reparation::where('statut', 'en_cours')->count();
    $placesLibres = $capaciteMax - $enCours;

    return view('interventions.index', compact(
        'interventions', 
        'montantTotal', 
        'nombreClients',
        'capaciteMax',
        'enCours',
        'placesLibres'
    ));
}

    // Afficher le formulaire de création
    public function create() {
        return view('interventions.create');
    }

    // Enregistrer en base (CREATE)
    public function store(Request $request) {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'prix' => 'required|numeric',
            'duree_secondes' => 'required|integer',
        ]);

        Intervention::create($data);
        return redirect()->route('interventions.index')->with('success', 'Intervention ajoutée !');
    }

    // Afficher le formulaire de modification (EDIT)
    public function edit(Intervention $intervention) {
        return view('interventions.edit', compact('intervention'));
    }

    // Mettre à jour en base (UPDATE)
    public function update(Request $request, Intervention $intervention) {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'prix' => 'required|numeric',
            'duree_secondes' => 'required|integer',
        ]);

        $intervention->update($data);
        return redirect()->route('interventions.index')->with('success', 'Intervention mise à jour !');
    }

    // Supprimer (DELETE)
    public function destroy(Intervention $intervention) {
        $intervention->delete();
        return redirect()->back()->with('success', 'Supprimé !');
    }

public function getInterventions() {
    // On ne renvoie que ce qui est actif pour le jeu
    $actives = Intervention::where('is_active', true)->get();
    return response()->json($actives);
}

// Ajoute aussi une petite fonction pour changer le statut rapidement
public function toggleStatus(Intervention $intervention) 
{
    // Si c'est 1, ça devient 0. Si c'est 0, ça devient 1.
    $intervention->is_active = !$intervention->is_active;
    $intervention->save();

    return redirect()->back()->with('success', 'Le statut a été modifié !');
}

// ... à l'intérieur de la classe ...

public function historique() {
    // On récupère les réparations avec les infos du client et de l'intervention liée
    $reparations = Reparation::with(['user', 'intervention'])->latest()->get();
    
    // Calcul du chiffre d'affaires total
    $chiffreAffaire = $reparations->sum('prix_applique');

    return view('interventions.historique', compact('reparations', 'chiffreAffaire'));
}

public function simulerVente(Intervention $intervention) {
    $capaciteMax = 2;
    $enCours = Reparation::where('statut', 'en_cours')->count();

    // VERIFICATION : Est-ce qu'il y a de la place ?
    if ($enCours >= $capaciteMax) {
        return redirect()->back()->with('error', 'Désolé, l’atelier est complet (max 2 voitures) !');
    }

    // Création de la réparation
    Reparation::create([
        'user_id' => auth()->id() ?? 1, // On prend l'admin par défaut si personne n'est connecté
        'intervention_id' => $intervention->id,
        'prix_applique' => $intervention->prix,
        'statut' => 'en_cours', // Elle commence "en cours" pour occuper une place
    ]);

    return redirect()->route('interventions.index')->with('success', 'Réparation lancée ! Une place est occupée.');
}

public function terminerReparation(Reparation $reparation) {
    $reparation->update(['statut' => 'termine']);
    
    return redirect()->back()->with('success', 'Réparation terminée ! Une place s’est libérée dans l’atelier.');
}
}