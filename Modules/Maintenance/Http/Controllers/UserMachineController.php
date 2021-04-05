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
     *
     * @return Response
     */
    public function index(Request $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Machine users', 'Read') && !Auth::user()->hasPermission('Maintenance Machine users', 'Create')) {
            abort(403);
        }
        $pageTitle = 'Forman Machines';

        $machines = MaintenanceMachine::all();
        $users = User::all();

        return view('maintenance::user_machine.index', compact('pageTitle', 'machines', 'users', 'user_machines'));
    }

    public function UserMachineCheck(Request $request)
    {
        $user_id = MaintenanceUserMachine::where('user_id',$request->user_id)->select('maintenance_machine_id')->get();
        return response()->json($user_id);
    }


    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Machine users', 'Create')) {
            abort(403);
        }
        $request->validate([
           'maintenance_machine_id' => 'required|exists:maintenance_machines,id',
            'user_id' => 'required|exists:users,id',
        ]);

        $user_machine =User::find($request->user_id);

       if ($user_machine->userMachines()->sync($request->maintenance_machine_id)) {
            return back()->with('success_msg', 'added_successfully');
       } else {
           return back()->withErrors('error_msg', 'failed')->withInput($request->input());
       }
    }


}
