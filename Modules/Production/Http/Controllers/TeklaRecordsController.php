<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Production\Entities\TeklaRecord;

class TeklaRecordsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        return view('production::index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('production::create');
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
        return view('production::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(TeklaRecord $record)
    {
        $pageTitle  = 'Edit Tekla Data Record';
        return view('production::records.edit',compact('pageTitle','record'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, TeklaRecord $record)
    {
        $request->validate([
            'name'          => 'required|string|max:190',
            'quantity'      => 'required|integer|min:1',
            'profile_name'  => 'required|string|max:190',
            'profile_size'  => 'required|string|max:190',
            'length'        => 'required|integer|min:1',
            'area'          => 'required|numeric|min:1',
            'weight'        => 'required|numeric|min:1',
        ]);

        if($record->update([
            'name'          => $request->name,
            'quantity'      => $request->quantity,
            'profile_name'  => $request->profile_name,
            'profile_size'  => $request->profile_size,
            'length'        => $request->length,
            'area'          => $request->area,
            'weight'        => $request->weight,
        ])){
            return redirect(route('teklaFile.show',$record->file_id))->with('success_msg','Data Record Has Been Updated Successfully');
        }
        return back()->withErrors(['error_msg'=>'Failed To Update Data Record']);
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
