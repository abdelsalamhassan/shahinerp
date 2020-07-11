<?php

namespace Modules\Vms\Http\Controllers;

use function date;
use function dd;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Modules\Vms\Entities\PurchaseInvoice;
use Modules\Vms\Entities\StoreItem;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleDriver;
use Modules\Vms\Entities\VehicleMaintenanceJobOrder;

class VehicleMaintenanceJobOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
//        if(!Auth::user()->hasPermission('Vehicle Maintenance Cards','Read') && !Auth::user()->hasPermission('Vehicle Maintenance Cards','Create')){
//            abort(403);
//        }
        $cards      = VehicleMaintenanceJobOrder::with(['vehicle','driver','user'])->latest()->get();//(['supplier', 'user'])->get();
        $vehicles   = Vehicle::where('is_external_vehicle','=',false)->where('vehicle_ownership_status_id','!=',3)->latest()->get();
        $drivers    = VehicleDriver::all();
//        $suppliers = KitchenSupplier::all();
        $pageTitle = 'أوامر العمل';

        return view('vms::JobOrders.index', compact(['pageTitle', 'cards', 'vehicles', 'drivers']));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
//        if(!Auth::user()->hasPermission('Vehicle Maintenance Cards','Create')){
//            abort(403);
//        }
        $request->validate([
            'vehicle_id'            => 'required|integer|exists:vehicles,id',
            'km_reading'            => 'required|integer|min:1',
            'driver_id'             => 'required|integer|exists:vehicle_drivers,id',
            'job_order_attachment'  => 'nullable|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:1024',
            'job_order_notes'       => 'string|nullable'
        ]);
        $vehicleOpenCard = VehicleMaintenanceJobOrder::where([
            'is_closed' => false,
            'vehicle_id'=>$request->vehicle_id/*,
            'driver_id' =>$request->driver_id*/
        ])->get();
        if(count($vehicleOpenCard)){
            return back()->withErrors(['error_msg'=>'المركبة لديها أمر عمل مفتوح']);
        }
        $cardCode = 'JO-'.str_pad(1+VehicleMaintenanceJobOrder::withTrashed()->where('job_order_date','like', date('Y-m').'-%')->count(),4,'0',STR_PAD_LEFT).'-'.date('m').'-'.date('y');
        $card = new VehicleMaintenanceJobOrder([
            'job_order_number'  => $cardCode,
            'job_order_date'    => date('Y-m-d'),
            'vehicle_id'        => $request->vehicle_id,
            'km_reading'        => $request->km_reading,
            'driver_id'         => $request->driver_id,
            'job_order_notes'   => $request->card_notes,
            'added_by'          => Auth::user()->id
        ]);
        if($request->hasFile('job_order_attachment')){
            $filePath = $request->file('job_order_attachment')->store('public/vehicle_job_orders');
            if($filePath){
                $card->card_attachment = $filePath;
            }else{
                return back()->withErrors(['error_msg'=>'فشلت عملية إضافة المرفق']);
            }
        }
        if($card->save()){
            return redirect(config('app.url').'/vms/JobOrders/'.$card->id)->with('success_msg','تم إنشاء أمر العمل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية إنشاء أمر العمل']);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show(VehicleMaintenanceJobOrder $card)
    {
        $pageTitle = 'تفاصيل أمر العمل';
        $storeItems          = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit','user'])->latest()->get();
        $itemsFreeQuantities = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit'])->get();
        $vehicles            = Collection::make([$card->vehicle]);
        $invoices            = PurchaseInvoice::whereHas('services',function($query) use ($card){
            $query->where('vehicle_id','=',$card->vehicle_id);
        })->with('supplier')->where('is_finance_approved','=',1)->latest()->get();
        $issued_for_type     = 'JobOrder';
        $storeIssues         = $card->issues()->with(['storeItem','issued_for','user'])->latest()->get();
        $itemsReservations   = StoreItem::whereHas('itemQuantities',function ($query) use ($card){
            $query->where('vehicle_id', '=', $card->vehicle_id);
            $query->where('available_quantity', '>', 0);
        })->with(['itemType.itemClassification','itemTrademark','itemUnit','itemReservedQuantities'])->get();
        $card->load(['vehicle.vehicleType','vehicle.vehicleModel','vehicle.serviceLocation','driver','user']);
        $maintenanceServices = $card->externalMaintenanceServices()->with(['purchaseInvoiceService.invoice.supplier','purchaseInvoiceService.unit','is_for','user'])->latest()->get();
//        dd(compact(['pageTitle','card','itemsFreeQuantities','itemsReservations','storeItems','vehicles','issued_for_type','storeIssues','invoices']));
        return view('vms::JobOrders.show', compact(['pageTitle','card','itemsFreeQuantities','itemsReservations','storeItems','vehicles','issued_for_type','storeIssues','invoices','maintenanceServices']));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(VehicleMaintenanceJobOrder $card)
    {
        $pageTitle = 'تعديل أمر العمل';
        $vehicles   = Vehicle::where('is_external_vehicle','=',false)->where('vehicle_ownership_status_id','!=',3)->latest()->get();
        $drivers    = VehicleDriver::all();
        $card->load(['vehicle.vehicleType','vehicle.vehicleModel','vehicle.serviceLocation','driver','user']);
        return view('vms::JobOrders.edit', compact(['pageTitle', 'card', 'vehicles', 'drivers']));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, VehicleMaintenanceJobOrder $card)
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
