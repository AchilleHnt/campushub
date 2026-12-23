<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckStudentLevel
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $minimunLevel): Response
    {
        $level = (int) $request->query('level',0);

        if($level < (int) $minimunLevel) {
            return response()->json([
                'message' => "Vous n'avez pas le niveau requis"
            ], 403);
        }
        return $next($request);
    }
}
