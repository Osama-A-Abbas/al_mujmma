<?php
// App\Http\Middleware\Admin\AdminOnly;

namespace App\Http\Middleware\Admin;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

//////////////////////////////////////////////////////////////////////////////////////////////////////
//          Middlewares are the first layer of validation,
//          they are often used to handle role/status...etc validation before the
//          request is sent to the controller and even before the data validation
//          this happens in the request class
//////////////////////////////////////////////////////////////////////////////////////////////////////
class AdminOnly // insures only active admins can access this route
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user=$request->User(); // get the user from this request
        if($user->user_type_id == 4 && $user->status_id == 1){ // check if user is admin and has active account
            return $next($request); //Allow if use is admin and active
        }

        return response()->json([ // if not return error message
            'ERROR'=>'Unauthorized!! or Not an Active Admin Account'
        ],403);
    }
}
