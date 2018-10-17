<?php

namespace App\Http\Middleware;

use function app;
use Closure;
use function session;

class Locale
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
		if (session()->has('locale')) {
			app()->setLocale(session('locale'));
		}else{
			session(['locale'=>app()->getLocale()]);
		}
        return $next($request);
    }
}
