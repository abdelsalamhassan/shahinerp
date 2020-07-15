<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Maintenance\Entities\MaintenanceMachine;
use Modules\Maintenance\Entities\MaintenanceUserMachine;
use Modules\Management\Entities\User;

class UserMachineController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index(Request $request)
    {

        if(!Auth::user()->hasPermission('Maintenance Machine users','Read') && !Auth::user()->hasPermission('Maintenance Machine users','Create')){
            abort(403);
        }
        $pageTitle = 'user have access machine';

        $machines = MaintenanceMachine::all();
        $users = User::all();
        $user_machines = MaintenanceUserMachine::all();
        return view('maintenance::user_machine.index',compact('pageTitle','machines','users','user_machines'));

    }


    /*public function create()
    {
        return view('maintenance::create');
    }*/


    /**
     * @param Request $request
     * @return $this|\Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Maintenance Machine users','Create')){
            abort(403);
        }
        $request->validate([
           'maintenance_machine_id'=>'required|exists:maintenance_machines,id',
            'added_by' => 'required|exists:users,id',
        ]);
        if (count(MaintenanceUserMachine::where('maintenance_machine_id',$request->maintenance_machine_id)->where('added_by',$request->added_by)->get()))
        {
         return back()->withErrors(['error_msg' => 'تمت اضافة الماكينة من قبل مع نفس المستخدم']);
        }

        $user_machines = new MaintenanceUserMachine([
            'maintenance_machine_id' => $request->maintenance_machine_id,
            'added_by' =>$request->added_by,
        ]);

        if ($user_machines->save())
        {
            return back()->with('success_msg' , 'added_successfully');
        }
        else
        {
            return back()->withErrors('error_msg' , 'failed')->withInput($request->input());
        }
    }


    /*public function show($id)
    {
        return view('maintenance::show');
    }*/


    public function edit( MaintenanceUserMachine $user_machine)
    {
        if(!Auth::user()->hasPermission('Maintenance Machine users','Update')){
            abort(403);
        }
        $pageTitle = 'edit';
        $machines = MaintenanceMachine::all();
        $users = User::all();
        return view('maintenance::user_machine.edit',compact('pageTitle','machines','users','user_machine'));
    }


    public function update(Request $request, MaintenanceUserMachine $user_machine)
    {
        if(!Auth::user()->hasPermission('Maintenance Machine users','Update')){
            abort(403);
        }
        $request->validate([
            'maintenance_machine_id'=>'required|exists:maintenance_machines,id',
            'added_by' => 'required|exists:users,id',
        ]);
        $user_machine->maintenance_machine_id = $request->maintenance_machine_id;
        $user_machine->added_by = $request->added_by;

        if ($user_machine->save())
        {
            return redirect(config('app.url').'/maintenance/user_machines')->with('success_msg' , 'updated successfully');
        }
        else
        {
            return back()->withErrors('error_msg' , 'failed to update');
        }

    }


    public function destroy(MaintenanceUserMachine $user_machine)
    {
        if(!Auth::user()->hasPermission('Maintenance Machine users','Delete')){
            abort(403);
        }
        if ($user_machine->delete())
        {
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }
        else
        {
            return back()->withErrors('error_msg','فشلت عملية الحذف');
        }
    }
}
