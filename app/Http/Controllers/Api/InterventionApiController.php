<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Intervention;
namespace App\Http\Controllers\Api; // <-- Doit finir par \Api si le fichier est dans le dossier Api
use Illuminate\Http\Request;

class InterventionApiController extends Controller
{
    public function index()
    {
        // On récupère toutes les interventions
        $interventions = Intervention::all();
        
        // On retourne une réponse JSON (standard pour les Web Services)
        return response()->json([
            'status' => 'success',
            'data' => $interventions
        ], 200);
    }
}