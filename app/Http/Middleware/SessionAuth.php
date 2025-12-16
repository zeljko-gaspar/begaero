<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SessionAuth
{
    public function handle(Request $request, Closure $next)
    {
        // dozvoli login rutu i assets
        $path = $request->path();
        if ($path === 'login' || $path === 'logout' || $path === 'api/*' || $request->is('assets/*')) {
            return $next($request);
        }

        if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
            return redirect('/login');
        }

        return $next($request);
    }
}
