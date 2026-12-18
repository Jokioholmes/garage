<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BasicGarageAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! app()->environment('production')) {
            return $next($request);
        }

        $username = (string) config('access.username');
        $password = (string) config('access.password');

        if ($username === '' || $password === '') {
            return response('Garage access is not configured.', 503)
                ->header('Cache-Control', 'no-store');
        }

        $providedUsername = (string) $request->getUser();
        $providedPassword = (string) $request->getPassword();

        if (! hash_equals($username, $providedUsername) || ! hash_equals($password, $providedPassword)) {
            return response('Authentication required.', 401, [
                'WWW-Authenticate' => 'Basic realm="Garage Expert", charset="UTF-8"',
                'Cache-Control' => 'no-store',
            ]);
        }

        return $next($request);
    }
}
