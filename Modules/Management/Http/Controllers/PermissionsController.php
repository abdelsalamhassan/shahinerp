<?php

namespace Modules\Management\Http\Controllers;

use function compact;
use function dd;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Management\Entities\Module;
use Modules\Management\Entities\Group;

class PermissionsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $pageTitle = "Permissions";
        $permissionsModules = Module::with('units.pages.sections')->get();
        $groups = Group::all();
        dd($permissionsModules);
        return view('management::permissions.index',compact(['pageTitle','permissionsModules','groups']));
    }
}
