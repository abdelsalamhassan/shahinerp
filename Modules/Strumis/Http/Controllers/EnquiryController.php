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
use Yajra\DataTables\Facades\DataTables;

class EnquiryController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!(Auth::user()->hasPermission('Strumis Enquiry', 'Create') || Auth::user()->hasPermission('Strumis Enquiry', 'Read'))) {
            abort(403);
        }
        $pageTitle = 'Enquiry';
        $enquiries = Enquiry::with(['customer', 'salesQuotationReports']);
         if (!(Auth::user()->groups()->where('group_name', 'System Administrator')->count() ||
            Auth::user()->groups()->where('group_name', 'Finance Audit')->count() ||
            Auth::user()->groups()->where('group_name', 'Strumis Sales Manager')->count() ||
            Auth::user()->groups()->where('group_name', 'Strumis Finance')->count()
       )) {
            $enquiries->where('CreatedBy', Auth::user()->name);
      }

        if(request()->ajax()){
            return DataTables::of($enquiries)
                ->editColumn('customer.Name', function($enquiry){
                    if($enquiry->customer){
                        return $enquiry->customer->Name;
                    }
                    return 'New Enquiry';
                })
               /* ->addColumn('salesQuotationReports.quotation_cost', function($enquiry){
                    // Get the latest quotation report with a quotation_cost
                    $latestReport = $enquiry->salesQuotationReports()
                        ->whereNotNull('quotation_cost')
                        ->first();

                    if ($latestReport && $latestReport->quotation_cost) {
                        return number_format($latestReport->quotation_cost, 2);
                    }
                    return '-';
                })*/
                ->addColumn('tbl_options', function ($enquiry) {
                    return '
                    <a href="'.url('/strumis/enquiry').'/'.$enquiry->EnquiryID.'">
                        <button class="btn btn-success btn-icon-anim btn-square btn-xsm"><i
                                    class="fa fa-folder-open"></i></button>
                    </a>
                    <form class="inline-block" method="post" action="'.url('/strumis/enquiry').'/'.$enquiry->EnquiryID.'"> '
                        .csrf_field()
                        .method_field('Delete').'
                        <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm btn-delete-item">
                            <i class="fa fa-trash"></i>
                        </button>
                    </form>';
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('strumis::enquiry.index',compact(['pageTitle']));//,'enquiries'
    }


    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
         if (!Auth::user()->hasPermission('Strumis enquiry', 'Create')) {
             abort(403);
         }
         $enquiry = Enquiry::whereNull('customerID')->where('CreatedBy', auth()->user()->name)->latest()->first();
         if ($enquiry) {
             return redirect(url('/strumis/enquiry/'.$enquiry->EnquiryID))->with('success_msg', 'You already have a new enquiry');
         }

         $enquiry  = new Enquiry([
             'Name'             => Enquiry::nextName(),
//             'StatusID'         => null,
//             'EnquiryStatusID'  => null,
             'CreatedBy'        => auth()->user()->name
         ]);

        if ($enquiry->save()) {
            return redirect(url('/strumis/enquiry/'.$enquiry->EnquiryID))->with('success_msg', 'Enquiry Created Successfully');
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
        if (!(Auth::user()->hasPermission('Strumis enquiry', 'Create') || ($enquiry->CustomerID && Auth::user()->hasPermission('Strumis enquiry', 'Update')))) {
            abort(403);
        }
        $request->validate([
//            'Name'                 => 'required|string',
            'EnquiryStatusID'      => [
                'required',
                'integer',
                function ($attribute, $value, $fail) {
                    $enquiryOpenStatus  = LookupValue::whereHas('lookup',function ($query){
                        $query->where('Name','=','ENQUIRYOPENCLOSED');
                    })->where('LookupValueKey','=',$value)->get();
                    if (count($enquiryOpenStatus) !== 1) {
                        $fail($attribute.' Invalid Enquiry Open Status');
                    }
                }
            ],
            'CustomerID'            => 'required|integer|exists:Customer,CustomerID',
            'AddressID'             => 'nullable|integer|exists:Address,AddressID',
            'Contact'              => 'string|nullable',
            'Telephone'            => 'string|nullable',
            'Fax'                  => 'string|nullable',
            'Mobile'               => 'string|nullable',
            'Email'                => 'string|nullable',
            'Postcode'             => 'string|nullable',
            'Line1'                => 'string|nullable',
            'Line2'                => 'string|nullable',
            'Line3'                => 'string|nullable',
            'Line4'                => 'string|nullable',
            'ParentEnquiryID'      => 'integer|nullable',
            'EnquiryCategoryID'    => [
                'required',
                'integer',
                function ($attribute, $value, $fail) {
                    $enquiryCategory  = LookupValue::whereHas('lookup',function ($query){
                        $query->where('Name','=','ENQUIRYCATEGORY');
                    })->where('LookupValueKey','=',$value)->get();
                    if (count($enquiryCategory) !== 1) {
                        $fail($attribute.' Invalid Enquiry Category');
                    }
                }
            ],
            'EstimateID'           => 'integer|nullable',
            'Project'              => 'string|nullable',
            'Location'             => 'string|nullable',
            'SalesAreaID'    => [
                'required',
                'integer',
                function ($attribute, $value, $fail) {
                    $salesArea  = LookupValue::whereHas('lookup',function ($query){
                        $query->where('Name','=','SALESAREA');
                    })->where('LookupValueKey','=',$value)->get();
                    if (count($salesArea) !== 1) {
                        $fail($attribute.' Invalid Enquiry Category');
                    }
                }
            ],
            'BuildingTypeID'    => [
                'required',
                'integer',
                function ($attribute, $value, $fail) {
                    $buildingType  = LookupValue::whereHas('lookup',function ($query){
                        $query->where('Name','=','BUILDINGTYPE');
                    })->where('LookupValueKey','=',$value)->get();
                    if (count($buildingType) !== 1) {
                        $fail($attribute.' Invalid Enquiry Category');
                    }
                }
            ],
            'EnquiryReceived'   => 'nullable|date',
            'TenderReturnDate'  => 'nullable|date',
            'DeclinedDate'      => 'nullable|date',
            'OrderStartDate'    => 'nullable|date',
            'SteelStartDate'    => 'nullable|date',
            'EnquirySize'       => 'nullable|numeric',
            'EnquiryWeight'     => 'nullable|numeric'
        ]);
        if($enquiry->CustomerID){
            $enquiry->UpdatedBy = auth()->user()->name;
        }
//        $enquiry->Name              	= $request->Name;
        $enquiry->EnquiryStatusID   	= $request->EnquiryStatusID;
        $enquiry->CustomerID        	= $request->CustomerID;
        $enquiry->AddressID         	= $request->AddressID;
        $enquiry->Contact           	= $request->Contact;
        $enquiry->Telephone         	= $request->Telephone;
        $enquiry->Fax               	= $request->Fax;
        $enquiry->Mobile            	= $request->Mobile;
        $enquiry->Email             	= $request->Email;
        $enquiry->Postcode          	= $request->Postcode;
        $enquiry->Line1             	= $request->Line1;
        $enquiry->Line2             	= $request->Line2;
        $enquiry->Line3             	= $request->Line3;
        $enquiry->Line4             	= $request->Line4;
//        $enquiry->ParentEnquiryID   	= $request->ParentEnquiryID;
        $enquiry->EnquiryCategoryID     = $request->EnquiryCategoryID;
//        $enquiry->EstimateID        	= $request->EstimateID;
        $enquiry->Project           	= $request->Project;
        $enquiry->Location          	= $request->Location;
        $enquiry->SalesAreaID       	= $request->SalesAreaID;
        $enquiry->BuildingTypeID    	= $request->BuildingTypeID;
        $enquiry->EnquiryReceived   	= $request->EnquiryReceived;
        $enquiry->TenderReturnDate  	= $request->TenderReturnDate;
        $enquiry->DeclinedDate      	= $request->DeclinedDate;
        $enquiry->OrderStartDate    	= $request->OrderStartDate;
        $enquiry->SteelStartDate    	= $request->SteelStartDate;
        $enquiry->EnquirySize       	= $request->EnquirySize;
        $enquiry->EnquiryWeight     	= $request->EnquiryWeight;

        if ($enquiry->save()) {
            return redirect(url('/strumis/enquiry/'.$enquiry->EnquiryID))->with('success_msg', 'Enquiry Data Has Been Saved Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Enquiry Save Process Failed'])->withInput($request->input());
        }
    }

     /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function finalDetails(Request $request, Enquiry $enquiry)
    {
//        dd($request->all());
        if (!Auth::user()->hasPermission('Strumis enquiry', 'Update')) {
            abort(403);
        }

        $request->validate([
            'StatusID'      => [
                'required',
                'integer',
                function ($attribute, $value, $fail) {
                    $bidStatus  = LookupValue::whereHas('lookup',function ($query){
                        $query->where('Name','=','ENQUIRYSTATUS');
                    })->where('LookupValueKey','=',$value)->get();
                    if (count($bidStatus) !== 1) {
                        $fail($attribute.' Invalid Enquiry Bid Status');
                    }
                }
            ],
            'BidDate'       => 'nullable|date',
            'DateWon'       => 'nullable|date',
            'FinalWeight'   => 'nullable|numeric',
            'FinalArea'     => 'nullable|numeric',
            'FinalValue'    => 'nullable|numeric',
            'PercentReturn' => 'nullable|numeric'
        ]);
        $enquiry->StatusID      = $request->StatusID;
        $enquiry->BidDate       = $request->BidDate;
        $enquiry->DateWon       = $request->DateWon;
        $enquiry->FinalWeight   = $request->FinalWeight;
        $enquiry->FinalArea     = $request->FinalArea;
        $enquiry->FinalValue    = $request->FinalValue;
        $enquiry->PercentReturn = $request->PercentReturn;
        $enquiry->UpdatedBy     = auth()->user()->name;

        if ($enquiry->save()) {
            return redirect(url('/strumis/enquiry/'.$enquiry->EnquiryID))->with('success_msg', 'Enquiry Data Has Been Saved Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Enquiry Save Process Failed'])->withInput($request->input());
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show(Enquiry $enquiry)
    {
        if (!(Auth::user()->hasPermission('Strumis Enquiry', 'Create') || Auth::user()->hasPermission('Strumis Enquiry', 'Read') || Auth::user()->hasPermission('Strumis Enquiry', 'Update'))) {
            abort(403);
        }
        $pageTitle          = 'Enquiry Details';
        $categories         = LookupValue::whereHas('lookup',function ($query){
            $query->where('Name','=','ENQUIRYCATEGORY');
        })->get();
        $bidStatuses        = LookupValue::whereHas('lookup',function ($query){
            $query->where('Name','=','ENQUIRYSTATUS');
        })->get();
        $openStatuses       = LookupValue::whereHas('lookup',function ($query){
            $query->where('Name','=','ENQUIRYOPENCLOSED');
        })->get();
        $salesAreas         = LookupValue::whereHas('lookup',function ($query){
            $query->where('Name','=','SALESAREA');
        })->get();
        $buildingTypes      = LookupValue::whereHas('lookup',function ($query){
            $query->where('Name','=','BUILDINGTYPE');
        })->get();
        $enquiry->load([
            'customer.addresses',
            'address',
            'category',
            'bidStatus',
            'salesArea',
            'buildingType',
            'attachments'
        ]);
        // can not create new enquiry if the customer does not have cr_number and vat_number
        // Show customer that only have cr_number and vat_no
        // show the  customer for only the user who created
        $customers          = Customer::latest()->whereNotNull('cr_number')->whereNotNull('vat_no')->where('CreatedBy', Auth::user()->name)->get();
        $addresses          = ($enquiry->CustomerID)?$enquiry->customer->addresses:[];
        $SystemObjectID     = 8;
        $SystemObjectKey    = $enquiry->EnquiryID;
        $attachments        = $enquiry->attachments;

        return view('strumis::enquiry.show',compact(['pageTitle','enquiry','categories','bidStatuses','openStatuses','salesAreas','buildingTypes','customers','addresses','SystemObjectID','SystemObjectKey','attachments']));
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(Enquiry $enquiry)
    {
        if (!Auth::user()->hasPermission('Strumis Enquiry', 'Delete')) {
            abort(403);
        }
        if ($enquiry->delete()) {
            return redirect(url('/strumis/enquiries/'))->with('success_msg', 'Enquiry Deleted Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Failed To Delete Enquiry']);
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
