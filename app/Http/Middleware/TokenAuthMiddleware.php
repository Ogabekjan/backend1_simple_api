<?php

namespace App\Http\Middleware;

use Closure;

class TokenAuthMiddleware
{
    public function handle($request, Closure $next)
    {
        $token = $request->header('Authorization');

        if ($token !== 'Bearer my-secret-token') {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return $next($request);
    }
}
