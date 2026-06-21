<?php

namespace App\Http\Controllers\Membre;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MembreTontineController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $membre = $user->membre;

        if (!$membre) {
            return redirect()->route('membre.dashboard')
                ->with('error', 'Aucun profil membre trouvé.');
        }

        $tontines = $membre->tontines()->with(['tours.cotisations' => function($query) use ($membre) {
            $query->where('membre_id', $membre->id);
        }])->get();

        return view('membre.tontine.show', compact('tontines', 'membre'));
    }
}