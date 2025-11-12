<?php
namespace App\Http\Controllers;


use App\Http\Controllers\Controller;
use App\Models\Disponibilite;
use Illuminate\Http\Request;
use App\Models\Medecin;
use App\Models\User;



class DisponibiliteController extends Controller
{
    public function index()
    {
        $disponibilites = medecin::all();
        return view('medecin.disponibilites', compact('disponibilites'));
    }
   


}
