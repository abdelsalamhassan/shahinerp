<?php

namespace App\Http\Controllers;

use function back;
use function compact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Response;
use Modules\Management\Entities\Module;
use function redirect;
use function session;
use Modules\Management\Entities;
use Illuminate\Support\Facades\Auth;
use function strtolower;
use Svg\Style;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth')->except('setLocale');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $modules = Module::whereHas('units.pages.sections.groups',function($query){
            $query->whereIn('group_id',Auth::user()->groupsIds());
        })->with('units.pages')->get();

        if(count($modules) == 1){
            return redirect(strtolower($modules->first()->module_name));
        }
        $pageTitle = "Home Page";
        return view('home',compact(['modules','pageTitle']));
    }

    public function setLocale(){
    	if(session()->has('locale') && session('locale') == 'ar'){
    		session(['locale'=>'en']);
		}else{
			session(['locale'=>'ar']);
		}
		return back();
	}

    public function getStyle(Request $request )
    {
        $minutes = 60;
        $cookie = Cookie::get('style');
        if ( $cookie == "6")
        {
            Cookie::queue(Cookie::make('style', '5', $minutes));
        }
        else
        {
            Cookie::queue(Cookie::make('style', '6', $minutes));
        }

        return back();
    }

//    public function getStyle2(Request $request )
//    {
//        $minutes = 60;
//        $cookie = Cookie::get('style');
//        if ( $cookie == "6" || $cookie == "5")
//        {
//            Cookie::queue(Cookie::make('style', '1', $minutes));
//        }
//        else
//        {
//            Cookie::queue(Cookie::make('style', '6', $minutes));
//        }
//
//        return back();
//    }


	public function setStyle(Request $request)
    {
       $minutes = 120;
       $cookie =   Cookie::queue(Cookie::make('style', '6', $minutes));

        return redirect('/getStyle');
    }
}
