<?php

namespace Modules\Management\Http\Controllers;

use function compact;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;

class ManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $pageTitle = "Management Module";
        return view('management::index',compact(['pageTitle']));
    }
}
