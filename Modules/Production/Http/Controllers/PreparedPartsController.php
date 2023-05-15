<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\Length;
use Modules\Production\Entities\ProfileSize;

class PreparedPartsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $pageTitle  = "Material Preparation";
        $jobs       = Job::all();
        $dataFiles  = [];
        return view('production::prepared.index', compact(['pageTitle', 'jobs','dataFiles']));
    }

    public function getProjectProfiles(Request $request)
    {
        /*if (!Auth::user()->hasPermission('Zones', 'Read')) {
            abort(403);
        }*/
        $request->validate([
            'id'=>'required|integer|exists:jobs'
        ]);
        $profiles = ProfileSize::whereHas('buildingParts.building.zone.job',function ($q)use($request){
            $q->where('id',$request->id);
        })->get();
        return response()->json(['profiles'=>$profiles]);
    }

    public function getProjectProfileLengths(Request $request)
    {
        /*if (!Auth::user()->hasPermission('Zones', 'Read')) {
            abort(403);
        }*/
        $request->validate([
            'job'   =>'required|integer|exists:jobs,id',
            'prof'  =>'required|integer|exists:profile_sizes,id'
        ]);
        $lengths = Length::whereHas(
            'buildingParts.building.zone.job',function ($q)use($request){
                $q->where('id',$request->job);
            })->whereHas(
            'buildingParts.profileSize',function ($q)use($request){
                $q->where('id',$request->prof);
            }
        )->get();
        return response()->json(['lengths'=>$lengths]);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('production::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('production::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}
