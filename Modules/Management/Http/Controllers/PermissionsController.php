<?php

namespace Modules\Management\Http\Controllers;

use function compact;
use function dd;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Management\Entities\Module;
use Modules\Management\Entities\Group;
use Modules\Management\Entities\Action;

class PermissionsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $groups             = Group::all();
        $actions            = Action::all();
        $pageTitle          = "Permissions";
        $permissionsModules = Module::with('units.pages.sections')->get();
//        $firstGroupActions = $groups->first()->load('sections.actions');
        $createAction   = Action::all()->where('action_name','=','Create')->first();
        $readAction     = Action::all()->where('action_name','=','Read')->first();
        $updateAction   = Action::all()->where('action_name','=','Update')->first();
        $deleteAction   = Action::all()->where('action_name','=','Delete')->first();

//        dd([$createAction,$readAction,$updateAction,$deleteAction]);
//        echo $createAction->action_name;
//        die('ss');
        return view('management::permissions.index',compact(['pageTitle','permissionsModules','groups','actions']));
    }
}
