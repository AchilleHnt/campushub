<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMinimumAge
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $minimumAge): Response
    {
        $age = (int) $request->query('age');

        if($age < (int) $minimumAge) {
            return response()->json([
                'message' => "Vous n'avez pas l'age"
            ], 403);
        }

        return $next($request);
    }
}
