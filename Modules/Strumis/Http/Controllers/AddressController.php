<?php

namespace Modules\Strumis\Http\Controllers;

use function back;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Modules\Strumis\Entities\Address;
use Modules\Strumis\Entities\Customer;

class AddressController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
//    public function index()
//    {
//        $pageTitle = 'Address';
//        return view('strumis::addresses.index',compact('pageTitle'));
//    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
//    public function create()
//    {
//        return view('strumis::create');
//    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        
         if (!Auth::user()->hasPermission('Strumis Address', 'Create')) {
             abort(403);
         }

         $request->validate([
             'AddressSourceTypeID'  => [
                 'required',
                 'integer',
                 Rule::in([2])
             ],
             'SourceKey'            => [
                 'required',
                 'integer',

                 function ($attribute, $value, $fail) use($request) {
                     if($request->AddressSourceTypeID == 2){
                         $customer = Customer::find($value);
                         if(!$customer){
                             $fail($attribute.' Invalid Customer Information');
                         }
                     }else{
                         $fail($attribute.' Invalid Address Related System Object');
                     }
                 }
             ],
             'Name'                 => 'nullable|string',
             'Line1'                => 'nullable|string',
             'Line2'                => 'nullable|string',
             'Line3'                => 'nullable|string',
             'Line4'                => 'nullable|string',
             'Postcode'             => 'nullable|string',
             'Contact'              => 'nullable|string',
             'Telephone'            => 'nullable|string',
             'Fax'                  => 'nullable|string',
             'Mobile'               => 'nullable|string',
             'Email'                => 'nullable|string',
         ]);

         if(!(
             $request->Name ||
             $request->Line1 ||
             $request->Line2 ||
             $request->Line3 ||
             $request->Line4 ||
             $request->Postcode ||
             $request->Contact ||
             $request->Telephone ||
             $request->Fax ||
             $request->Mobile ||
             $request->Email
         )){
             return back()->withErrors(['error_msg'=>'Kindly provide at least one address field'])->withInput($request->input());
         }

        if($request->AddressSourceTypeID == 2){
            $customer = Customer::find($request->SourceKey);
            $address = new Address([
                'AddressSourceTypeID'  => $request->AddressSourceTypeID,
                'SourceKey'            => $request->SourceKey,
                'Name'                 => $request->Name,
                'Line1'                => $request->Line1,
                'Line2'                => $request->Line2,
                'Line3'                => $request->Line3 ,
                'Line4'                => $request->Line4,
                'Postcode'             => $request->Postcode,
                'Contact'              => $request->Contact,
                'Telephone'            => $request->Telephone,
                'Fax'                  => $request->Fax,
                'Mobile'               => $request->Mobile,
                'Email'                => $request->Email,
                'CreatedBy'            => auth()->user()->name
            ]);
            if ($address->save()) {
                return back()->with('success_msg', 'Address Created Successfully');
            } else {
                return back()->withErrors(['error_msg' => 'Address Creation Process Failed'])->withInput($request->input());
            }
        }else{
            return back()->withErrors(['error_msg' => 'Invalid Data Provided'])->withInput($request->input());
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
//    public function show($id)
//    {
//        return view('strumis::show');
//    }

    /**
     * Show the specified resource.
     * @param Request $request
     * @return Response
     */
    public function findAddress(Address $address)
    {
        return response()->json($address);
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
//    public function edit(CustomerAddress $customer_address)
//    {
//        $pageTitle = 'Edit Address';
//        return view('strumis::addresses.edit',compact('pageTitle'));
//    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
//    public function update(Request $request , CustomerAddress $customer_address)
//    {
//        dd($request->all());
//    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(Address $address)
    {
        if (!Auth::user()->hasPermission('Strumis Address', 'Delete')) {
            abort(403);
        }
        if ($address->delete()) {
            return back()->with('success_msg', 'Address Deleted Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Failed To Delete Address']);
        }
    }
}
