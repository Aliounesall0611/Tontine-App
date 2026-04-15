<?php

namespace App\Http\Controllers;

use App\Models\Organisateur;
use Illuminate\Http\Request;

class OrganisateurController extends Controller
{
    public function create(){
        return view('admin.pages.organisateur.organisateur');
    }

    public function store(Request $request){
        $validated = $request->validate([
            'nom' => 'required | string | max:255',
            'prenom' => 'required | string | max:255',
            'adresse' => 'nullable | string | max:255',
            'date_naissance' => 'required | date | before:today',
            'cni' => 'required | string| unique:organisateurs, cni',
            'telephne' => 'required | string | max: 20 | unique:organisateurs, telephone'        ]);

        $org = new Organisateur;
        $org->nom = $request->nom;
        $org->prenom = $request->prenom;
        $org->adresse = $request->adresse;
        $org->date_naissance = $request->date_naissance;
        $org->cni = $request->cni;
        $org->telephone = $request->telephone;
        $org->save();

        return redirect('/')->with('success', 'Organisateur créé avec succès .');
    }
}
