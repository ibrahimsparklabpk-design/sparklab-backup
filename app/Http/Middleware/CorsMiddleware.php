<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CorsMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Allowed origin (React domain)
        $response->headers->set('Access-Control-Allow-Origin', 'https://sparklabpk.com');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');

        // Preflight request handle
        if ($request->getMethod() === "OPTIONS") {
            $response->setStatusCode(204);
        }

        return $response;
    }
}
