<?php

namespace App\Http\Middleware;

use function app;
use Closure;
use Illuminate\Support\Facades\Cookie;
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
        if(session('locale')){
            Cookie::queue(Cookie::forever('locale', session('locale')));
            $request->session()->forget('locale');
        }
        $locale = Cookie::get('locale');
        $theme  = Cookie::get('style');
        if(!$theme){
            Cookie::queue(Cookie::forever('style', '5'));
        }
		if ($locale) {
			app()->setLocale($locale);
		}else{
            Cookie::queue(Cookie::forever('locale', app()->getLocale()));
		}
        return $next($request);
    }
}
