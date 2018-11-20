<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckIfUserActive
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if(!$request->user()->is_active){
            Auth::logout();
            return redirect('/login')->withErrors(['error_msg'=>'Your User Account Has Been Deactivated']);
        }
        return $next($request);
    }
}
