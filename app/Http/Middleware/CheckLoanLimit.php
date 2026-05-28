<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckLoanLimit
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $limit = 3; // On définit la limite ici

        // On vérifie le nombre d'emprunts avec le statut 'en_cours'
        // Note: j'utilise la relation qu'on a vue précédemment
        if ($user && $user->activeLoans()->count() >= $limit) {
            return redirect()
                ->route('loans.index')
                ->with('error', "Tu as atteint la limite de {$limit} livres. Rends-en un pour en prendre un nouveau ! 📚");
        }

        return $next($request);
    }
}
