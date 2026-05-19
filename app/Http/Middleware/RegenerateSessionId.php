<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class RegenerateSessionId
{
    public function handle(Request $request, Closure $next): Response
    {
        // Regenerate session ID after login to prevent session fixation
        if (Session::has('user_id') && !$request->session()->has('regenerated')) {
            $request->session()->regenerate();
            $request->session()->put('regenerated', true);
        }
        
        return $next($request);
    }
}