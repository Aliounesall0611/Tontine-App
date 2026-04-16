<?php

namespace App\Http\Controllers;

use App\Models\Organisateur;
use Illuminate\Http\Request;

class OrganisateurController extends Controller
{
    public function create()
    {
        return view('admin.pages.organisateur.organisateur');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'            => 'required|string|max:255',
            'prenom'         => 'required|string|max:255',
            'adresse'        => 'nullable|string|max:255',
            'date_naissance' => 'required|date|before:today',
            'cni'            => 'required|string|unique:organisateurs,cni',
            'telephone'      => 'required|string|max:20|unique:organisateurs,telephone',
        ]);

        // Utiliser les données validées
        $org = new Organisateur();
        $org->nom            = $validated['nom'];
        $org->prenom         = $validated['prenom'];
        $org->adresse        = $validated['adresse'] ?? null;
        $org->date_naissance = $validated['date_naissance'];
        $org->cni            = $validated['cni'];
        $org->telephone      = $validated['telephone'];
        $org->save();

        return redirect('/')
            ->with('success', 'Organisateur créé avec succès.');
    }
}
