<?php

namespace Modules\Finance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Finance\Entities\Custodian;

class CustodianController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Custody Custodian ', 'Read') && !Auth::user()->hasPermission('Custody Custodian', 'Create')) {
            abort(403);
        }
        $pageTitle  = 'Custodians';
        $custodians = Custodian::all();
        return view('finance::custodians.index',compact('pageTitle','custodians'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('finance::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Custody Custodian', 'Create')) {
            abort(403);
        }
        $request->validate([
            'employee_number'    => 'sometimes|required|string',
            'custodian_name_ar'  => 'required|string',
            'custodian_name_en'  => 'required|string',
            'phone_number'       => 'sometimes|required'
        ]);
        $custodian = new Custodian();
        $custodian->employee_number    = $request-> employee_number ;
        $custodian->custodian_name_ar  = $request-> custodian_name_ar ;
        $custodian->custodian_name_en  = $request-> custodian_name_en ;
        $custodian->phone_number       = $request->phone_number;


        if ($custodian->save()) {
            return back()->with(['success_msg', 'Custodian Added Successfully']);
        } else {
            return back()->withErrors(['error_msg' => 'Failed To Add Custodian']);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('finance::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(Custodian $custodian)
    {
        if (!Auth::user()->hasPermission('Custody Custodian', 'Update')) {
            abort(403);
        }
        $pageTitle = "Edit Custodian";
        return view('finance::custodians.edit',compact('pageTitle','custodian'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, Custodian $custodian)
    {
        if (!Auth::user()->hasPermission('Custody Custodian', 'Update')) {
            abort(403);
        }
        $request->validate([
            'employee_number'    => 'sometimes|required|string',
            'custodian_name_ar'  => 'required|string',
            'custodian_name_en'  => 'required|string',
            'phone_number'       => 'sometimes|required'
        ]);

        $custodian->employee_number    = $request-> employee_number ;
        $custodian->custodian_name_ar  = $request-> custodian_name_ar ;
        $custodian->custodian_name_en  = $request-> custodian_name_en ;
        $custodian->phone_number       = $request->phone_number;


        if ($custodian->save()) {
            return redirect()->route('custodians.index')->with('success_msg', 'Custodian Edit Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Failed To Edit Custodian']);
        }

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
