<?php

namespace Modules\Vms\Http\Controllers;

use function dd;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use function intval;
use Modules\Vms\Entities\PurchaseInvoice;
use Modules\Vms\Entities\PurchaseInvoiceService;
use Modules\Vms\Entities\PurchaseRequest;
use Modules\Vms\Entities\PurchaseRequestService;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleMaintenanceService;
use Modules\Management\Entities\User;
use Modules\Vms\Entities\VehicleMaintenanceJobOrder;
use Yajra\DataTables\Facades\DataTables;

class VehicleMaintenanceServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('External Maintenance','Read') && !Auth::user()->hasPermission('External Maintenance','Create')){
            abort(403);
        }
        $invoices            = PurchaseInvoice::has('services')->with('supplier')->where('is_saved','=',1)->latest()->get();
        $requests            = PurchaseRequest::where('is_approved','=','1')->latest()->get();
        $vehicles            = Vehicle::where('is_external_vehicle','=',false)->where('vehicle_ownership_status_id','!=',3)->latest()->get();
        $maintenanceServices = VehicleMaintenanceService::with(['purchaseInvoiceService.invoice.supplier','purchaseRequest','purchaseInvoiceService.invoice','purchaseInvoiceService.unit','is_for','user'])->latest()->select('vehicle_maintenance_services.*');
        $pageTitle           = __('vms::vehicle.ext_maintenance');
        $lang                = app()->getLocale();

        // dd(VehicleMaintenanceService::first()->is_for);
        if(request()->ajax()){
            return DataTables::of($maintenanceServices)
            ->filterColumn('is_for.plate_number', function($query, $keyword) {
                $query->whereHasMorph(
                    'is_for',
                    [Vehicle::class, VehicleMaintenanceJobOrder::class],
                    function (Builder $q, string $type) use($keyword){
                        if($type===Vehicle::class){
                            $q->where('vehicle_plate_char_ar','Like',"%$keyword%")
                            ->orWhere('vehicle_plate_no_ar','Like',"%$keyword%")
                            ->orWhere('vehicle_plate_char_en','Like',"%$keyword%")
                            ->orWhere('vehicle_plate_no_en','Like',"%$keyword%");
                        }else if($type===VehicleMaintenanceJobOrder::class){
                            $q->whereHas('vehicle',function($qq)use($keyword){
                                $qq->where('vehicle_plate_char_ar','Like',"%$keyword%")
                                ->orWhere('vehicle_plate_no_ar','Like',"%$keyword%")
                                ->orWhere('vehicle_plate_char_en','Like',"%$keyword%")
                                ->orWhere('vehicle_plate_no_en','Like',"%$keyword%");
                            });
                        }
                    }
                );
              })
            /* ->orderColumn('purchaseInvoiceService.service_description', function ($query, $order) {
                $query->orderBy('purchase_invoice_services.service_description',$order);
              })  */
            // ->orderColumn('purchaseRequest.request_number', function ($query, $order) {
            //     $query->orderBy('purchase_requests.request_number',$order);
            //   })
            /* ->orderColumn('purchaseInvoiceService.invoice.supplier.supplier_name_ar', function ($query, $order) {
                $query->orderBy('store_suppliers.supplier_name_ar',$order);
              }) */
            
            ->addColumn('tbl_options' , function ($maintenanceService){
                    if($maintenanceService->service_attachment){
                        return 
                            '<a href="'.url('/vms/ExternalMaintenance').'/'.$maintenanceService->id.'/download" target="_blank">
                                <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                <i class="fa fa-download"></i>
                                </button>
                            </a>';
                    }elseif($maintenanceService->purchaseInvoiceService->invoice){
                        return '<a href="'.url('/vms/PurchaseInvoices').'/'.$maintenanceService->purchaseInvoiceService->invoice->id.'/download" target="_blank">
                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                        <i class="fa fa-download"></i>
                                    </button>
                                </a>';
                    }else{
                        return  '<button class="btn btn-default btn-icon-anim btn-square btn-xsm" onclick="uploadAttachment('.$maintenanceService->id.')">
                                    <i class="fa fa-upload"></i>
                                </button>';
                    }
                    
                })
            ->editColumn('purchase_request.request_number' , function($maintenanceService){
                    if($maintenanceService->purchaseRequester){
                        
                        return $maintenanceService->purchaseRequest->request_number;
                    }else{
                        return '--' ;
                    }
                })
            ->editColumn('is_for.plate_number' , function($maintenanceService){
                    if($maintenanceService->is_for){
                        if($maintenanceService->is_for->plate_number){
                            return $maintenanceService->is_for->plate_number;
                        }elseif($maintenanceService->is_for->job_order_number){
                            return $maintenanceService->is_for->vehicle->plate_number .'<br/>'. $maintenanceService->is_for->job_order_number ;
                        }
                       
                    }else{
                        return __('vms::vehicle.workshop') ;
                    }
                })
            ->rawColumns(['tbl_options'])
            ->addIndexColumn()
            ->make(true);
        }
        return view('vms::vMaintenance.index',compact(['pageTitle','requests','invoices','vehicles','maintenanceServices' , 'lang']));
    }

    public function getPurchaseInvoiceServices(Request $request)
    {
        if(!Auth::user()->hasPermission('External Maintenance','Read')){
            abort(403);
        }
        if(!$request->ajax()){
            abort(404);
        }

        $status     = 0;
        $message    = '';

        $validator = Validator::make($request->all(), [
            'invoice_id' => 'required|integer|exists:purchase_invoices,id',
            'vehicle_id' => 'required|integer|exists:vehicles,id'
        ]);
        if($validator->fails()){
            $message    = 'Invalid Input Data';
            $errors     = $validator->errors();
            return response()->json(compact(['status','message','errors']));
        }

        $purchaseInvoice = PurchaseInvoice::findOrFail($request->invoice_id);
        $serviceItems    = $purchaseInvoice->services()->/*where('vehicle_id','=',$request->vehicle_id)->*/with('unit')->get();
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
    /*public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('External Maintenance','Create')){
            abort(403);
        }
        $request->validate([
            'purchase_request_id'   => 'required|integer|exists:purchase_requests,id',
            'purchase_invoice_id'   => 'required|integer|exists:purchase_invoices,id',
            'invoice_service_id'    => 'required|integer|exists:purchase_invoice_services,id',
            'vehicle_id'            => 'nullable|integer|exists:vehicles,id',
            'quantity'              => 'required|integer|min:1',
            'service_attachment'    => 'sometimes|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480',
            'service_notes'         => 'string|nullable'
//            'purchase_requester_id' => 'required|integer|exists:store_purchase_requesters,id',
//            'supplier_id'           => 'required|integer|exists:store_suppliers,id',
        ]);
        $purchaseInvoiceServiceItem = PurchaseInvoiceService::where([
            'id'        => $request->invoice_service_id,
            'invoice_id'=> $request->purchase_invoice_id,
        ])->first();
        if(!$purchaseInvoiceServiceItem){
            return back()->withErrors(['error_msg'=>'العنصر غير موجود فى فاتورة الشراء المختارة'])->withInput($request->input());
        }
        $purchaseRequestServiceItem = PurchaseRequestService::where([
            'request_id'            => $request->purchase_request_id,
            'service_description'   => $purchaseInvoiceServiceItem->service_description,
        ])->first();
        if(!$purchaseRequestServiceItem){
            return back()->withErrors(['error_msg'=>'العنصر غير موجود فى طلب الشراء المختار'])->withInput($request->input());
        }

        $prevServiceQuantity = intval(VehicleMaintenanceService::where('invoice_service_id' ,'=' ,$request->invoice_service_id)->sum('quantity'));
        if($purchaseInvoiceServiceItem->quantity < ($prevServiceQuantity + $request->quantity)){
            return back()->withErrors(['error_msg'=>'مجموع الكمية المدخلة من العنصر أعلى من الكمية الموجودة على الفاتورة'])->withInput($request->input());
        }

        $filePath = null;

        if($request->hasFile('service_attachment')){
            $filePath = $request->file('service_attachment')->store('public/maintenance_services_attchments');
            if(!$filePath){
                return back()->withErrors(['error_msg'=>'فشلت عملية إضافة المرفق']);
            }
        }
        $maintenanceService = new VehicleMaintenanceService([
            'purchase_request_id'   => $request->purchase_request_id,
            'invoice_service_id'    => $request->invoice_service_id,
            'vehicle_id'            => $request->vehicle_id,
            'quantity'              => $request->quantity,
            'unit_price'            => $purchaseInvoiceServiceItem->unit_price,
            'total_price'           => $request->quantity*$purchaseInvoiceServiceItem->unit_price,
            'service_attachment'    => $filePath,
            'service_notes'         => $request->service_notes,
            'added_by'              => Auth::user()->id
        ]);

        if($maintenanceService->save()){
            return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة']);
        }

    }*/


    public function update(Request $request)
    {
        if(!Auth::user()->hasPermission('External Maintenance','Update')){
            abort(403);
        }
        $request->validate([
            'purchase_invoice_id'   => 'required|integer|exists:purchase_invoices,id',
            'invoice_service_id'    => 'required|integer|exists:purchase_invoice_services,id',
            'job_order_id'          => 'required|integer|exists:vehicle_maintenance_job_orders,id',
            'service_vehicle_id'    => 'Required|integer|exists:vehicles,id',
            'service_attachment'    => 'sometimes|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480',
            'service_notes'         => 'string|nullable'
        ]);

        $serviceItems    = VehicleMaintenanceService::whereHas('purchaseInvoiceService',function($query) use ($request){
            $query->where('invoice_id'  , '=' , $request->purchase_invoice_id)
            ->where('id' , '=' , $request->invoice_service_id)
            ->where('vehicle_id' , '=' , $request->service_vehicle_id);
        })->where('is_for_id' , '=' , $request->service_vehicle_id)->where('is_for_type','=','Vehicle')->get();
//        dd($serviceItems);
        if(count($serviceItems) != 1){
            //return back()->withErrors(['error_msg'=>'لا يمكن إيجاد خدمة الصيانة الخارجية']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'لا يمكن إيجاد خدمة الصيانة الخارجية',
                ],500);
        }

        $serviceItem = $serviceItems[0];
        if($request->hasFile('service_attachment')){
            $filePath = $request->file('service_attachment')->store('public/maintenance_services_attchments');
            if($filePath){
                $serviceItem->service_attachment = $filePath;
            }else{
                //return back()->withErrors(['error_msg'=>'فشلت عملية إضافة المرفق']);
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => 'فشلت عملية إضافة المرفق',
                    ],500);
            }
        }
        $serviceItem->is_for_id     = $request->job_order_id;
        $serviceItem->is_for_type   = 'JobOrder';
        $serviceItem->service_notes = $request->service_notes;

        if($serviceItem->save()){
            //return back()->with('success_msg','تمت عملية تعديل الخدمة بنجاح');
            return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   => __('vms::vehicle.Record has been updated successfully'),

            ],200);
        }else{
           // return back()->withErrors(['error_msg'=>'فشلت عملية تعديل الخدمة']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'لا يمكن إيجاد خدمة الصيانة الخارجية',
                ],500);
        }
    }

    public function downloadMaintenanceServiceAttachment(VehicleMaintenanceService $maintenanceService)
    {
        if(!Auth::user()->hasPermission('External Maintenance','Read')){
            abort(403);
        }
        return Storage::download($maintenanceService->service_attachment);
    }

    public function uploadMaintenanceServiceAttachment(Request $request, VehicleMaintenanceService $maintenanceService){
        if(!Auth::user()->hasPermission('External Maintenance','Update')){
            abort(403);
        }
        $request->validate([
            'add_service_attachment' => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480'
        ]);

        if($maintenanceService->service_attachment){
            return back()->withErrors(['error_msg'=>'تم رفع المرفق سابقا']);
        }

        $filePath = $request->file('add_service_attachment')->store('public/maintenance_services_attchments');
        if(!$filePath){
            return back()->withErrors(['error_msg'=>'فشلت عملية رفع الملف المرفق']);
        }

        $maintenanceService->service_attachment = $filePath;
        if($maintenanceService->save()){
            return back()->with('success_msg','تمت عملية إرفاق الملف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية إضافة المرفق']);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    /*public function destroy(VehicleMaintenanceService $maintenanceService)
    {
        if(!Auth::user()->hasPermission('External Maintenance','Delete')){
            abort(403);
        }
        if($maintenanceService->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }*/
}