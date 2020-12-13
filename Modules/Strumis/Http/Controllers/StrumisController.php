<?php

namespace Modules\Strumis\Http\Controllers;

use function abort;
use function compact;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use function base64_decode;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Modules\Strumis\Entities\SystemObject;
use Modules\Strumis\Entities\SystemObjectAttachment;
use Illuminate\Support\Facades\File;

class StrumisController extends Controller
{

    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $pageTitle = "Industrial Sales";
        return view('strumis::index',compact(['pageTitle']));
    }

    /**
     * Display a listing of the resource.
     * @return Response
     */
    /*public function wizard()
    {
        // for Test Propose Only
        $pageTitle = "Wizard Page";
        return view('strumis::wizard',compact(['pageTitle']));
    }*/
}
