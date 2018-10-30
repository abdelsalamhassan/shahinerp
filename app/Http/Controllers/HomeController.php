<?php

namespace App\Http\Controllers;

use function back;
use function compact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use function redirect;
use function session;
use Modules\Management\Entities;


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
        $modules = Entities\module::all();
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
}
