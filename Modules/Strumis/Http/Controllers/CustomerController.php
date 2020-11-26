<?php

namespace Modules\Strumis\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Strumis\Entities\Customer;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
           $pageTitle = 'Customers';
//           $customers = Customer::all();
        return view('strumis::customers.index',compact('pageTitle'));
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
        // dd($request->all());
        // if (!Auth::user()->hasPermission('Strumis Customer', 'Create')) {
        //     abort(403);
        // }

        // $request->validate([
        //     'customer_name' => 'required|string',
        //     'customer_type' => 'required|date',
        //     'customer_currency' => 'required',
        //     'external_reference' => 'required|required',
        //     'default_payment_terms' => 'required|nullable',
        //     'default_tax_code' => 'string|nullable',
        //     'contact' => 'string|nullable',
        //     'telephone' => 'string|nullable',
        //     'fax' => 'string|nullable',
        //     'mobile' => 'string|nullable',
        //     'email' => 'string|nullable',
        // ]);
        

        if (true) {
            return redirect(url('/industrySales/customer/1'))->with('success_msg', 'Customer Created Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Customer Creation Process Failed']);
        }
        
    }
    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {

        $pageTitle = 'Customer Name';
        return view('strumis::customers.show',compact('pageTitle'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(Customer $customer)
    {
        $pageTitle = 'Edit Customers';
        return view('strumis::customers.edit' , compact('pageTitle'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, Customer $customer)
    {
        dd($request->all());
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(Customer $customer)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param obj $customer
     * @return Response
     */
    public function customerAddresses(Request $request, Customer $customer)
    {

        return response()->json(200);
    }
}
