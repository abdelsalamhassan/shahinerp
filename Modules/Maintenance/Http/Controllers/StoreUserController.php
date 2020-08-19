<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Maintenance\Entities\MaintenanceStorage;
use Modules\Maintenance\Entities\StoreUser;
use Modules\Management\Entities\User;

class StoreUserController extends Controller
{
    public function index()
    {
        $pageTitle = 'Store User';
        $users = User::all();
        $storages = MaintenanceStorage::all();
        $storage_users = StoreUser::all();

        return view('maintenance::storeUsers.index',compact('pageTitle','users','storages','storage_users'));
    }

    public function StoreUserCheck(Request $request)
    {
      $user_id = StoreUser::where('user_id',$request->user_id)->select('maintenance_storage_id')->get();

      return response()->json($user_id);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => "required|exists:users,id",
            'maintenance_storage_id'=>"required|exists:maintenance_storages,id"
        ]);

        $store_users = User::find($request->user_id);
//        dd($request->maintenance_storage_id);

        if ($store_users->storeUsers()->sync($request->maintenance_storage_id))
        {
            return back()->with('success_msg', 'added_successfully');
        } else {
            return back()->withErrors('error_msg', 'failed')->withInput($request->input());
        }
    }


    public function show($id)
    {
        return view('maintenance::show');
    }

    public function edit($id)
    {
        return view('maintenance::edit');
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
