<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyApiKey
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $expectedKey = env('NMS_API_KEY');

        // Allow authentication via custom header X-Api-Key or standard Authorization Bearer Token
        $apiKey = $request->header('X-Api-Key') ?? $request->bearerToken();

        if (empty($expectedKey) || $apiKey !== $expectedKey) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: Invalid or missing API Key.'
            ], Response::HTTP_UNAUTHORIZED);
        }

        return $next($request);
    }
}
