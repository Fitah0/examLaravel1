<?php

namespace App\Models;

// On importe les classes nécessaires à l'authentification
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable // <--- On change "Model" par "Authenticatable"
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nom',
        'email',
        'password',
        'role'
    ];

    // On cache le mot de passe pour qu'il ne soit pas visible dans les exports JSON
    protected $hidden = [
        'password',
        'remember_token',
    ];
}