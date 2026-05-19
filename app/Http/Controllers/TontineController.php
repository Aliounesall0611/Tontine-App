<?php

namespace App\Http\Controllers;

use App\Models\Organisateur;
use App\Models\Tontine;
use Illuminate\Http\Request;

class TontineController extends Controller
{
    /**
     * Afficher la liste des tontines.
     *
     * Resource method : index()
     *
     * On affiche toutes les tontines avec :
     * - l'organisateur associé (eager loading)
     * - un tri par date_debut décroissante
     * - une pagination.
     */
    public function index()
    {
        // with('organisateur') permet de charger l'organisateur de chaque tontine
        // en une seule requête, pour éviter le problème N+1. [web:185][web:272]
        $tontines = Tontine::with('organisateur')
            ->orderBy('date_debut', 'desc')
            ->paginate(10);

        return view('admin.pages.Tontine.index', compact('tontines'));
    }

    /**
     * Afficher le formulaire de création d'une tontine.
     *
     * Resource method : create()
     *
     * On charge la liste des organisateurs pour un <select> dans le formulaire.
     */
    public function create()
    {
        // Tous les organisateurs triés par nom
        $organisateurs = Organisateur::orderBy('nom')->get();

        return view('admin.pages.Tontine.create', compact('organisateurs'));
    }

    /**
     * Enregistrer une nouvelle tontine.
     *
     * Resource method : store()
     *
     * Étapes :
     * 1. Valider les données du formulaire.
     * 2. Calculer les montants dérivés (montant_total, montant_taux).
     * 3. Créer la tontine.
     */
    public function store(Request $request)
    {
        // 1. Validation des données
        $validated = $request->validate([
            'nom'              => 'required|string|max:255',
            'organisateur_id'  => 'required|exists:organisateurs,id',
            'date_debut'       => 'required|date',
            // date_fin optionnelle, mais si renseignée doit être >= date_debut. [web:271][web:274]
            'date_fin'         => 'nullable|date|after_or_equal:date_debut',
            'montant_base'     => 'required|numeric|min:0',
            'nbre_personne'    => 'required|integer|min:1',
            'taux'             => 'required|numeric|min:0',
            'frequence'        => 'nullable|string|max:50',
            'description'      => 'nullable|string',
        ]);

        // 2. Calcul des montants dérivés :
        // montant_total = montant_base * nombre de personnes
        $validated['montant_total'] = $validated['montant_base'] * $validated['nbre_personne'];

        // montant_taux = montant_total * (taux / 100)
        $validated['montant_taux']  = $validated['montant_total'] * ($validated['taux'] / 100);

        // 3. Création de la tontine avec toutes les données validées + calculées
        Tontine::create($validated);

        return redirect()
            ->route('tontines.index')
            ->with('success', 'Tontine créée avec succès.');
    }

    /**
     * Afficher le détail d'une tontine.
     *
     * Resource method : show()
     *
     * On affiche :
     * - l'organisateur
     * - les membres
     * - les tours (avec leur bénéficiaire)
     * - les cotisations (avec le membre qui paie)
     * + on calcule le prochain bénéficiaire.
     */
    public function show(Tontine $tontine)
    {
        // 1. Charger toutes les relations utiles pour un affichage complet.
        $tontine->load([
            'organisateur',
            'membres',
            'tours.beneficiaire',
            'cotisations.membre',
        ]);

        // 2. Tous les membres de la tontine
        $membres = $tontine->membres;

        // 3. IDs des membres qui ont déjà été bénéficiaires d'au moins un tour
        $beneficiaireIds = $tontine->tours
            ->whereNotNull('beneficiaire_id')
            ->pluck('beneficiaire_id')
            ->unique(); // on supprime les doublons pour ne garder chaque bénéficiaire qu'une fois. [web:269][web:270]

        // 4. Premier membre qui n'est pas dans la liste des bénéficiaires
        $prochainBeneficiaire = $membres
            ->whereNotIn('id', $beneficiaireIds)
            ->first(); // renvoie null si tout le monde est déjà bénéficiaire. [web:268][web:266]

        // 5. Si tout le monde a déjà été bénéficiaire, on peut boucler :
        //    on revient au premier membre de la collection.
        if (! $prochainBeneficiaire && $membres->isNotEmpty()) {
            $prochainBeneficiaire = $membres->first();
        }

        return view('admin.pages.Tontine.show', [
            'tontine'              => $tontine,
            'prochainBeneficiaire' => $prochainBeneficiaire,
        ]);
    }

    /**
     * Afficher le formulaire d'édition d'une tontine.
     *
     * Resource method : edit()
     *
     * On charge la tontine à modifier + les organisateurs pour le <select>.
     */
    public function edit(Tontine $tontine)
    {
        $organisateurs = Organisateur::orderBy('nom')->get();

        return view('admin.pages.Tontine.edit', compact('tontine', 'organisateurs'));
    }

    /**
     * Mettre à jour une tontine existante.
     *
     * Resource method : update()
     *
     * On reprend la même logique que dans store() :
     * - validation
     * - calcul des montants dérivés
     * - update du modèle.
     */
    public function update(Request $request, Tontine $tontine)
    {
        // 1. Validation des nouvelles données
        $validated = $request->validate([
            'nom'              => 'required|string|max:255',
            'organisateur_id'  => 'required|exists:organisateurs,id',
            'date_debut'       => 'required|date',
            'date_fin'         => 'nullable|date|after_or_equal:date_debut',
            'montant_base'     => 'required|numeric|min:0',
            'nbre_personne'    => 'required|integer|min:1',
            'taux'             => 'required|numeric|min:0',
            'frequence'        => 'nullable|string|max:50',
            'description'      => 'nullable|string',
        ]);

        // 2. Recalcul des montants dérivés en fonction des nouvelles valeurs
        $validated['montant_total'] = $validated['montant_base'] * $validated['nbre_personne'];
        $validated['montant_taux']  = $validated['montant_total'] * ($validated['taux'] / 100);

        // 3. Mise à jour de la tontine
        $tontine->update($validated);

        return redirect()
            ->route('tontines.index')
            ->with('success', 'Tontine mise à jour avec succès.');
    }

    /**
     * Supprimer une tontine.
     *
     * Resource method : destroy()
     *
     * Supprime la tontine de la base.
     * (Selon ta logique métier, tu peux ajouter des vérifications :
     *  - empêcher la suppression si des membres/tours existent, etc.)
     */
    public function destroy(Tontine $tontine)
    {
        $tontine->delete();

        return redirect()
            ->route('tontines.index')
            ->with('success', 'Tontine supprimée.');
    }
}
