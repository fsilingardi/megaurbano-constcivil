<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckSubscription
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Procura a primeira assinatura ativa ou em trial do usuário
        $subscription = $user->subscriptions()
                              ->whereIn('status', ['active', 'trialing'])
                              ->first();

        // Se não encontrar uma assinatura válida OU se a data de expiração já passou...
        if (!$subscription || $subscription->expires_at->isPast()) {
            
            // Se o usuário já estiver na página de planos, deixa-o ficar.
            // Evita um loop de redirecionamento infinito.
            if ($request->routeIs('plans.index')) {
                return $next($request);
            }

            // Redireciona o usuário para a página de planos com uma mensagem de erro.
            return redirect()->route('plans.index')->with('error', 'Sua assinatura expirou. Por favor, escolha um plano para continuar.');
        }

        // Se a assinatura estiver válida, deixa o usuário prosseguir para a página que ele queria aceder.
        return $next($request);
    }
}
