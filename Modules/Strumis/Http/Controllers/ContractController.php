<?php

namespace Modules\Strumis\Http\Controllers;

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
        // dd($request->all(),$contract);
        if (!Auth::user()->hasPermission('Strumis Contract', 'Create')) {
            abort(403);
        }

        if (true) {
            return back()->with('success_msg', 'Contract Updated Successfully');
        } else {
            return back()->withErrors(['error_msg' => 'Contract Updating Process Failed']);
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
        $contract->load(['customer','enquiry','project','attachments','siteDetails','status','phaseSource','lotSource','invoicingDetails']);
        $openStatuses = LookupValue::whereHas('lookup',function ($query){
            $query->where('Name','=','ENQUIRYOPENCLOSED');
        })->get();
        $enquiries  = Enquiry::latest()->get();
        $projects   = Project::latest()->get();
        $customers  = Customer::latest()->get();
        $phaseSources = LookupValue::whereHas('lookup',function ($query){
            $query->where('Name','=','ENQUIRYCATEGORY');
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
