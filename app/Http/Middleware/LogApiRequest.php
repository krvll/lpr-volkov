<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class LogApiRequest
{
    public function handle(Request $request, Closure $next): Response
    {
        $started = microtime(true);

        $response = $next($request);

        DB::table('api_logs')->insert([
            'method'      => $request->method(),
            'path'        => '/' . $request->path(),
            'status'      => $response->getStatusCode(),
            'duration_ms' => (int) round((microtime(true) - $started) * 1000),
            'ip'          => $request->ip(),
            'created_at'  => now(),
        ]);

        $response->headers->set('X-Student', config('lab.slug'));

        return $response;
    }
}
