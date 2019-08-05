<?php

namespace Modules\Management\Http\Controllers;

use function abort;
use function compact;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Management\Entities\Module;
use Modules\Management\Entities\Group;
use Modules\Management\Entities\Action;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Management\Entities\User;

class PermissionsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Permissions','Read') && !Auth::user()->hasPermission('Permissions','Create')){
            abort(403);
        }
        $groups             = Group::all();
        $actions            = Action::all();
        $pageTitle          = "Permissions";
        $permissionsModules = Module::with('units.pages.sections')->get();
        $firstGroupActions = $groups->first()->load('sections.actions');
        return view('management::permissions.index',compact(['pageTitle','permissionsModules','groups','actions','firstGroupActions']));
    }

    public function getGroupPermissions(Request $request){
        if(!Auth::user()->hasPermission('Permissions','Read')){
            abort(403);
        }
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

    public function store (Request $request){
        if(!Auth::user()->hasPermission('Permissions','Create') && !Auth::user()->hasPermission('Permissions','Update') && !Auth::user()->hasPermission('Permissions','Delete')){
            abort(403);
        }
        if($request->ajax()){
            $status     = 0;
            $message    = '';
            $validator = Validator::make($request->all(), [
                'group_id'                          => 'required|integer|exists:groups,id',
                'permissions.*.section_id'          => 'required|integer|exists:sections,id',
                'permissions.*.actions.*.action_id' => 'required|integer|exists:actions,id'
            ]);
            if($validator->fails()){
                $message    = 'Invalid Input Data';
                $errors     = $validator->errors();
                return response()->json(compact(['status','message','errors']));
            }

            $group      = Group::findOrFail($request->group_id);

            try{
                DB::beginTransaction();
                $group->sections()->detach();
                foreach($request->permissions as $permission){
                    foreach ($permission['actions'] as $action){
                        $group->sections()->attach([$permission['section_id'] => $action]);
                    }
                }

                DB::commit();

                $status  = 1;
                $message = 'Permissions have been saved successfully';
            }catch (Exception $e){
                DB::rollBack();
                $message = 'Failed to Save Permissions';
            }
            return response()->json(compact(['status','message']));
        }else{
            abort(404);
        }
    }
}
