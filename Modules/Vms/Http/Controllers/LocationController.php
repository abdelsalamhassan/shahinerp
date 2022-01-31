<?php

namespace Modules\Vms\Http\Controllers;

use App\City;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\Location;
use Illuminate\Support\Facades\Auth;

class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Vehicle Locations','Read') && !Auth::user()->hasPermission('Vehicle Locations','Create')){
            abort(403);
        }
        $pageTitle = 'المواقع';
        $cities = City::all();
        $locations = Location::all();
        return view('vms::locations.index' , compact('pageTitle', 'cities', 'locations'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('vms::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Vehicle Locations','Create')){
            abort(403);
        }
        $request->validate([
           'location_name_ar'  => "required|unique:locations,location_name_ar,NULL,id,city_id,{$request["city_id"]}",
           'location_name_en'  => "required|unique:locations,location_name_en,NULL,id,city_id,{$request["city_id"]}",
           'city_id'           => 'required|integer|exists:cities,id'
        ]);
        $location = new Location();
        $location-> location_name_ar    = $request->location_name_ar;
        $location-> location_name_en    = $request->location_name_en;
        $location-> city_id             = $request-> city_id;
        $location-> added_by            = Auth::id();

        if($location->save()){
            return back()->with('success_msg','  تمت عملية الإضافة ');
        }else
        {
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة']);
        }

    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('vms::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('vms::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        //
    }
}
