<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Maintenance\Entities\MaintenanceWorkLocation;

class MaintenanceWorkLocationsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        // if(!Auth::user()->hasPermission('Maintenance Store Allocations','Read')){// && !Auth::user()->hasPermission('Maintenance Store Allocations','Create')
        //     abort(403);
        // }
        $pageTitle = 'Maintenance Locations';
        $locations = MaintenanceWorkLocation::all();

        return view('maintenance::workLocations.index', compact('pageTitle', 'locations'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('maintenance::create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'ar_name' => 'required|string|unique:maintenance_work_locations,ar_name',
            'en_name' => 'required|string|unique:maintenance_work_locations,en_name',
            'code' => 'nullable|string|unique:maintenance_work_locations,code',
        ]);
        $source = new MaintenanceWorkLocation();
        $source->ar_name = $request->ar_name;
        $source->en_name = $request->en_name;
        $source->code = $request->code;
        $source->note = $request->note;

        if ($source->save()) {
            return redirect(url('maintenance/locations'))->with('success_msg', 'تم حفظ مكان العمل  بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية إنشاء مكان العمل']);
        }
    }

    /**
     * Show the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show(MaintenanceWorkLocation $location)
    {
        return view('maintenance::show');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit(MaintenanceWorkLocation $location)
    {
        // if(!Auth::user()->hasPermission('Maintenance Store Allocations','Read')){// && !Auth::user()->hasPermission('Maintenance Store Allocations','Create')
        //     abort(403);
        // }
        $pageTitle = 'Edit Maintenance Locations';

        return view('maintenance::workLocations.edit', compact('pageTitle', 'location'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int     $id
     *
     * @return Response
     */
    public function update(Request $request, MaintenanceWorkLocation $location)
    {
        $request->validate([
            'ar_name' => 'required|string|unique:maintenance_work_locations,ar_name,'.$location->id,
            'en_name' => 'required|string|unique:maintenance_work_locations,en_name,'.$location->id,
            'code' => 'nullable|string|unique:maintenance_work_locations,code,'.$location->id,
        ]);
        $location->ar_name = $request->ar_name;
        $location->en_name = $request->en_name;
        $location->code = $request->code;
        $location->note = $request->note;

        if ($location->save()) {
            return redirect(url('maintenance/locations'))->with('success_msg', 'تم تعديل مكان العمل  بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية تعديل مكان العمل']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return Response
     */
    public function destroy(MaintenanceWorkLocation $location)
    {
        //  if(!Auth::user()->hasPermission('Maintenance Location','Delete')){
        //     abort(403);
        // }
        if ($location->delete()) {
            return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية حذف العنصر']);
        }
    }
}
