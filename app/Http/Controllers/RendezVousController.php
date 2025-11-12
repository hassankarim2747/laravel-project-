<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medecin;

class RendezVousController extends Controller
{
    public function create(Request $request)
    {
        $medecinId = $request->query('medecin_id');
        $timeSlot = $request->query('time_slot');

        // Récupérer les informations du médecin
        $medecin = Medecin::findOrFail($medecinId);

        // Afficher la vue avec les informations du médecin et l'heure du rendez-vous
        return view('rendez-vous.create', compact('medecin', 'timeSlot'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'medecin_id' => 'required|exists:medecins,id',
            'time_slot' => 'required',
            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required|email',
            'telephone' => 'required',
        ]);

        // Enregistrer le rendez-vous dans la base de données
        // Exemple :
        RendezVous::create([
            'medecin_id' => $request->medecin_id,
            'time_slot' => $request->time_slot,
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
        ]);

        return redirect()->route('rendez-vous.index')->with('success', 'Rendez-vous confirmé !');
    }
}