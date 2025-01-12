<?php

namespace App\Http\Middleware\Access;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOrCollectorOrMarketMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->User(); // get the user from this request
        if ($user->user_type_id == 2 && $user->status_id == 1 || $user->user_type_id == 4 && $user->status_id == 1 || $user->user_type_id == 3 && $user->status_id == 1) { // check if user is admin and has active account
            return $next($request); //Allow if use is admin or market and active
        }

        return response()->json([ // if not return error message
            'ERROR' => 'Unauthorized!! or Not an Active Market/Admin Account'
        ], 403);
    }
}
