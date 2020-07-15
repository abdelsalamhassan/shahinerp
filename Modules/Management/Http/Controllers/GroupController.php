<?php

namespace Modules\Management\Http\Controllers;

use function back;
use function compact;
use function count;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Modules\Management\Entities\Group;
use function redirect;
use function view;

class GroupController extends Controller
{
    /**
     * GroupController constructor.
     */
    public function __construct()
    {
//        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Groups','Read') && !Auth::user()->hasPermission('Groups','Create')){
            abort(403);
        }
        $groups = Group::all();
        $pageTitle = "User Groups";
        return view('management::groups.index',compact(['groups','pageTitle']));
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Groups','Create')){
            abort(403);
        }
        //
        $request->validate([
            'group_name' => 'required|unique:groups|max:190',
            'group_desc' => 'required|max:190'
        ]);

        $group = new Group;
        $group->group_name  = $request->group_name;
        $group->group_desc  = $request->group_desc;
        $group->added_by    = Auth::user()->id;

        if($group->save()){
            return redirect(config('app.url').'/management/groups')->with('success_msg','Data has been saved successfully');
        }else{
            return redirect(config('app.url').'/management/groups')->withErrors(['error_msg'=>'Failed to save data'])->withInput($request->input());
        }
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Group $group)
    {
        if(!Auth::user()->hasPermission('Groups','Update')){
            abort(403);
        }
//        $group = Group::findOrFail($group);
        $pageTitle = "User Groups";
        return view('management::groups.edit',compact(['group','pageTitle']));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Group $group)
    {
        if(!Auth::user()->hasPermission('Groups','Update')){
            abort(403);
        }
        //
        $request->validate([
            'group_name' => [
                'required',
                'max:190',
                Rule::unique('groups')->ignore($group->id),
            ],
            'group_desc' => 'required|max:190'
        ]);
        $group->group_name = $request->group_name;
        $group->group_desc = $request->group_desc;
        $group->updated_by    = Auth::user()->id;

        if($group->save()){
            return redirect(config('app.url').'/management/groups')->with('success_msg','Data has updated successfully');
        }else{
            return back()->withErrors(['error_msg'=>'Failed to update data'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Group $group)
    {
        if(!Auth::user()->hasPermission('Groups','Delete')){
            abort(403);
        }
        //
        $users = $group->users;

//        dd($users);
        if(count($users)){
            return back()->withErrors(['error_msg'=>'Cannot Delete Group With Attached Users']);
        }
        try{
            DB::beginTransaction();

            $group->deleted_by = Auth::user()->id;
            $group->save();
            $group->delete();

            DB::commit();

            return back()->with('success_msg','User Group Has Been Deleted Successfully');
        }catch (Exception $e){
            DB::rollBack();
            return back()->withErrors(['error_msg'=>'Failed To Delete User Group']);
        }
    }
}
