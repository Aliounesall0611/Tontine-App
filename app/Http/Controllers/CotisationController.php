<?php

namespace App\Http\Controllers;

use App\Models\Cotisation;
use App\Models\Membre;
use App\Models\Tontine;
use App\Models\Tour;
use Illuminate\Http\Request;

class CotisationController extends Controller
{
    /**
     * Afficher la liste de toutes les cotisations.
     *
     * Cette méthode correspond à l'action "index" d'un resource controller.
     * Elle récupère les cotisations en base, avec leurs relations,
     * puis les envoie à la vue d'index. [web:190][web:191]
     */
    public function index()
    {
        // On charge les relations "membre", "tontine" et "tour" pour éviter le N+1
        // et avoir directement toutes les infos dans la vue. [web:185]
        $cotisations = Cotisation::with('membre', 'tontine', 'tour')
                        // Tri par date de paiement décroissante (les plus récentes d'abord)
                        ->orderByDesc('date_paiement')
                        // Pagination : 10 cotisations par page
                        ->paginate(10);

        // On retourne la vue d'index avec la liste paginée
        return view('admin.pages.cotisations.index', compact('cotisations'));
    }

    /**
     * Afficher le formulaire pour créer/enregistrer une nouvelle cotisation.
     *
     * Cette méthode correspond à l'action "create" d'un resource controller.
     * Elle prépare simplement les données nécessaires pour le formulaire :
     * - liste des membres
     * - liste des tontines
     * - liste des tours
     */
    public function create()
    {
        // On récupère tous les membres pour les proposer dans un <select>
        $membres = Membre::orderBy('nom')->get();

        // Idem pour les tontines
        $tontines = Tontine::orderBy('nom')->get();

        // Et pour les tours (numéro de tour)
        $tours = Tour::orderBy('numero_tour')->get();

        // On envoie ces collections à la vue du formulaire
        return view('admin.pages.cotisations.create', compact('membres', 'tontines', 'tours'));
    }

    /**
     * Enregistrer une nouvelle cotisation en base de données.
     *
     * Cette méthode correspond à l'action "store".
     * Étapes :
     * 1. Valider les données du formulaire.
     * 2. Vérifier que le membre appartient bien à la tontine choisie.
     * 3. Créer la cotisation.
     * 4. Rediriger vers la liste avec un message de succès.
     */
    public function store(Request $request)
    {
        // 1. Validation des champs du formulaire
        $validated = $request->validate([
            'membre_id'     => 'required|exists:membres,id',   // doit exister dans la table membres
            'tontine_id'    => 'required|exists:tontines,id',  // doit exister dans la table tontines
            'tour_id'       => 'nullable|exists:tours,id',     // peut être null, sinon doit exister
            'montant'       => 'required|numeric|min:0',
            'date_paiement' => 'required|date',
        ]); // La règle "exists" garantit que la clé étrangère pointe sur une ligne existante. [web:196][web:194]

        // 2. Vérifier que le membre appartient bien à la tontine sélectionnée
        // On charge le membre depuis la base.
        $membre = Membre::findOrFail($validated['membre_id']);

        // Si la tontine du membre n'est pas celle choisie dans le formulaire, on refuse.
        if ($membre->tontine_id != $validated['tontine_id']) {
            return back()
                ->withErrors(['tontine_id' => "Ce membre n'appartient pas à cette tontine."])
                ->withInput(); // on renvoie l'utilisateur au formulaire avec les anciennes valeurs
        }

        // 3. Création de la cotisation avec les données validées
        Cotisation::create($validated);

        // 4. Redirection vers la liste des cotisations avec un message
        return redirect()
            ->route('cotisations.index')
            ->with('success', 'Cotisation enregistrée avec succès.');
    }

    /**
     * Afficher le détail d'une cotisation.
     *
     * Cette méthode correspond à l'action "show".
     * Laravel injecte directement l'instance de Cotisation grâce au
     * type-hint "Cotisation $cotisation" (route model binding).
     */
    public function show(Cotisation $cotisation)
    {
        // On s'assure de charger les relations nécessaires pour l'affichage.
        $cotisation->load('membre', 'tontine', 'tour');

        // On envoie la cotisation à la vue de détail
        return view('admin.pages.cotisations.show', compact('cotisation'));
    }

    /**
     * Afficher le formulaire d'édition d'une cotisation.
     *
     * Cette méthode correspond à l'action "edit".
     * Elle fournit :
     * - la cotisation à modifier
     * - les listes de membres, tontines, tours pour les <select>.
     */
    public function edit(Cotisation $cotisation)
    {
        // Listes pour les menus déroulants
        $membres  = Membre::orderBy('nom')->get();
        $tontines = Tontine::orderBy('nom')->get();
        $tours    = Tour::orderBy('numero_tour')->get();

        return view('admin.pages.cotisations.edit', compact('cotisation', 'membres', 'tontines', 'tours'));
    }

    /**
     * Mettre à jour une cotisation existante.
     *
     * Cette méthode correspond à l'action "update".
     * Étapes :
     * 1. Valider les nouvelles données.
     * 2. Vérifier que le membre appartient à la tontine.
     * 3. Mettre à jour l'enregistrement.
     * 4. Rediriger avec un message de succès.
     */
    public function update(Request $request, Cotisation $cotisation)
    {
        // 1. Validation des données envoyées
        $validated = $request->validate([
            'membre_id'     => 'required|exists:membres,id',
            'tontine_id'    => 'required|exists:tontines,id',
            'tour_id'       => 'nullable|exists:tours,id',
            'montant'       => 'required|numeric|min:0',
            'date_paiement' => 'required|date',
        ]);

        // 2. Vérifier que le membre appartient bien à la tontine
        $membre = Membre::findOrFail($validated['membre_id']);

        if ($membre->tontine_id != $validated['tontine_id']) {
            return back()
                ->withErrors(['tontine_id' => "Ce membre n'appartient pas à cette tontine."])
                ->withInput();
        }

        // 3. Mise à jour de la cotisation avec les nouvelles valeurs
        $cotisation->update($validated);

        // 4. Redirection vers la liste avec un message de confirmation
        return redirect()
            ->route('cotisations.index')
            ->with('success', 'Cotisation mise à jour avec succès.');
    }

    /**
     * Supprimer une cotisation.
     *
     * Cette méthode correspond à l'action "destroy".
     * Elle supprime simplement l'enregistrement et renvoie vers la liste.
     */
    public function destroy(Cotisation $cotisation)
    {
        // Suppression de la cotisation dans la base
        $cotisation->delete();

        // Redirection vers la liste avec message de succès
        return redirect()
            ->route('cotisations.index')
            ->with('success', 'Cotisation supprimée avec succès.');
    }
}