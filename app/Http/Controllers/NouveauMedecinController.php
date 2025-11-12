<?php
// app/Http/Controllers/NouveauMedecinController.php
// app/Http/Controllers/NouveauMedecinController.php

namespace App\Http\Controllers;

use App\Models\NouveauMedecin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class NouveauMedecinController extends Controller
{
    public function create()
    {
        return view('nouveau_medecins.create');
    }

    public function store(Request $request)
    {
        // Validation des données
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'specialite' => 'required|string|max:255',
            'email' => 'required|email|unique:nouveau_medecins',
            'telephone' => 'required|string|max:20',
            'ville' => 'required|string|max:255',
            'mot_de_passe' => 'required|string|min:8|confirmed',
        ]);

        // Création du nouveau médecin
        NouveauMedecin::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'specialite' => $request->specialite,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'ville' => $request->ville,
            'password' => Hash::make($request->mot_de_passe), // Hash du mot de passe
        ]);

        return redirect()->route('login')->with('success', 'Inscription réussie, vous pouvez maintenant vous connecter.');
    }
}
