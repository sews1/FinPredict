<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NoCacheForAuthPages
{
    /**
     * Prevent browsers from caching auth pages (login, register, password reset).
     * Without this, mobile browsers may serve a cached page with a stale CSRF token,
     * causing 419 Page Expired errors on form submission.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->routeIs('login', 'register', 'password.*', 'verification.*')) {
            $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, private');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', '0');
        }

        return $response;
    }
}
