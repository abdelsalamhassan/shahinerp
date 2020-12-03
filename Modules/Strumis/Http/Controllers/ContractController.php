<?php

namespace Modules\Strumis\Http\Controllers;

use function dd;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Strumis\Entities\Enquiry;
use Modules\Strumis\Entities\Project;
use Modules\Strumis\Entities\Contract;
use Modules\Strumis\Entities\Customer;
use Modules\Strumis\Entities\LookupValue;

class ContractController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {

        $pageTitle = 'Contract Managment';
        $contracts = Contract::with(['customer','enquiry','project','attachments','siteDetails','status','phaseSource','lotSource'])->latest()->get();
        return view('strumis::contract.index',compact(['pageTitle','contracts']));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
/*    public function create()
    {
        return view('strumis::contract.create');
    }*/

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        // dd($request->all());

        $contract = Contract::whereNull('customerID')->where('CreatedBy', auth()->user()->name)->latest()->first();
        if ($contract) {
            return redirect(url('/industrySales/contract/'.$contract->ContractID))->with('success_msg', 'You already have a new Contract');
        }

        $contract  = new Contract([
            'Name'             => Contract::nextName(),
//             'StatusID'         => null,
//             'EnquiryStatusID'  => null,
            'CreatedBy'        => auth()->user()->name
        ]);

        if ($contract->save()) {
            return redirect(url('/industrySales/contract/'.$contract->ContractID))->with('success_msg', 'Contract Created Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Contract Creation Process Failed'])->withInput();
        }
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function contractDetails(Request $request,Contract $contract)
    {
//        dd($request->input());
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
            'Name'              => 'required|string',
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
        $contract->Name             = $request->Name;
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

        if ($contract->save()) {
            return redirect(url('/industrySales/contract/'.$contract->ContractID))->with('success_msg', 'Contract Data Has Been Saved Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Contract Save Process Failed'])->withInput();
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show(Contract $contract)
    {
        $pageTitle = 'Contract Procedure';
        $contract->load(['customer.addresses','enquiry','project','attachments','siteDetails','status','phaseSource','lotSource','invoicingDetails']);
        $openStatuses   = LookupValue::whereHas('lookup',function ($query){
            $query->where('Name','=','ENQUIRYOPENCLOSED');
        })->get();
        $enquiries      = Enquiry::latest()->get();
        $projects       = Project::latest()->get();
        $customers      = Customer::latest()->get();
        $phaseSources   = LookupValue::whereHas('lookup',function ($query){
            $query->where('Name','=','PHASELOTSOURCE');
        })->get();
        return view('strumis::contract.show',compact(['contract','pageTitle','openStatuses','customers','enquiries','projects','phaseSources']));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit()
    {
        $pageTitle = 'Edit Contract';
        return view('strumis::contract.edit',compact('pageTitle'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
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
            return redirect(url('/industrySales/contracts/'))->with('success_msg', 'Contract Deleted Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Failed To Delete Contract']);
        }
    }



}
