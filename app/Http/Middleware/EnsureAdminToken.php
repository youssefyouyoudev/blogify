<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = config('app.admin_token');
        $provided = $request->header('X-Admin-Token') ?? $request->query('token');

        if ($request->session()->get('admin_token_valid')) {
            return $next($request);
        }

        if ($token && hash_equals($token, (string) $provided)) {
            $request->session()->put('admin_token_valid', true);
            return $next($request);
        }

        abort(Response::HTTP_FORBIDDEN, 'Admin token missing or invalid.');
    }
}
