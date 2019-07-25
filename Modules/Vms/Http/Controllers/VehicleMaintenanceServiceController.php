<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use Modules\Vms\Entities\PurchaseInvoice;
use Modules\Vms\Entities\PurchaseRequest;
use Modules\Vms\Entities\Vehicle;

class VehicleMaintenanceServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $invoices       = PurchaseInvoice::has('services')->with('supplier')->where('is_saved','=',1)->latest()->get();
        $requests       = PurchaseRequest::where('is_approved','=','1')->latest()->get();
        $vehicles       = Vehicle::where('is_external_vehicle','=',false)->where('vehicle_ownership_status_id','!=',3)->latest()->get();
        $pageTitle      = 'عمليات الصيانة الخارجية';
        return view('vms::vMaintenance.index',compact(['pageTitle','requests','invoices','vehicles']));
    }

    public function getPurchaseInvoiceServices(Request $request)
    {
        if(!$request->ajax()){
            abort(404);
        }

        $status     = 0;
        $message    = '';

        $validator = Validator::make($request->all(), [
            'invoice_id' => 'required|integer|exists:purchase_invoices,id'
        ]);
        if($validator->fails()){
            $message    = 'Invalid Input Data';
            $errors     = $validator->errors();
            return response()->json(compact(['status','message','errors']));
        }

        $purchaseInvoice = PurchaseInvoice::findOrFail($request->invoice_id);
        $serviceItems    = $purchaseInvoice->services()->with('unit')->get();
        if(count($serviceItems)){
            $status  = 1;
            $message = 'Data has been retrieved successfully';
        }else{
            $message = 'Data has not been found';
        }
        return response()->json(compact(['status','message','serviceItems']));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('vms::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('vms::edit');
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
    public function destroy($id)
    {
        //
    }
}
