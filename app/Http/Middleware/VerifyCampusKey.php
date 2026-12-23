<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyCampusKey
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $receivedKey = $request->header('X-CAMPUS-KEY');

        $key = config('services.campushub.key');

        if(
            empty($receivedKey) ||
            empty($key) ||
            ! hash_equals($key,$receivedKey)
        ) {
            return response()->json([
                'message' => 'Accès refusé ! Clé invalide'
            ],403);
        }

        
        return $next($request);
    }
}
