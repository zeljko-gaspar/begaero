<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsApproved
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && method_exists($user, 'isApproved') && !$user->isApproved()) {
            auth()->logout();

            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Vaš nalog još uvek nije odobren od strane administratora.'
                ]);
        }

        if ($request->user()->isRejected()) {
            auth()->logout();

            return redirect()->route('login')->withErrors([
                'email' => 'Vaš nalog je odbijen od strane administratora.'
            ]);
        }

        return $next($request);
    }
}
