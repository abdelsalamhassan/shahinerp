<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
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
        if (!Auth::user()->hasPermission('Maintenance Work Locations', 'Read') && !Auth::user()->hasPermission('Maintenance Work Locations', 'Create')) {
            abort(403);
        }
        $pageTitle = 'Maintenance Locations';
        $locations = MaintenanceWorkLocation::all();

        return view('maintenance::workLocations.index', compact('pageTitle', 'locations'));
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
        if (!Auth::user()->hasPermission('Maintenance Work Locations', 'Create')) {
            abort(403);
        }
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
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit(MaintenanceWorkLocation $location)
    {
        if (!Auth::user()->hasPermission('Maintenance Work Locations', 'Update')) {
            abort(403);
        }
        $pageTitle = 'Edit Maintenance Locations';

        return view('maintenance::workLocations.edit', compact('pageTitle', 'location'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     *
     * @return Response
     */
    public function update(Request $request, MaintenanceWorkLocation $location)
    {
        if (!Auth::user()->hasPermission('Maintenance Work Locations', 'Update')) {
            abort(403);
        }
        $request->validate([
            'ar_name' => 'required|string|unique:maintenance_work_locations,ar_name,' . $location->id,
            'en_name' => 'required|string|unique:maintenance_work_locations,en_name,' . $location->id,
            'code' => 'nullable|string|unique:maintenance_work_locations,code,' . $location->id,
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
        if (!Auth::user()->hasPermission('Maintenance Work Locations', 'Delete')) {
            abort(403);
        }
        $location = $location->load(['machines']);

        if (count($location->machines) > 0) {
            return back()->withErrors(['error_msg' => 'This Work Location Is Used In Another Table']);
        }
        if ($location->delete()) {
            return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية حذف العنصر']);
        }
    }
}
