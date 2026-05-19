<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use App\Models\Tontine;
use App\Models\Membre;
use Illuminate\Http\Request;

class TourController extends Controller
{
    /**
     * Afficher la liste des tours.
     *
     * Resource method : index()
     *
     * On affiche les tours avec :
     * - la tontine associée
     * - le bénéficiaire (membre) associé
     * - un tri par tontine, puis par numéro de tour
     * - une pagination.
     */
    public function index()
    {
        // with('tontine', 'beneficiaire') charge les relations pour ne pas faire
        // de requêtes supplémentaires dans la vue (eager loading). [web:280]
        $tours = Tour::with('tontine', 'beneficiaire')
            ->orderBy('tontine_id')
            ->orderBy('numero_tour')
            ->paginate(15);

        return view('admin.pages.tours.index', compact('tours'));
    }

    /**
     * Afficher le formulaire de création d'un tour.
     *
     * Resource method : create()
     *
     * On récupère :
     * - toutes les tontines
     * - tous les membres
     * pour les proposer dans des <select>.
     */
    public function create()
    {
        $tontines = Tontine::orderBy('nom')->get();
        $membres  = Membre::orderBy('nom')->get();

        return view('admin.pages.tours.create', compact('tontines', 'membres'));
    }

    /**
     * Enregistrer un nouveau tour.
     *
     * Resource method : store()
     *
     * Étapes :
     * 1. Valider les données.
     * 2. (Optionnel) Vérifier que le bénéficiaire choisi appartient bien à la tontine.
     * 3. Créer le tour.
     */
    public function store(Request $request)
    {
        // 1. Validation des données provenant du formulaire
        $validated = $request->validate([
            'tontine_id'      => 'required|exists:tontines,id', // doit pointer sur une tontine existante [web:196][web:194]
            'numero_tour'     => 'required|integer|min:1',
            'date_tour'       => 'nullable|date',
            'beneficiaire_id' => 'nullable|exists:membres,id', // si rempli, doit exister dans membres
        ]);

        // 2. Vérifier que le bénéficiaire appartient bien à la tontine choisie
        //    (logique métier pour éviter les incohérences)
        if (! empty($validated['beneficiaire_id'])) {
            // On récupère la tontine choisie
            $tontine = Tontine::findOrFail($validated['tontine_id']);

            // On teste si ce membre fait bien partie des membres de cette tontine
            $isMemberOfTontine = $tontine->membres()
                ->where('membres.id', $validated['beneficiaire_id'])
                ->exists(); // renvoie true si la relation existe [web:280][web:282]

            if (! $isMemberOfTontine) {
                // Si le membre ne fait pas partie de la tontine, on renvoie une erreur
                return back()
                    ->withErrors(['beneficiaire_id' => "Ce membre n'appartient pas à cette tontine."])
                    ->withInput();
            }
        }

        // 3. Création du tour en base de données
        Tour::create($validated);

        return redirect()
            ->route('tours.index')
            ->with('success', 'Tour créé avec succès.');
    }

    /**
     * Afficher le détail d'un tour.
     *
     * Resource method : show()
     *
     * On affiche un tour avec :
     * - sa tontine
     * - son bénéficiaire (si défini).
     */
    public function show(Tour $tour)
    {
        // Charger les relations nécessaires pour l'affichage
        $tour->load('tontine', 'beneficiaire');

        return view('admin.pages.tours.show', compact('tour'));
    }

    /**
     * Afficher le formulaire d'édition d'un tour.
     *
     * Resource method : edit()
     *
     * On fournit :
     * - le tour à modifier
     * - la liste des tontines
     * - la liste des membres.
     */
    public function edit(Tour $tour)
    {
        $tontines = Tontine::orderBy('nom')->get();
        $membres  = Membre::orderBy('nom')->get();

        return view('admin.pages.tours.edit', compact('tour', 'tontines', 'membres'));
    }

    /**
     * Mettre à jour un tour existant.
     *
     * Resource method : update()
     *
     * On reprend la même logique que dans store() :
     * 1. Validation.
     * 2. Vérification que le bénéficiaire appartient à la tontine.
     * 3. Mise à jour de l'enregistrement.
     */
    public function update(Request $request, Tour $tour)
    {
        // 1. Validation des nouvelles valeurs
        $validated = $request->validate([
            'tontine_id'      => 'required|exists:tontines,id',
            'numero_tour'     => 'required|integer|min:1',
            'date_tour'       => 'nullable|date',
            'beneficiaire_id' => 'nullable|exists:membres,id',
        ]);

        // 2. Vérification optionnelle de cohérence (bénéficiaire ∈ tontine)
        if (! empty($validated['beneficiaire_id'])) {
            $tontine = Tontine::findOrFail($validated['tontine_id']);

            $isMemberOfTontine = $tontine->membres()
                ->where('membres.id', $validated['beneficiaire_id'])
                ->exists();

            if (! $isMemberOfTontine) {
                return back()
                    ->withErrors(['beneficiaire_id' => "Ce membre n'appartient pas à cette tontine."])
                    ->withInput();
            }
        }

        // 3. Mise à jour du tour
        $tour->update($validated);

        return redirect()
            ->route('tours.index')
            ->with('success', 'Tour mis à jour avec succès.');
    }

    /**
     * Supprimer un tour.
     *
     * Resource method : destroy()
     *
     * Supprime l'enregistrement de la table "tours".
     * (Tu peux éventuellement vérifier s'il est utilisé dans des calculs
     * avant de le supprimer, selon la logique métier.)
     */
    public function destroy(Tour $tour)
    {
        $tour->delete();

        return redirect()
            ->route('tours.index')
            ->with('success', 'Tour supprimé avec succès.');
    }
}
