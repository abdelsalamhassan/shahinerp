<?php

namespace Modules\Finance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Finance\Entities\CustodyType;

class CustodyTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Custody CustodyType ', 'Read') && !Auth::user()->hasPermission('Custody CustodyType', 'Create')) {
            abort(403);
        }

        $pageTitle    = 'Custody Types';
        $custodyTypes = CustodyType::all();
        return view('finance::custodyTypes.index',compact('pageTitle' ,'custodyTypes'));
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
        if (!Auth::user()->hasPermission('Custody CustodyType', 'Create')) {
            abort(403);
        }
        $request->validate([
            'custody_type_name_ar'  => 'required|string',
            'custody_type_name_en'  => 'required|string',
        ]);
        $custodyType = new CustodyType();
        $custodyType->custody_type_name_ar  = $request-> custody_type_name_ar ;
        $custodyType->custody_type_name_en  = $request-> custody_type_name_en ;



        if ($custodyType->save()) {
            return back()->with(['success_msg', 'Custody Type Added Successfully']);
        } else {
            return back()->withErrors(['error_msg' => 'Failed To Add Custody Type']);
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
    public function edit(CustodyType $custodyType)
    {
        if (!Auth::user()->hasPermission('Custody CustodyType', 'Update')) {
            abort(403);
        }
        $pageTitle = 'Edit Custody Type';
        return view('finance::custodyTypes.edit',compact('pageTitle','custodyType'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, CustodyType $custodyType)
    {
        if (!Auth::user()->hasPermission('Custody CustodyType', 'Update')) {
            abort(403);
        }
        $request->validate([
            'custody_type_name_ar'  => 'required|string',
            'custody_type_name_en'  => 'required|string',
        ]);
        $custodyType->custody_type_name_ar  = $request-> custody_type_name_ar ;
        $custodyType->custody_type_name_en  = $request-> custody_type_name_en ;

        if ($custodyType->save()) {
            return redirect()->route('custodyTypes.index')->with('success_msg', 'Custody Type Edit Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Failed To Edit Custody Type']);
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
