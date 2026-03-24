<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPaymentStatus
{
    /**
     * Redirige les élèves dont le paiement n'est pas encore validé.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->isStudent() && ! $user->isPaymentValidated()) {
            return redirect()->route('payment.confirmation')
                ->with('warning', 'Votre inscription est en attente de validation du paiement.');
        }

        return $next($request);
    }
}
