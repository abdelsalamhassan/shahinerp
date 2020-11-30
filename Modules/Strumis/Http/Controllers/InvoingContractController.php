<?php

namespace Modules\Strumis\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class InvoingContractController extends Controller
{
    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function addInvoicing(Request $request,Contract $contract)
    {
        dd($request->all(),$contract);
        if (!Auth::user()->hasPermission('Strumis Contract', 'Create')) {
            abort(403);
        }
            $invoiceDetail = new ContractInvoiceSchedule([
                'ContractID' =>$contract->ContractID,
                'Name' =>$request->Name,
                'ExpectedInvoiceDate' =>$request->ExpectedInvoiceDate,
                'ExpectedInvoiceValue' =>$request->ExpectedInvoiceValue,
                'CostCodeID' =>$request->CostCodeID,
                'ActualInvoiceValue' =>$request->ActualInvoiceValue,
                'CreatedBy' =>Auth::id(),
            ]);


        if ($invoiceDetail->save) {
            return response()->json(["data"=>$invoiceDetail,"message"=>"Invoicing Detail Saved Successfully"]);
        } else {
            return response()->json(['message' => 'Invoicing Detail Creation Process Failed']);
        }
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function editInvoicing(Request $request,ContractInvoiceSchedule $invoiceDetail)
    {
        dd($request->all(),$contract);
        if (!Auth::user()->hasPermission('Strumis Contract', 'Create')) {
            abort(403);
        }
                $invoiceDetail->Name = $request->Name;
                $invoiceDetail->ExpectedInvoiceDate = $request->ExpectedInvoiceDate;
                $invoiceDetail->ExpectedInvoiceValue = $request->ExpectedInvoiceValue;
                $invoiceDetail->CostCodeID = $request->CostCodeID;
                $invoiceDetail->ActualInvoiceValue = $request->ActualInvoiceValue;
                $invoiceDetail->CreatedBy = Auth::id();

        if ($invoiceDetail->save) {
            return response()->json(["data"=>$invoiceDetail,"message"=>"Invoicing Detail Updated Successfully"]);
        } else {
            return response()->json(['message' => 'Invoicing Detail Updating Process Failed']);
        }
    }

     /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(ContractInvoiceSchedule $invoice)
    {
        if (!Auth::user()->hasPermission('Strumis Contract', 'Delete')) {
            abort(403);
        }
        if ($invoice) {
            return back()->with('success_msg', 'Invoice Detail Successfully Deleted');
        } else {
            return back()->withErrors(['error_msg' => 'Failed To Delete Invoice Detail']);
        }
    }
}
