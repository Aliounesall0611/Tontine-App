<?php

namespace App\Http\Controllers;

use App\Models\Membre;
use App\Models\Tontine;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MembreController extends Controller
{
    /**
     * Afficher la liste des membres.
     *
     * Resource method : index()
     * - Récupère tous les membres avec leur tontine associée.
     * - Trie par nom.
     * - Paginer pour ne pas surcharger la page.
     */
    public function index()
    {
        // with('tontine') évite le problème N+1 en chargeant la tontine de chaque membre en une requête. [web:185]
        $membres = Membre::with('tontine')
            ->orderBy('nom')
            ->paginate(10);

        // On envoie la liste paginée à la vue "membres.index"
        return view('membres.index', compact('membres'));
    }

    /**
     * Afficher le formulaire de création d'un membre.
     *
     * Resource method : create()
     * - On prépare la liste des tontines pour un <select> dans le formulaire.
     */
    public function create()
    {
        // Toutes les tontines triées par nom
        $tontines = Tontine::orderBy('nom')->get();

        return view('membres.create', compact('tontines'));
    }

    /**
     * Enregistrer un nouveau membre en base.
     *
     * Resource method : store()
     *
     * Particularité :
     * - On crée à la fois :
     *   1) un enregistrement dans la table "membres"
     *   2) un enregistrement dans la table "users" lié à ce membre
     *      (pour qu'il puisse se connecter avec le rôle "membre").
     */
    public function store(Request $request)
    {
        // 1. Validation des données du formulaire
        $validated = $request->validate([
            'nom'             => 'required|string|max:255',
            'prenom'          => 'nullable|string|max:255',
            'telephone'       => 'required|string|max:20|unique:membres,telephone',
            'adresse'         => 'nullable|string|max:255',
            'date_naissance'  => 'nullable|date|before:today',
            'cni'             => 'required|string|max:50|unique:membres,cni',
            'tontine_id'      => 'required|exists:tontines,id',
            'email'           => 'required|email|max:255|unique:membres,email',
            'password'        => 'required|string|min:8|confirmed',
        ]);

        // 2. Préparer les données pour la table "membres"
        // On retire les champs liés à l'authentification (password, password_confirmation),
        // qui serviront uniquement pour la création du User.
        $membreData = collect($validated)
            ->except(['password', 'password_confirmation'])
            ->toArray();

        // 3. Création du membre dans la table "membres"
        $membre = Membre::create($membreData);

        // 4. Création du User lié à ce membre
        //    - name = "nom prénom"
        //    - email = email du membre
        //    - password = hash du mot de passe saisi
        //    - role = 'membre' (pour distinguer de 'admin')
        //    - membre_id = clé étrangère vers la table "membres"
        User::create([
            'name'      => $membre->nom . ' ' . $membre->prenom,
            'email'     => $membre->email,
            'password'  => Hash::make($validated['password']),
            'role'      => 'membre',
            'membre_id' => $membre->id,
        ]);

        // 5. Redirection vers la liste des membres
        return redirect()
            ->route('membres.index')
            ->with('success', 'Membre et compte créé avec succès.');
    }

    /**
     * Afficher le détail d'un membre.
     *
     * Resource method : show()
     *
     * On utilise le "route model binding" de Laravel :
     * - L'ID dans l'URL est automatiquement converti en instance Membre.
     * On charge aussi les relations utiles pour l'affichage :
     * - la tontine du membre
     * - les cotisations du membre + la tontine et le tour de chaque cotisation.
     */
    public function show(Membre $membre)
    {
        // Charger les relations pour éviter des requêtes supplémentaires dans la vue
        $membre->load(
            'tontine',               // Tontine du membre
            'cotisations.tontine',   // Tontine liée à chaque cotisation
            'cotisations.tour',      // Tour lié à chaque cotisation
        );

        return view('membres.show', compact('membre'));
    }

    /**
     * Afficher le formulaire d'édition d'un membre.
     *
     * Resource method : edit()
     * - On charge le membre à modifier et la liste des tontines pour un <select>.
     */
    public function edit(Membre $membre)
    {
        $tontines = Tontine::orderBy('nom')->get();

        return view('membres.edit', compact('membre', 'tontines'));
    }

    /**
     * Mettre à jour un membre existant.
     *
     * Resource method : update()
     *
     * Attention aux règles "unique" :
     * - Pour telephone et cni, on doit ignorer l'ID du membre actuel
     *   pour ne pas considérer sa propre valeur comme un doublon. [web:210][web:217]
     */
    public function update(Request $request, Membre $membre)
    {
        // 1. Validation des nouvelles données
        $validated = $request->validate([
            'nom'             => 'required|string|max:255',
            'prenom'          => 'nullable|string|max:255',
            // unique:membres,telephone,<id>
            // -> on autorise le téléphone actuel du membre, mais on empêche qu'il soit déjà pris par un autre.
            'telephone'       => 'required|string|max:20|unique:membres,telephone,' . $membre->id,
            'adresse'         => 'nullable|string|max:255',
            'date_naissance'  => 'nullable|date|before:today',
            // même principe pour le cni : on ignore l'ID du membre courant. [web:212]
            'cni'             => 'required|string|max:50|unique:membres,cni,' . $membre->id,
            'tontine_id'      => 'required|exists:tontines,id',
            // ici tu ne ignores pas l'id du membre pour l'email,
            // ce qui veut dire qu'il ne peut pas reprendre son propre email s'il est inchangé.
            // En pratique, on met souvent:
            // 'unique:membres,email,' . $membre->id
            // pour autoriser l'email actuel. [web:209][web:215]
            'email'           => 'required|email|max:255|unique:membres,email',
        ]);

        // 2. Mise à jour du membre avec les nouvelles valeurs
        $membre->update($validated);

        // 3. Redirection vers la liste avec message de succès
        return redirect()
            ->route('membres.index')
            ->with('success', 'Membre mis à jour avec succès.');
    }

    /**
     * Supprimer un membre.
     *
     * Resource method : destroy()
     * - Supprime l'enregistrement dans la table "membres".
     * - (Optionnel : on pourrait aussi supprimer le User lié, selon la logique métier.)
     */
    public function destroy(Membre $membre)
    {
        // Suppression du membre
        $membre->delete();

        // Redirection vers la liste avec message
        return redirect()
            ->route('membres.index')
            ->with('success', 'Membre supprimé avec succès.');
    }
}