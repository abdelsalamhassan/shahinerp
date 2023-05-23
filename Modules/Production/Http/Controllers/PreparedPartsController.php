<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Production\Entities\BuildingPart;
use Modules\Production\Entities\Grade;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\Length;
use Modules\Production\Entities\PreparedPart;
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
        $prepared = PreparedPart::with('job.contract','profileSize', 'length','grade')->latest()->get();
        return view('production::prepared.index', compact(['pageTitle', 'jobs','dataFiles','prepared']));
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

    public function getProjectProfileLengthGrades(Request $request)
    {
        /*if (!Auth::user()->hasPermission('Zones', 'Read')) {
            abort(403);
        }*/
        $request->validate([
            'job'       =>'required|integer|exists:jobs,id',
            'prof'      =>'required|integer|exists:profile_sizes,id',
            'length'    =>'required|integer|exists:lengths,id'
        ]);
        $grades = Grade::whereHas(
            'buildingParts.building.zone.job',function ($q)use($request){
                $q->where('id',$request->job);
            })->whereHas(
            'buildingParts.profileSize',function ($q)use($request){
                $q->where('id',$request->prof);
            }
        )->whereHas(
            'buildingParts.length',function ($q)use($request){
                $q->where('id',$request->length);
            }
        )->get();
        return response()->json(['grades'=>$grades]);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {

        $request->validate([
            'job_id'            =>'required|integer|exists:jobs,id',
            'profile_size_id'   =>'required|integer|exists:profile_sizes,id',
            'length_id'         =>'required|integer|exists:lengths,id',
            'grade_id'          =>'required|integer|exists:grades,id',
            'quantity'          =>'required|integer|min:1'
        ]);
        $part = BuildingPart::whereHas(
            'building.zone.job',function ($q)use($request){
            $q->where('id',$request->job_id);
        })->where([
            ['profile_size_id',$request->profile_size_id],
            ['length_id',$request->length_id],
            ['grade_id',$request->grade_id]
        ])->first();
        if(!$part){
            return back()->withErrors(['error'=>'There are no parts with specified parameter in specified job']);
        }

        $prepared = PreparedPart::create([
            'job_id'            => $request->job_id,
            'profile_size_id'   => $request->profile_size_id,
            'length_id'         => $request->length_id,
            'grade_id'          => $request->grade_id,
            'quantity'          => $request->quantity,
            'remaining'         => $request->quantity,
            'created_by'        => Auth::id()
        ]);
        if($prepared){
            return back()->with('success_msg', 'Prepared parts have been added successfully Successfully');
        }
        return back()->withErrors(['error'=>'Failed to add prepared parts']);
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
