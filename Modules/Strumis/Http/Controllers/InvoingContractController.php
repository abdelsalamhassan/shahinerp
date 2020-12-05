<?php

namespace Modules\Strumis\Http\Controllers;

use Exception;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Modules\Strumis\Entities\Contract;
use Modules\Strumis\Entities\ContractInvoiceSchedule;

class InvoingContractController extends Controller
{
    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function addInvoicing(Request $request ,Contract $contract)
    {
        if (!Auth::user()->hasPermission('Strumis Contract', 'Create')) {
            abort(403);
        }
        $request->validate([
            'Name'                       => 'required|string',
            'ExpectedInvoiceDate'        => 'required|date',
            'ExpectedInvoiceValue'       => 'required|numeric|min:0',
            'ActualInvoiceValue'         => 'required|numeric|min:0',
        ]);
        try {
            ///////// calculation begin //////////
            DB::beginTransaction();
                $invoiceDetail = new ContractInvoiceSchedule([
                    'ContractID' =>$contract->ContractID,
                    'Name' =>$request->Name,
                    'ExpectedInvoiceDate' =>Carbon::parse($request->ExpectedInvoiceDate),
                    'ExpectedInvoiceValue' =>$request->ExpectedInvoiceValue,
                    'ActualInvoiceValue' =>$request->ActualInvoiceValue,
                    'CreatedBy' =>Auth::user()->name,
                ]);
                $invoiceDetail->save();
                $contract->ContractValue +=  $invoiceDetail->ExpectedInvoiceValue ; 
                $contract->ContractOriginalValue += $invoiceDetail->ActualInvoiceValue  ; 
                $contract->ContractInvoicedValue = $contract->ContractValue - $contract->ContractOriginalValue ; 
                $contract->save();
            DB::commit();
            return response()->json(["data"=>$invoiceDetail->load(['contract']),"message"=>"Invoicing Detail Saved Successfully"]);
        } catch (Exception $e){
            DB::rollBack();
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
        dd($request->all(),$contract,$invoiceDetail);
        if (!Auth::user()->hasPermission('Strumis Contract', 'Create')) {
            abort(403);
        }
        $request->validate([
            'Name'                       => 'required|string',
            'ExpectedInvoiceDate'        => 'required|date',
            'ExpectedInvoiceValue'       => 'required|numeric|min:0',
            'ActualInvoiceValue'         => 'required|numeric|min:0',
        ]);
        
        try {
            ///////// calculation begin //////////
            DB::beginTransaction();

            //remove old invoice value from total contract 
            $invoiceDetail->contract->ContractValue -=  $invoiceDetail->ExpectedInvoiceValue ; 
            $invoiceDetail->contract->ContractOriginalValue -= $invoiceDetail->ActualInvoiceValue  ; 
            $invoiceDetail->contract->ContractInvoicedValue = $invoiceDetail->contract->ContractValue - $invoiceDetail->contract->ContractOriginalValue ; 
            $invoiceDetail->contract->save();

            //Edit invoice values 
            $invoiceDetail->Name = $request->Name;
            $invoiceDetail->ExpectedInvoiceDate = Carbon::parse($request->ExpectedInvoiceDate);
            $invoiceDetail->ExpectedInvoiceValue = $request->ExpectedInvoiceValue;
            $invoiceDetail->CostCodeID = $request->CostCodeID;
            $invoiceDetail->ActualInvoiceValue = $request->ActualInvoiceValue;
            $invoiceDetail->CreatedBy = Auth::user()->name;
            $invoiceDetail->save();

            //Add New Invoice Value For total contract 
            $invoiceDetail->contract->ContractValue +=  $invoiceDetail->ExpectedInvoiceValue ; 
            $invoiceDetail->contract->ContractOriginalValue += $invoiceDetail->ActualInvoiceValue  ; 
            $invoiceDetail->contract->ContractInvoicedValue = $invoiceDetail->contract->ContractValue - $invoiceDetail->contract->ContractOriginalValue ; 
            $invoiceDetail->contract->save();

            DB::commit();
            return response()->json(["data"=>$invoiceDetail->load(['contract']),"message"=>"Invoicing Detail Updated Successfully"]);
        }  catch (Exception $e){
            DB::rollBack();
            return response()->json(['message' => 'Invoicing Detail Updating Process Failed']);
        }
    }

     /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(ContractInvoiceSchedule $invoiceDetail)
    {
        if (!Auth::user()->hasPermission('Strumis Contract', 'Delete')) {
            abort(403);
        }
        $invoiceDetail->load(['contract']);
        try {
            ///////// calculation begin //////////
            DB::beginTransaction();

              //remove Invoice Value For total contract 
              $invoiceDetail->contract->ContractValue -=  $invoiceDetail->ExpectedInvoiceValue ; 
              $invoiceDetail->contract->ContractOriginalValue -= $invoiceDetail->ActualInvoiceValue  ; 
              $invoiceDetail->contract->ContractInvoicedValue = $invoiceDetail->contract->ContractValue - $invoiceDetail->contract->ContractOriginalValue ; 
              $invoiceDetail->contract->save();
              $contract = $invoiceDetail->contract ; 
              $invoiceDetail->delete();

            DB::commit();
            return response()->json(["data"=>$contract,'message', 'Invoice Detail Successfully Deleted']);
        }catch (Exception $e){
            DB::rollBack();
            return response()->json(['message' => 'Failed To Delete Invoice Detail']);
        }
    }
}
