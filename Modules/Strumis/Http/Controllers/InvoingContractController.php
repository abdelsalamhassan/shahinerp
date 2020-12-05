<?php

namespace Modules\Strumis\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Strumis\Entities\ContractInvoiceSchedule;

class InvoingContractController extends Controller
{
    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function addInvoicing(Request $request)
    {
        if (!Auth::user()->hasPermission('Strumis Contract', 'Create')) {
            abort(403);
        }

        $request->validate([
            'ContractID'                 => 'required|integer|exists:contract,ContractID',
            'Name'                       => 'required|string',
            'ExpectedInvoiceDate'        => 'required|date',
            'ExpectedInvoiceValue'       => 'required|numeric|min:0',
            'ActualInvoiceValue'         => 'required|numeric|min:0',
        ]);
        $invoiceDetail = new ContractInvoiceSchedule([
            'ContractID' =>$request->ContractID,
            'Name' =>$request->Name,
            'ExpectedInvoiceDate' =>Carbon::parse($request->ExpectedInvoiceDate),
            'ExpectedInvoiceValue' =>$request->ExpectedInvoiceValue,
            'ActualInvoiceValue' =>$request->ActualInvoiceValue,
            'CreatedBy' =>Auth::user()->name,
        ]);

        if ($invoiceDetail->save()) {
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
                $invoiceDetail->ExpectedInvoiceDate = Carbon::parse($request->ExpectedInvoiceDate);
                $invoiceDetail->ExpectedInvoiceValue = $request->ExpectedInvoiceValue;
                $invoiceDetail->CostCodeID = $request->CostCodeID;
                $invoiceDetail->ActualInvoiceValue = $request->ActualInvoiceValue;
                $invoiceDetail->CreatedBy = Auth::user()->name;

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
