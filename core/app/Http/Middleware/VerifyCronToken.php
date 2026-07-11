<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyCronToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $secret = env('CRON_SECRET_TOKEN');

        if (!$secret || $request->query('token') !== $secret) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
