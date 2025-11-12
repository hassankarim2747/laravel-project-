<?php
// app/Models/NouveauMedecin.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NouveauMedecin extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', 'prenom', 'specialite', 'email','numCertificat', 'telephone', 'ville', 'password'
    ];

    // Masquer le mot de passe lors de la récupération des données
    protected $hidden = ['mot_de_passe'];
}
