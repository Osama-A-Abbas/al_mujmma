<?php

namespace App\Http\Middleware\Market;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MarketOnly
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user=$request->User(); // get the user from this request
        if($user->user_type_id == 3 && $user->status_id == 1){ // check if user is admin and has active account
            return $next($request); //Allow if use is admin and active
        }

        return response()->json([ // if not return error message
            'ERROR'=>'Unauthorized!! or Not an Active Market Account'
        ],403);    }
}
