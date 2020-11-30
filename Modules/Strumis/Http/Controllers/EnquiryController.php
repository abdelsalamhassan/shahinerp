<?php

namespace Modules\Strumis\Http\Controllers;

use function dd;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Strumis\Entities\Customer;
use Modules\Strumis\Entities\Enquiry;
use Modules\Strumis\Entities\LookupValue;

class EnquiryController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
//        dd(Enquiry::nextName());
        $pageTitle = 'Enquiry';
        $enquiries = Enquiry::with(['customer','category','bidStatus','status'])->whereNotNull('CustomerID')->latest()->get();
//        dd($enquiries);
        return view('strumis::enquiry.index',compact(['pageTitle','enquiries']));
    }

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
//         dd($request->all());
         if (!Auth::user()->hasPermission('Strumis enquiry', 'Create')) {
             abort(403);
         }
         $enquiry = Enquiry::whereNull('customerID')->where('CreatedBy', auth()->user()->name)->latest()->first();
         if ($enquiry) {
             return redirect(url('/industrySales/enquiry/'.$enquiry->EnquiryID))->with('success_msg', 'You already have a new enquiry');
         }

         $enquiry  = new Enquiry([
             'Name'             => Enquiry::nextName(),
//             'StatusID'         => null,
//             'EnquiryStatusID'  => null,
             'CreatedBy'        => auth()->user()->name
         ]);

        if ($enquiry->save()) {
            return redirect(url('/industrySales/enquiry/'.$enquiry->EnquiryID))->with('success_msg', 'Enquiry Created Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Enquiry Creation Process Failed']);
        }
    }

     /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function enquiryDetails(Request $request,Enquiry $enquiry)
    {
        // dd($request->all());
        // if (!Auth::user()->hasPermission('Strumis enquiry', 'Create')) {
        //     abort(403);
        // }


        if (true) {
            return back()->with('success_msg', 'Enquiry updated Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Enquiry updated Process Failed']);
        }
    }

     /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function finalDetails(Request $request)
    {
        dd($request->all());
        // if (!Auth::user()->hasPermission('Strumis enquiry', 'Create')) {
        //     abort(403);
        // }


        if (true) {
            return back()->with('success_msg', 'Enquiry updated Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Enquiry updated Process Failed']);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show(Enquiry $enquiry)
    {

        $pageTitle  = 'Enquiry Details';
        $categories = LookupValue::whereHas('lookup',function ($query){
            $query->where('Name','=','ENQUIRYCATEGORY');
        })->get();
        $bidStatuses = LookupValue::whereHas('lookup',function ($query){
            $query->where('Name','=','ENQUIRYSTATUS');
        })->get();
        $openStatuses = LookupValue::whereHas('lookup',function ($query){
            $query->where('Name','=','ENQUIRYOPENCLOSED');
        })->get();
        $salesAreas = LookupValue::whereHas('lookup',function ($query){
            $query->where('Name','=','SALESAREA');
        })->get();
        $buildingTypes = LookupValue::whereHas('lookup',function ($query){
            $query->where('Name','=','BUILDINGTYPE');
        })->get();

        $enquiry->load([
            'customer.addresses',
            'address',
            'category',
            'bidStatus',
            'salesArea',
            'buildingType',
        ]);
        $customers = Customer::latest()->get();
        $addresses = ($enquiry->CustomerID)?$enquiry->customer->addresses:[];

//        dd(compact(['pageTitle','enquiry','categories','bidStatuses','openStatuses','salesAreas','buildingTypes','customers','addresses']));
        return view('strumis::enquiry.show',compact(['pageTitle','enquiry','categories','bidStatuses','openStatuses','salesAreas','buildingTypes','customers','addresses']));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(Enquiry $enquiry)
    {
        $pageTitle = 'Edit Enquiry';
        return view('strumis::enquiry.edit',compact('pageTitle'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, Enquiry $enquiry)
    {
        dd($request->all());
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(Enquiry $enquiry)
    {
        if (!Auth::user()->hasPermission('Strumis enquiry', 'Delete')) {
            abort(403);
        }
        if ($enquiry->delete()) {
            return back()->with('success_msg', 'Attachment Deleted Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Failed To Delete Attachment']);
        }
    }

    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function enquiryInfo(Enquiry $enquiry)
    {
        $enquiry->load(['customer.addresses']);
        return response()->json($enquiry->customer);
    }

    
}
