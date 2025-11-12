<?php

namespace App\Http\Controllers;

use App\Models\Disponibilite;
use App\Models\Medecin;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;


class MedecinController extends Controller
{
    // Afficher le formulaire d'inscription des médecins
    public function showRegistrationForm()
    {
        return view('auth.register-medecin');  // Vue pour l'inscription d'un médecin
    }

    // Afficher le formulaire de connexion des médecins
    public function showLoginForm()
    {
        return view('auth.login-medecin');  // Vue pour la connexion d'un médecin
    }

    // Afficher la liste des médecins avec filtre par spécialité
    public function index(Request $request)
    {
        // Liste statique des spécialités (optionnel, à remplacer par une table si nécessaire)
        $specialites = ['Généraliste', 'Dentiste', 'Cardiologue', 'Dermatologue', 'Pédiatre', 'Ophtalmologue', 'Gynécologue', 'Neurologue', 'Orthopédiste', 'Psychiatre'];

        // Récupérer la spécialité sélectionnée par l'utilisateur
        $specialiteChoisie = $request->input('specialite');

        // Filtrer les médecins selon la spécialité sélectionnée
        $medecins = Medecin::when($specialiteChoisie, function ($query, $specialiteChoisie) {
            return $query->where('specialite', $specialiteChoisie);
        })->get();

        return view('medecins.index', compact('medecins', 'specialites', 'specialiteChoisie'));
    }

    // Afficher le formulaire pour ajouter un médecin
    public function create()
    {
        return view('medecins.create');
    }

    // Enregistrer un nouveau médecin
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'specialite' => 'required|string|max:255',
            'email' => 'required|email|unique:medecins',
            'telephone' => 'required|string|max:20',
            'adresse' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        Medecin::create($request->all());

        return redirect()->route('medecins.index')->with('success', 'Médecin ajouté avec succès.');
    }

    // Afficher les disponibilités et informations pour prendre un rendez-vous
    public function redez($id)
    {
        $medecin = Medecin::find($id);
        $patient = User::findOrFail($id); 

        if (!$medecin) {
            return redirect()->route('medecins.index')->with('error', 'Médecin non trouvé.');
        }

        $disponibilites = Disponibilite::where('medecin_id', $medecin->id)->get();

        return view('medecins.redez', compact('medecin','patient', 'disponibilites'));
    }
}
