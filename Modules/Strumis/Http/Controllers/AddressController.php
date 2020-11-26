<?php

namespace Modules\Strumis\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Strumis\Entities\CustomerAddress;

class AddressController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $pageTitle = 'Address';
        return view('strumis::addresses.index',compact('pageTitle'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('strumis::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        dd($request->all());
        // if (!Auth::user()->hasPermission('Strumis Address', 'Create')) {
        //     abort(403);
        // }

        // $request->validate([
        //     'address_type' => 'required|string',
        //     'line1' => 'required|date',
        //     'line2' => 'required',
        //     'line3' => 'required|required',
        //     'line4' => 'required|nullable',
        //     'zip_code' => 'string|nullable',
        //     'contact' => 'string|nullable',
        //     'telephone' => 'string|nullable',
        //     'fax' => 'string|nullable',
        //     'mobile' => 'string|nullable',
        //     'email' => 'string|nullable',
        // ]);
        

        if (true) {
            return back()->with('success_msg', 'Address Created Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Address Creation Process Failed']);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('strumis::show');
    }

    /**
     * Show the specified resource.
     * @param Request $request
     * @return Response
     */
    public function findAddress(Request $request)
    {
        return response()->json(200);
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(CustomerAddress $customer_address)
    {
        $pageTitle = 'Edit Address';
        return view('strumis::addresses.edit',compact('pageTitle'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request , CustomerAddress $customer_address)
    {
        dd($request->all());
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
