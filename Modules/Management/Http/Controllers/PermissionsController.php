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
use Illuminate\Support\Facades\Validator;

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

        $firstGroupActions = $groups->first()->load('sections.actions');

//        $firstGroup = $groups->first();//->load('sections.actions');
//        dd($firstGroup->sections->first()->pivot->action_id);
        $createAction   = Action::all()->where('action_name','=','Create')->first();
        $readAction     = Action::all()->where('action_name','=','Read')->first();
        $updateAction   = Action::all()->where('action_name','=','Update')->first();
        $deleteAction   = Action::all()->where('action_name','=','Delete')->first();

//        dd([$createAction,$readAction,$updateAction,$deleteAction]);
//        dd($firstGroupActions->sections);
//        echo $createAction->action_name;
//        die('ss');
        return view('management::permissions.index',compact(['pageTitle','permissionsModules','groups','actions','firstGroupActions']));
    }

    public function getGroupPermissions(Request $request){
        if($request->ajax()){
            $status     = 0;
            $message    = '';

            $validator = Validator::make($request->all(), [
                'group_id' => 'required|integer|exists:groups,id'
            ]);
            if($validator->fails()){
                $message    = 'Invalid Input Data';
                $errors     = $validator->errors();
                return response()->json(compact(['status','message','errors']));
            }

            $group      = Group::findOrFail($request->group_id);
            $priviliges = $group->load('sections');
            if($priviliges){
                $status  = 1;
                $message = 'Data has been retrieved successfully';
            }else{
                $message = 'Data has not been found';
            }
            return response()->json(compact(['status','message','priviliges']));
        }else{
            abort(404);
        }
    }
}
