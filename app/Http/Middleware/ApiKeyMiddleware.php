<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('Authorization');
        if (!$apiKey || $apiKey !== 'Bearer task-manager-key') {
        return response()->json([
            'error' => [
                'code' => 'UNAUTHORIZED',
                'message' => 'Invalid or missing API key',
                'errors' => null,
            ]
        ], 401);
    }
        return $next($request);
    }
}
