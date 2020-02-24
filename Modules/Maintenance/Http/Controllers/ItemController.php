<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Maintenance\Entities\MaintenanceItem;
use Modules\Maintenance\Entities\MaintenanceMachine;
use Modules\Maintenance\Entities\MaintenanceShelve;
use Modules\Maintenance\Entities\MaintenanceStorage;
use Modules\Maintenance\Entities\MaintenanceType;
use Modules\Maintenance\Entities\MaintenanceUnit;
use Modules\Management\Entities\User;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $pageTitle = 'الأصناف';
//        $units = MaintenanceUnit::all();
//        $machines=MaintenanceMachine::all();
//        $storages = MaintenanceStorage::all();
//        $shelves = MaintenanceShelve::all();
//        $types = MaintenanceType::all();
//        $users = User::all();
        $items = MaintenanceItem::with('units','storages','machines','shelves','types','users')->get();
        return view('maintenance::items.index',compact(['pageTitle','items']));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('maintenance::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('maintenance::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('maintenance::edit');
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
