<?php

namespace Modules\Strumis\Http\Controllers;

use function dd;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Strumis\Entities\Enquiry;
use Modules\Strumis\Entities\Address;
use Modules\Strumis\Entities\ItemLocation;
use Modules\Strumis\Entities\Project;
use Modules\Strumis\Entities\Contract;
use Modules\Strumis\Entities\Customer;
use Modules\Strumis\Entities\LookupValue;
use Yajra\DataTables\Facades\DataTables;
use Modules\Management\Entities\User;

class ContractController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!(Auth::user()->hasPermission('Strumis Contract', 'Create') || Auth::user()->hasPermission('Strumis Contract', 'Read'))) {
            abort(403);
        }
        $pageTitle = 'Contract Managment';
//        $contracts = Contract::with(['customer','enquiry','project','attachments','itemLocation.address','status','phaseSource','lotSource'])->latest()->get();
        $contracts = Contract::with(['customer','enquiry','project']);
        if (!(
            Auth::user()->groups()->where('group_name', 'System Administrator')->count() ||
            Auth::user()->groups()->where('group_name', 'Finance Audit')->count() ||
            Auth::user()->groups()->where('group_name', 'Strumis Sales Manager')->count() ||
            Auth::user()->groups()->where('group_name', 'Strumis Operations')->count() ||
            Auth::user()->groups()->where('group_name', 'Strumis Finance')->count()
       )) {
            $contracts->where('CreatedBy', Auth::user()->name);
      }



        if(request()->ajax()){
            return DataTables::of($contracts)
                ->editColumn('Name', function($contract){
                    return $contract->customer?$contract->Name:"New Contract";
                })
                ->editColumn('customer.Name', function($contract){
                    if($contract->customer){
                        return $contract->customer->Name;
                    }
                    return '';
                })
                ->editColumn('project.Name', function($contract){
                    if($contract->project){
                        return $contract->project->Name;
                    }
                    return '';
                })
                ->editColumn('enquiry.Name', function($contract){
                    if($contract->enquiry){
                        return $contract->enquiry->Name;
                    }
                    return '';
                })
                ->addColumn('tbl_options', function ($contract) {
                    return '
                        <a href="'.url('/strumis/contract').'/'.$contract->ContractID.'">
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm"><i class="fa fa-folder-open"></i></button>
                        </a>
                        <form class="inline-block frm_del_vClassification" method="post" action="'.url('/strumis/contract').'/'.$contract->ContractID.'">'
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
        return view('strumis::contract.index',compact(['pageTitle']));//,'contracts'
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Strumis Contract', 'Create')) {
            abort(403);
        }
        $contract = Contract::whereNull('customerID')->where('CreatedBy', auth()->user()->name)->latest()->first();
        if ($contract) {
            return redirect(url('/strumis/contract/'.$contract->ContractID))->with('success_msg', 'You already have a new Contract');
        }

        $contract  = new Contract([
            'Name'             => Contract::nextName(),
//             'StatusID'         => null,
//             'EnquiryStatusID'  => null,
            'CreatedBy'        => auth()->user()->name
        ]);

        if ($contract->save()) {
            return redirect(url('/strumis/contract/'.$contract->ContractID))->with('success_msg', 'Contract Created Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Contract Creation Process Failed'])->withInput($request->input());
        }
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function contractDetails(Request $request,Contract $contract)
    {
        if (!(Auth::user()->hasPermission('Strumis Contract', 'Create') || ($contract->CustomerID && Auth::user()->hasPermission('Strumis Contract', 'Update')))) {
            abort(403);
        }

        $request->validate([
            'StatusID'      => [
                'required',
                'integer',
                function ($attribute, $value, $fail) {
                    $contractOpenStatus  = LookupValue::whereHas('lookup',function ($query){
                        $query->where('Name','=','ENQUIRYOPENCLOSED');
                    })->where('LookupValueKey','=',$value)->get();
                    if (count($contractOpenStatus) !== 1) {
                        $fail($attribute.' Invalid Contract Open Status');
                    }
                }
            ],
            'Name'              => 'required|string|unique:Contract,Name,'.$contract->ContractID.',ContractID',
            'Description'       => 'string|nullable',
            'ProjectID'         => 'nullable|integer|exists:Project,ProjectID',
            'PhaseSource'       => [
                'required',
                'integer',
                function ($attribute, $value, $fail) {
                    $phaseSource  = LookupValue::whereHas('lookup',function ($query){
                        $query->where('Name','=','PHASELOTSOURCE');
                    })->where('LookupValueKey','=',$value)->get();
                    if (count($phaseSource) !== 1) {
                        $fail($attribute.' Invalid Phase Source');
                    }
                }
            ],
            'LotSource'         => [
                'required',
                'integer',
                function ($attribute, $value, $fail) use ($request){
                    $lotSource  = LookupValue::whereHas('lookup',function ($query){
                        $query->where('Name','=','PHASELOTSOURCE');
                    })->where('LookupValueKey','=',$value)->get();
                    if (count($lotSource) !== 1) {
                        $fail($attribute.' Invalid Lot Source');
                    }else{
                        if($request->PhaseSource == 1 && $value != $request->PhaseSource){
                            $fail('Lot Source And Phase Source Mismatch');
                        }
                    }
                }
            ],
            'AddressID'         => 'nullable|integer|exists:Address,AddressID',
            'EnquiryID'         => 'nullable|integer|exists:Enquiry,EnquiryID',
            'CustomerID'        => 'required|integer|exists:Customer,CustomerID',
            'CustomerReference' => 'string|nullable',
            'ContractContact'   => 'string|nullable',
            'ContractTelephone' => 'string|nullable',
            'ContractFax'       => 'string|nullable',
            'ContractMobile'    => 'string|nullable',
            'ContractEmail'     => 'string|nullable',
            'ContractPostCode'  => 'string|nullable',
            'ContractLine1'     => 'string|nullable',
            'ContractLine2'     => 'string|nullable',
            'ContractLine3'     => 'string|nullable',
            'ContractLine4'     => 'string|nullable'
        ]);

        if($contract->CustomerID){
            $contract->UpdatedBy = auth()->user()->name;
        }
        $contract->StatusID         = $request->StatusID;
        $contract->Description   	= $request->Description;
        $contract->ProjectID        = $request->ProjectID;
        $contract->PhaseSource      = $request->PhaseSource;
        $contract->LotSource        = $request->LotSource;
        $contract->AddressID        = $request->AddressID;
        $contract->EnquiryID        = $request->EnquiryID;
        $contract->CustomerID       = $request->CustomerID;
        $contract->CustomerReference= $request->CustomerReference;
        $contract->Contact          = $request->ContractContact;
        $contract->Telephone        = $request->ContractTelephone;
        $contract->Fax              = $request->ContractFax;
        $contract->Mobile           = $request->ContractMobile;
        $contract->Email            = $request->ContractEmail;
        $contract->ContractPostCode = $request->ContractPostCode;
        $contract->ContractLine1    = $request->ContractLine1;
        $contract->ContractLine2    = $request->ContractLine2;
        $contract->ContractLine3    = $request->ContractLine3;
        $contract->ContractLine4    = $request->ContractLine4;
        DB::beginTransaction();
        try{
            if($contract->itemLocation && $contract->Name != $request->Name){
                $contract->itemLocation->address->Name  = $request->Name;
                $contract->itemLocation->address->save();
                $contract->itemLocation->Name           = $request->Name;
                $contract->itemLocation->save();
            }
            $contract->Name = $request->Name;
            $contract->save();
            DB::commit();
            return back()->with('success_msg', 'Contract Data Has Been Saved Successfully');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error_msg' => 'Contract Save Process Failed'])->withInput($request->input());
        }
    }

    public function siteDetails(Request $request,Contract $contract)
    {
        if (!(Auth::user()->hasPermission('Strumis Contract', 'Create') || ($contract->CustomerID && Auth::user()->hasPermission('Strumis Contract', 'Update')))) {
            abort(403);
        }

        $request->validate([
            'siteContact'   => 'string|nullable',
            'siteTelephone' => 'string|nullable',
            'siteFax'       => 'string|nullable',
            'siteMobile'    => 'string|nullable',
            'siteEmail'     => 'string|nullable',
            'sitePostCode'  => 'string|nullable',
            'siteLine1'     => 'string|nullable|required_without_all:siteLine2,siteLine3,siteLine4',
            'siteLine2'     => 'string|nullable|required_without_all:siteLine1,siteLine3,siteLine4',
            'siteLine3'     => 'string|nullable|required_without_all:siteLine1,siteLine2,siteLine4',
            'siteLine4'     => 'string|nullable|required_without_all:siteLine1,siteLine2,siteLine3',
            'siteOrdering'  => 'boolean|nullable'
        ]);
        $location                       = $contract->itemLocation?:new ItemLocation([]);
        $location->Name                 = $contract->Name;
        $location->ItemLocationTypeID   = 4;
        $location->CreatedBy            = ($location->CreatedBy)?:auth()->user()->name;
        $location->UpdatedBy            = ($contract->itemLocation)?auth()->user()->name:null;
        $location->ShowinOrdering       = $request->siteOrdering?:0;

        $address = ($location->address)?:new Address([]);

        $address->AddressSourceTypeID  = 4;
        $address->Name                 = $contract->Name;
        $address->Line1                = $request->siteLine1;
        $address->Line2                = $request->siteLine2;
        $address->Line3                = $request->siteLine3 ;
        $address->Line4                = $request->siteLine4;
        $address->Postcode             = $request->sitePostcode;
        $address->Contact              = $request->siteContact;
        $address->Telephone            = $request->siteTelephone;
        $address->Fax                  = $request->siteFax;
        $address->Mobile               = $request->siteMobile;
        $address->Email                = $request->siteEmail;
        $address->UpdatedBy            = ($address->CreatedBy)?auth()->user()->name:null;
        $address->CreatedBy            = ($address->CreatedBy)?:auth()->user()->name;
        DB::beginTransaction();
        try{
            $location->save();
            $location->address()->save($address);
            DB::commit();
            return redirect(url('/strumis/contract/'.$contract->ContractID))->with('success_msg', 'Site Details Has Been Saved Successfully');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error_msg' => 'Site Details  Save Process Failed'])->withInput($request->input());
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show(Contract $contract)
    {
        if (!Auth::user()->hasPermission('Strumis Contract', 'Read')) {
            abort(403);
        }
        $pageTitle          = 'Contract Procedure';
        $contract->load(['customer.addresses','enquiry','project','attachments','itemLocation.address','status','phaseSource','lotSource','invoicingDetails']);
        $openStatuses       = LookupValue::whereHas('lookup',function ($query){
            $query->where('Name','=','ENQUIRYOPENCLOSED');
        })->get();
        $enquiries          = Enquiry::latest()->get();
        $projects           = Project::latest()->get();
        $customers          = Customer::latest()->get();
        $phaseSources       = LookupValue::whereHas('lookup',function ($query){
            $query->where('Name','=','PHASELOTSOURCE');
        })->get();
        $SystemObjectID     = 41;
        $SystemObjectKey    = $contract->ContractID;
        $attachments        = $contract->attachments;
        return view('strumis::contract.show',compact(['contract','pageTitle','openStatuses','customers','enquiries','projects','phaseSources','SystemObjectID','SystemObjectKey','attachments']));
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(Contract $contract)
    {
        if (!Auth::user()->hasPermission('Strumis Contract', 'Delete')) {
            abort(403);
        }
        if ($contract->delete()) {
            return redirect(url('/strumis/contracts/'))->with('success_msg', 'Contract Deleted Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Failed To Delete Contract']);
        }
    }



}
