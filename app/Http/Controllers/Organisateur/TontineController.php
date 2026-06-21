<?php
// app/Http/Controllers/Organisateur/TontineController.php

namespace App\Http\Controllers\Organisateur;

use App\Http\Controllers\Controller;
use App\Models\Tontine;
use App\Models\Membre;
use App\Models\Organisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TontineController extends Controller
{
    public function index()
    {
        $organisateur = Auth::user()->organisateur;
        $tontines = $organisateur->tontines()->withCount('membres')->latest()->paginate(10);
        return view('organisateur.tontines.index', compact('tontines'));
    }

    public function create()
    {
        $organisateur = Auth::user()->organisateur;
        $membres = $organisateur->membres;
        return view('organisateur.tontines.create', compact('membres'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'montant_base' => 'required|numeric|min:0',
            'nbre_personne' => 'required|integer|min:2',
            'montant_total' => 'required|numeric|min:0',
            'taux' => 'required|numeric|min:0',
            'montant_taux' => 'required|numeric|min:0',
            'membres' => 'required|array|min:1',
            'membres.*' => 'exists:membres,id',
        ]);

        $organisateur = Auth::user()->organisateur;

        if (!$organisateur) {
            return redirect()->back()
                ->with('error', 'Vous n\'avez pas de profil organisateur.')
                ->withInput();
        }

        // Désactiver les clés étrangères pour SQLite
        \DB::statement('PRAGMA foreign_keys = OFF');

        try {
            $tontine = Tontine::create([
                'nom' => $validated['nom'],
                'date_debut' => $validated['date_debut'],
                'montant_base' => $validated['montant_base'],
                'nbre_personne' => $validated['nbre_personne'],
                'montant_total' => $validated['montant_total'],
                'taux' => $validated['taux'],
                'montant_taux' => $validated['montant_taux'],
                'organisateur_id' => $organisateur->id,
            ]);

           // Associer les membres à la tontine (relation many-to-many)
        if (isset($validated['membres']) && count($validated['membres']) > 0) {
            // Vérifier que la relation existe
            if (method_exists($tontine, 'membres')) {
                $tontine->membres()->attach($validated['membres']);
            } else {
                // Si la relation n'existe pas, utiliser DB direct
                foreach ($validated['membres'] as $membreId) {
                    \DB::table('membre_tontine')->insert([
                        'membre_id' => $membreId,
                        'tontine_id' => $tontine->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

            // Réactiver les clés étrangères
            \DB::statement('PRAGMA foreign_keys = ON');

            return redirect()->route('organisateur.tontines.index')
                ->with('success', 'Tontine créée avec succès !');

        } catch (\Exception $e) {
            // Réactiver les clés étrangères en cas d'erreur
            \DB::statement('PRAGMA foreign_keys = ON');

            return redirect()->back()
                ->with('error', 'Erreur lors de la création: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(Tontine $tontine)
    {
        $this->authorizeTontine($tontine);
        $tontine->load(['membres', 'tours.cotisations']);
        return view('organisateur.tontines.show', compact('tontine'));
    }

    public function edit(Tontine $tontine)
    {
        $this->authorizeTontine($tontine);
        $organisateur = Auth::user()->organisateur;
        $membres = $organisateur->membres;
        return view('organisateur.tontines.edit', compact('tontine', 'membres'));
    }

    public function update(Request $request, Tontine $tontine)
    {
        $this->authorizeTontine($tontine);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'montant_base' => 'required|numeric|min:0',
            'nbre_personne' => 'required|integer|min:2',
            'montant_total' => 'required|numeric|min:0',
            'taux' => 'required|numeric|min:0',
            'montant_taux' => 'required|numeric|min:0',
            'membres' => 'required|array|min:1',
            'membres.*' => 'exists:membres,id',
        ]);

        // Désactiver les clés étrangères pour SQLite
        \DB::statement('PRAGMA foreign_keys = OFF');

        try {
            $tontine->update($validated);
            $tontine->membres()->sync($validated['membres']);

            // Réactiver les clés étrangères
            \DB::statement('PRAGMA foreign_keys = ON');

            return redirect()->route('organisateur.tontines.index')
                ->with('success', 'Tontine mise à jour avec succès !');

        } catch (\Exception $e) {
            \DB::statement('PRAGMA foreign_keys = ON');

            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(Tontine $tontine)
    {
        $this->authorizeTontine($tontine);

        // Désactiver les clés étrangères pour SQLite
        \DB::statement('PRAGMA foreign_keys = OFF');

        try {
            $tontine->delete();
            \DB::statement('PRAGMA foreign_keys = ON');

            return redirect()->route('organisateur.tontines.index')
                ->with('success', 'Tontine supprimée avec succès !');

        } catch (\Exception $e) {
            \DB::statement('PRAGMA foreign_keys = ON');

            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    private function authorizeTontine(Tontine $tontine)
    {
        if ($tontine->organisateur_id !== Auth::user()->organisateur->id) {
            abort(403, 'Vous n\'êtes pas autorisé à gérer cette tontine.');
        }
    }
}
