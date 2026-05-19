<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventBackHistory
{
    /**
     * Handle an incoming request.
     *
     * Ce middleware est appliqué aux routes protégées (derrière auth).
     * Son objectif est d'empêcher le navigateur de mettre ces pages en cache,
     * afin que, après déconnexion, un clic sur le bouton "Retour" du navigateur
     * ne réaffiche pas les anciennes pages protégées.
     *
     * Concrètement :
     * - on laisse la requête continuer ( $next($request) )
     * - puis on ajoute des en-têtes HTTP qui désactivent le cache. [web:284][web:285][web:287]
     */
    public function handle(Request $request, Closure $next): Response
    {
        // On laisse la requête passer au middleware suivant / au contrôleur,
        // et on récupère la réponse générée par Laravel.
        $response = $next($request);

        // On ajoute des en-têtes HTTP à la réponse pour indiquer au navigateur
        // qu'il ne doit pas conserver cette page en cache. [web:289][web:291]
        return $response->header('Cache-Control', 'no-cache, no-store, must-revalidate')
                        // "Pragma: no-cache" est là pour compatibilité avec certains vieux navigateurs.
                        ->header('Pragma', 'no-cache')
                        // "Expires: 0" indique que la ressource est déjà expirée.
                        ->header('Expires', '0');
    }
}