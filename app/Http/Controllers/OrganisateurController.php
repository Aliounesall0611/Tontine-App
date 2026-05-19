<?php

namespace App\Http\Controllers;

use App\Models\Organisateur;
use Illuminate\Http\Request;

class OrganisateurController extends Controller
{
    /**
     * Afficher la liste des organisateurs.
     *
     * Resource method : index()
     * - Récupère tous les organisateurs triés par nom.
     * - Paginer le résultat pour une meilleure lisibilité.
     */
    public function index()
    {
        // On récupère les organisateurs par ordre alphabétique
        // puis on pagine (10 par page). [web:259][web:261]
        $organisateurs = Organisateur::orderBy('nom')->paginate(10);

        // Vue d'index : admin/pages/organisateur/index.blade.php
        return view('admin.pages.organisateur.index', compact('organisateurs'));
    }

    /**
     * Afficher le formulaire de création d'un organisateur.
     *
     * Resource method : create()
     * - Retourne simplement la vue contenant le formulaire.
     */
    public function create()
    {
        return view('admin.pages.organisateur.create');
    }

    /**
     * Enregistrer un nouvel organisateur.
     *
     * Resource method : store()
     *
     * Étapes :
     * 1. Valider les données du formulaire.
     * 2. Créer un nouvel enregistrement dans la table "organisateurs".
     * 3. Rediriger avec un message de succès.
     */
    public function store(Request $request)
    {
        // 1. Validation des données saisies
        $validated = $request->validate([
            'nom'            => 'required|string|max:255',
            'prenom'         => 'required|string|max:255',
            'adresse'        => 'nullable|string|max:255',
            'date_naissance' => 'required|date|before:today',
            // cni et téléphone doivent être uniques pour éviter les doublons. [web:258][web:260]
            'cni'            => 'required|string|unique:organisateurs,cni',
            'telephone'      => 'required|string|max:20|unique:organisateurs,telephone',
        ]);

        // 2. Création de l'organisateur en utilisant les données validées
        $org = new Organisateur();
        $org->nom            = $validated['nom'];
        $org->prenom         = $validated['prenom'];
        $org->adresse        = $validated['adresse'] ?? null;
        $org->date_naissance = $validated['date_naissance'];
        $org->cni            = $validated['cni'];
        $org->telephone      = $validated['telephone'];
        $org->save();

        // 3. Redirection (ici tu rediriges vers la page d'accueil, tu peux aussi
        //    choisir organisateurs.index si tu veux revenir à la liste).
        return redirect('/')
            ->with('success', 'Organisateur créé avec succès.');
    }

    /**
     * Afficher le détail d'un organisateur.
     *
     * Resource method : show()
     *
     * Grâce au "route model binding", Laravel injecte directement
     * l'instance d'Organisateur correspondant à l'ID dans l'URL.
     */
    public function show(Organisateur $organisateur)
    {
        // On charge la relation "tontines" pour voir toutes les tontines
        // gérées par cet organisateur.
        $organisateur->load('tontines');

        return view('admin.pages.organisateur.show', compact('organisateur'));
    }

    /**
     * Afficher le formulaire d'édition d'un organisateur.
     *
     * Resource method : edit()
     * - Charge l'organisateur à modifier et envoie à la vue.
     */
    public function edit(Organisateur $organisateur)
    {
        return view('admin.pages.organisateur.edit', compact('organisateur'));
    }

    /**
     * Mettre à jour un organisateur dans la base.
     *
     * Resource method : update()
     *
     * Remarque :
     * - Ici, tu ne refais pas les règles unique sur cni/téléphone.
     *   C'est OK si tu ne touches pas à ces champs, mais si tu les
     *   modifies souvent il faudrait adapter avec "unique:...,<id>".
     */
    public function update(Request $request, Organisateur $organisateur)
    {
        // Validation des nouveaux champs
        $validated = $request->validate([
            'nom'       => 'required|string|max:255',
            'prenom'    => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'email'     => 'nullable|email',
            'adresse'   => 'nullable|string|max:255',
        ]);

        // Mise à jour de l'organisateur avec les données validées
        $organisateur->update($validated);

        return redirect()
            ->route('organisateurs.index')
            ->with('success', 'Organisateur mis à jour avec succès.');
    }

    /**
     * Supprimer un organisateur.
     *
     * Resource method : destroy()
     * - Supprime l'enregistrement de la table "organisateurs".
     * - (En fonction de ta logique, tu peux aussi vérifier s'il a des tontines liées.)
     */
    public function destroy(Organisateur $organisateur)
    {
        $organisateur->delete();

        return redirect()
            ->route('organisateurs.index')
            ->with('success', 'Organisateur supprimé avec succès.');
    }
}
