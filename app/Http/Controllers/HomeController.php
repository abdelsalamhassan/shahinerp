<?php

namespace App\Http\Controllers;

use function back;
use Illuminate\Http\Request;
use function redirect;
use function session;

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
        return view('home');
    }

    public function setLocale(){
    	if(session('locale') == 'ar'){
    		session(['locale'=>'en']);
		}else{
			session(['locale'=>'ar']);
		}
		return back();
	}
}
