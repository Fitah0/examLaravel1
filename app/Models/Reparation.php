<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reparation extends Model
{
    use HasFactory;

    // On autorise le remplissage de ces champs
    protected $fillable = ['user_id', 'intervention_id', 'prix_applique', 'statut'];

    // Relation : Une réparation appartient à un Utilisateur (Client)
    public function user() {
        return $this->belongsTo(User::class);
    }

    // Relation : Une réparation appartient à une Intervention
    public function intervention() {
        return $this->belongsTo(Intervention::class);
    }
}