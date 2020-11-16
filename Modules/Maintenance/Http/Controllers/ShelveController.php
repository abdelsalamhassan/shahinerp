<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Modules\Maintenance\Entities\MaintenanceShelve;
use Modules\Maintenance\Entities\MaintenanceStorage;

class ShelveController extends Controller
{
    public function index(Request $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Store Shelves', 'Read') && !Auth::user()->hasPermission('Maintenance Store Shelves', 'Create')) {
            abort(403);
        }
        $pageTitle = 'Shelves';
        $shelves = MaintenanceShelve::all();

        $storages = MaintenanceStorage::all();

        return view('maintenance::shelves.index', compact(['pageTitle', 'shelves', 'storages']));
    }

    //end of index function

    /*public function create()
    {
        return view('maintenance::create');
    }*/

    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Store Shelves', 'Create')) {
            abort(403);
        }
        $request->validate([

          'shelve_name_ar' => [
              'required',
              'string',
              Rule::unique('maintenance_shelves')->where(function ($query) use ($request) {
                  return $query->where('maintenance_storage_id', $request->maintenance_storage_id);
              }),
          ],
          'shelve_name_en' => [
              'required',
              'string',
              Rule::unique('maintenance_shelves')->where(function ($query) use ($request) {
                  return $query->where('maintenance_storage_id', $request->maintenance_storage_id);
              }),
          ],
            'maintenance_storage_id' => 'required|integer|exists:maintenance_storages,id',
//          'maintenance_storage_id' => [
//              'required',
//              Rule::exists('maintenance_shelves','maintenance_storage_id')->where(function ($query) use ($request) {
//                  return $query->where('maintenance_storage_id', $request->maintenance_storage_id);
//              }),
//          ]
//          'maintenance_storage_id' => [
//              'required',
//              Rule::unique('maintenance_shelves')->where(function ($query) use ($request) {
//                  return $query->where('maintenance_storage_id', $request->shelve_name_en);
//              }),
//          ],
        ]);

        $shelve = new MaintenanceShelve($request->all());

        if ($shelve->save()) {
            return back()->with('success_msg', 'تمت عملية الإضافة بنجاح');
        } else {
            return back()->withErrors('error_msg', 'فشلت عملية الاضافه')->withInput($request->input());
        }
    }

    //end of store function

    /*public function show($id)
    {
        return view('maintenance::show');
    }*/

    public function edit(MaintenanceShelve $shelve)
    {
        if (!Auth::user()->hasPermission('Maintenance Store Shelves', 'Update')) {
            abort(403);
        }
        $pageTitle = 'Shelve Edit';
        $storages = MaintenanceStorage::all();

        return view('maintenance::shelves.edit', compact(['shelve', 'storages', 'pageTitle']));
    }

    //end of edit function

    public function update(Request $request, MaintenanceShelve $shelve)
    {
        if (!Auth::user()->hasPermission('Maintenance Store Shelves', 'Update')) {
            abort(403);
        }
        $request->validate([
            'shelve_name_en'=>[
                'required',
                'string',
                'min:1',
               Rule::unique('maintenance_shelves')->where(function ($query) use ($request) {
                   return $query->where('maintenance_storage_id', $request->maintenance_storage_id);
               })->ignore($shelve->id),
            ],

            'shelve_name_ar'=>[
                'required',
                'string',
                'min:1',
                Rule::unique('maintenance_shelves')->where(function ($query) use ($request) {
                    return $query->where('maintenance_storage_id', $request->maintenance_storage_id);
                })->ignore($shelve->id),
            ],
           'maintenance_storage_id' => 'required|integer|exists:maintenance_storages,id',
        ]);

        $shelve->shelve_name_ar = $request->shelve_name_ar;
        $shelve->shelve_name_en = $request->shelve_name_en;
        $shelve->maintenance_storage_id = $request->maintenance_storage_id;

        if ($shelve->save()) {
            return redirect(url('/maintenance/shelves'))->with('success_msg', 'تمت عملية التعديل بنجاح');
        } else {
            return back()->withErrors('error_msg', 'فشلت عملية التعديل');
        }
    }

    //end of update function

    public function destroy(MaintenanceShelve $shelve)
    {
        if (!Auth::user()->hasPermission('Maintenance Store Shelves', 'Delete')) {
            abort(403);
        }


        $shelve = $shelve->load([ 'entries']);

        if ( count($shelve->entries) > 0  ) {
            return back()->withErrors(['error_msg' => ' Can Not Delete This Shelve , It Used In Another Table']);
        }
        if ($shelve->delete()) {
            return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
        } else {
            return back()->withErrors('error_msg', 'فشلت عملية الحذف');
        }
    }

    //end of delete function
}
