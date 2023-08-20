<?php

namespace Modules\Vms\Http\Controllers;

use function back;
use function count;
use function doubleval;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Modules\Vms\Entities\PurchaseInvoice;
use Modules\Vms\Entities\PurchaseInvoiceItem;
use Modules\Vms\Entities\PurchaseInvoiceService;
use Modules\Vms\Entities\PurchaseRequest;
use Modules\Vms\Entities\PurchaseRequestItem;
use Modules\Vms\Entities\PurchaseRequestService;
use Modules\Vms\Entities\StoreItem;
use Modules\Vms\Entities\StoreItemClassification;
use Modules\Vms\Entities\StoreItemEntry;
use Modules\Vms\Entities\StoreItemQuantity;
use Modules\Vms\Entities\StoreItemType;
use Modules\Vms\Entities\StoreItemUnit;
use Modules\Vms\Entities\StorePurchaseRequester;
use Modules\Vms\Entities\StoreSupplier;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleMaintenanceService;
use Modules\Vms\Http\Requests\PurchaseInvoiceItemRequest;
use Modules\Vms\Http\Requests\PurchaseInvoiceRequest;
use Modules\Vms\Http\Requests\PurchaseInvoiceServiceRequest;
use function redirect;
use function round;
use Yajra\DataTables\DataTables;

class PurchaseInvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index(Request $request)
    {
        if(!Auth::user()->hasPermission('Purchase Invoices','Read') && !Auth::user()->hasPermission('Purchase Invoices','Create')){
            abort(403);
        }
        $purchaseInvoices   = PurchaseInvoice::with(['supplier','user'])->orderByDesc('invoice_date');
        $suppliers          = StoreSupplier::all();
        $pageTitle          = 'فواتير المشتريات';
        if($request->ajax()){
            return DataTables::of($purchaseInvoices)
                ->filterColumn('supplier.supplier_name', function($query, $keyword) {
                    $query->whereHas('supplier',function($q)use($keyword){
                        if(app()->getLocale() == 'en'){
                            $q->where('supplier_name_en','like',"%{$keyword}%");
                        }else{
                            $q->where('supplier_name_ar','like',"%{$keyword}%");
                        }
                    });
                })
                ->addColumn('options',function ($invoice){
                    $options='
                        <a href="'.url('vms/PurchaseInvoices/'.$invoice->id).'"
                            target="_blank">
                             <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                 <i class="fa fa-folder-open"></i>
                             </button>
                        </a>';
                        $options.='
                                     <a href="'.url('vms/PurchaseInvoices/'.$invoice->id.'/download').'">
                                         <button class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                              <i class="fa fa-download"></i>
                                        </button>
                                     </a>';
                        $options.='
                                    <a href="'.url('vms/PurchaseInvoices/'.$invoice->id.'/edit').'" class="edit_invoice_btn">
                                       <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                          <i class="fa fa-pencil"></i>
                                       </button>
                                       </a>
                                      ' . '
                                    <form class="inline-block frm_del_vClassification"   method="post"
                                          action="' . url('vms/PurchaseInvoices/'.$invoice->id) . '" >'
                                        . csrf_field()
                                        . method_field('delete') . '
                                    <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                     <i class="fa fa-trash"></i>
                                    </button>
                                    </form>';
                    return $options;
                })
                ->editColumn('is_saved', function($invoice){
                    if(!$invoice->is_saved):
                     return "<span class='label label-default font-15 bold'>".__('vms::vehicle.under_construction')."</span>";
                    elseif($invoice->is_finance_approved === null):
                    return "<span class='label label-primary font-15 bold'>".__('vms::vehicle.inv_wait_fin_mng')."</span>";
                    elseif(!$invoice->is_finance_approved):
                    return "<span class='label label-danger font-15 bold'>".__('vms::vehicle.inv_fin_mng_rej')."</span>";
                    elseif($invoice->is_finance_approved):
                    return "<span class='label label-success font-15 bold'>".__('vms::vehicle.inv_fin_mng_aprv')."</span>";
                    endif;

                   // return $lang == 'en' ? $row->vehicle->vehicle_plate_char_en : $row->vehicle->vehicle_plate_char_ar;
                })
                ->rawColumns(['options','is_saved',])
                ->addIndexColumn()
                ->make(true);
        }
        return view('vms::invoice.index',compact(['pageTitle','purchaseInvoices','suppliers']));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(PurchaseInvoiceRequest $request)
    {
        if(!Auth::user()->hasPermission('Purchase Invoices','Create')){
            abort(403);
        }
//        $request->validate([
//            'invoice_number'        => 'required|string',
//            'invoice_date'          => 'required|date|before:tomorrow',
//            'supplier_id'           => 'required|integer|exists:store_suppliers,id',
//            'invoice_attachment'    => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480',
//            'invoice_notes'         => 'string|nullable'
//        ]);

        $invoice_exists = PurchaseInvoice::where([
            'invoice_number' => $request->invoice_number,
            'supplier_id'   => $request->supplier_id
        ])->get();
        if(count($invoice_exists)){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['تمت إضافة هذة الفاتورة مسبقا'],
                'message'   => __('vms::vehicle.this_invoice_has_been_added_before'),
            ],500);
           // return back()->withErrors(['error_msg'=>'تمت إضافة هذة الفاتورة مسبقا']);
        }
        $filePath = $request->file('invoice_attachment')->store('public/invoice_attchments');
        if($filePath){
            $purchaseInvoice = new PurchaseInvoice([
                'invoice_number'        => $request->invoice_number,
                'invoice_date'          => $request->invoice_date,
                'supplier_id'           => $request->supplier_id,
                'invoice_attachment'    => $filePath,
                'invoice_notes'         => $request->invoice_notes,
                'added_by'              => Auth::user()->id
            ]);

            if($purchaseInvoice->save()){
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('vms::vehicle.added_successfully'),
                ],200);
               // return redirect(url('/vms/PurchaseInvoices/'.$purchaseInvoice->id))->with('success_msg','تمت عملية إضافة الفاتورة بنجاح');
            }else{
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => __('vms::vehicle.add_failed'),
                ],500);
              //  return back()->withErrors(['error_msg'=>'فشلت عملية إضافة الفاتورة']);
            }
        }else{
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => __('Failed To Upload File'),
            ],500);
           // return back()->withErrors(['error_msg'=>'فشلت عملية إضافة المرفق']);
        }
    }

    public function addPurchaseInvoiceItem(PurchaseInvoiceItemRequest $request,PurchaseInvoice $purchaseInvoice)
    {
        if(!Auth::user()->hasPermission('Purchase Invoices','Update')){
            abort(403);
        }
//        $request->validate([
//            'store_item_id'             => 'required|integer|exists:store_items,id',
//            'purchase_requester_id'     => 'nullable|integer|exists:store_purchase_requesters,id',
//            'purchase_request_id'       => 'nullable|integer|exists:purchase_requests,id',//required
//            'vehicle_id'                => 'nullable|integer|exists:vehicles,id',
//            'quantity'                  => 'required|numeric|min:0.01',
//            'unit_price_without_vat'    => 'required|numeric|min:0.01',
//            'vat_percentage'            => 'required|numeric|min:0',
//            'unit_price_vat_amount'     => [
//                'required',
//                'numeric',
//                'required_with:vat_percentage,unit_price_without_vat',
//               /* function ($attribute, $value, $fail) use ($request) {
//                    if ($value != round($request->unit_price_without_vat*$request->vat_percentage/100.00,4)) {
//                        $fail($attribute.' is not correct');
//                    }
//                }*/
//            ],
//            'unit_price'                => [
//                'required',
//                'numeric',
//                'min:0.01',
//                'required_with:unit_price_without_vat,unit_price_vat_amount',
//                /*function ($attribute, $value, $fail) use ($request) {
//                    if ($value != round($request->unit_price_without_vat+$request->unit_price_vat_amount,4)) {
//                        $fail($attribute.' is not correct');
//                    }
//                }*/
//            ],
//            'total_price_without_vat'   => [
//                'required',
//                'numeric',
//                'required_with:quantity,unit_price_without_vat',
//                /*function ($attribute, $value, $fail) use ($request) {
//                    if ($value != round($request->quantity*$request->unit_price_without_vat,4)) {
//                        $fail($attribute.' is not correct');
//                    }
//                }*/
//            ],
//            'total_price'               => [
//                'required',
//                'numeric',
//                'required_with:quantity,unit_price',
//                /*function ($attribute, $value, $fail) use ($request) {
//                    if ($value != round($request->quantity*$request->unit_price,4)) {
//                        $fail($attribute.' is not correct');
//                    }
//                }*/
//            ],
//            'item_notes'                => 'string|nullable'
//        ]);

        if($request->purchase_request_id){
            $purchaseItemExists = PurchaseRequestItem::where('store_item_id','=',$request->store_item_id)->where('vehicle_id','=',$request->vehicle_id)->get();
            if(!count($purchaseItemExists)){
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['الصنف غير موجود بطلب الشراء المختار'],
                    'message'   => __('vms::vehicle.item_not_found'),
                ],404);
               // return back()->withErrors(['error_msg'=>'الصنف غير موجود بطلب الشراء المختار'])->withInput($request->input());
            }
        }
        $item_exists = $purchaseInvoice->items()
            ->where('store_item_id','=',$request->store_item_id)
            ->where('vehicle_id','=',$request->vehicle_id)
            ->get();

        if(count($item_exists)){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['تمت إضافة الصنف مسبقا للفاتورة'],
                'message'   => __('vms::vehicle.this_item_has_been_added_before_to_invoice'),
            ],500);
           // return back()->withErrors(['error_msg'=>'تمت إضافة الصنف مسبقا للفاتورة'])->withInput($request->input());
        }
        if($purchaseInvoice->total_discount > 0){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فضلا إزالة الخصم قبل إضافة الصنف'],
                'message'   => __('vms::vehicle.please_remove_discount_before_adding_item'),
            ],500);
            //return back()->withErrors(['error_msg'=>'فضلا إزالة الخصم قبل إضافة الصنف'])->withInput($request->input());
        }
//        $item_store_quantity = intval(StoreItem::find($request->store_item_id)->itemQuantities()->sum('available_quantity'));
        $item = new PurchaseInvoiceItem([
            'invoice_id'                => $purchaseInvoice->id,
            'store_item_id'             => $request->store_item_id,
            'purchase_requester_id'     => $request->purchase_requester_id,
            'purchase_request_id'       => $request->purchase_request_id,
            'vehicle_id'                => $request->vehicle_id,
            'quantity'                  => $request->quantity,
            'unit_price_without_vat'    => $request->unit_price_without_vat,
            'vat_percentage'            => $request->vat_percentage,
            'unit_price_vat_amount'     => round($request->unit_price_without_vat*$request->vat_percentage/100.00,4),
            'unit_price'                => round($request->unit_price_without_vat + round($request->unit_price_without_vat*$request->vat_percentage/100.00,4),4),
            'total_price_without_vat'   => round($request->quantity*$request->unit_price_without_vat,4),
            'total_price'               => round($request->quantity*round($request->unit_price_without_vat + round($request->unit_price_without_vat*$request->vat_percentage/100.00,4),4),4),
            'item_notes'                => $request->item_notes,
            'added_by'                  => Auth::user()->id
        ]);

        $purchaseInvoice->total_amount_without_vat  =  $purchaseInvoice->total_amount_without_vat + round($request->quantity*$request->unit_price_without_vat,4);
        $purchaseInvoice->total_amount              =  $purchaseInvoice->total_amount + round($request->quantity*round($request->unit_price_without_vat + round($request->unit_price_without_vat*$request->vat_percentage/100.00,4),4),4);
        $purchaseInvoice->vat_amount                =  $purchaseInvoice->total_amount - $purchaseInvoice->total_amount_without_vat;
        $purchaseInvoice->vat_percentage            =  ($purchaseInvoice->total_amount_without_vat > 0 )?round($purchaseInvoice->vat_amount / $purchaseInvoice->total_amount_without_vat * 100.00,4):0;

        try{
            DB::beginTransaction();
            $item->save();
            $purchaseInvoice->save();
            DB::commit();

            return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   => __('vms::vehicle.added_successfully'),
            ],200);
            //return back()->with('success_msg','تمت عملية إضافة الصنف بنجاح');
        }catch (Exception $e){
            DB::rollBack();
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => __('vms::vehicle.add_failed'),
            ],500);
           // return back()->withErrors(['error_msg'=>'فشلت عملية إضافة الصنف'])->withInput($request->input());
        }
    }

    public function addPurchaseInvoiceService(PurchaseInvoiceServiceRequest $request,PurchaseInvoice $purchaseInvoice)
    {
        if(!Auth::user()->hasPermission('Purchase Invoices','Update')){
            abort(403);
        }
//        $request->validate([
//            'service_description'       => 'required|string',
//            'unit_id'                   => 'required|integer|exists:store_item_units,id',
//            'purchase_requester_id'     => 'nullable|integer|exists:store_purchase_requesters,id',
//            'purchase_request_id'       => 'nullable|integer|exists:purchase_requests,id',//required
//            'vehicle_id'                => 'nullable|integer|exists:vehicles,id',
//            'quantity'                  => 'required|integer|min:1',
//            'unit_price_without_vat'    => 'required|numeric|min:0.01',
//            'vat_percentage'            => 'required|numeric|min:0',
//            'unit_price_vat_amount'     => [
//                'required',
//                'numeric',
//                'required_with:vat_percentage,unit_price_without_vat',
//                function ($attribute, $value, $fail) use ($request) {
//                    if ($value != round($request->unit_price_without_vat*$request->vat_percentage/100.00,4)) {
//                        $fail($attribute.' is not correct');
//                    }
//                }
//            ],
//            'unit_price'                => [
//                'required',
//                'numeric',
//                'min:0.01',
//                'required_with:unit_price_without_vat,unit_price_vat_amount',
//                function ($attribute, $value, $fail) use ($request) {
//                    if ($value != round($request->unit_price_without_vat+$request->unit_price_vat_amount,4)) {
//                        $fail($attribute.' is not correct');
//                    }
//                }
//            ],
//            'total_price_without_vat'   => [
//                'required',
//                'numeric',
//                'required_with:quantity,unit_price_without_vat',
//                function ($attribute, $value, $fail) use ($request) {
//                    if ($value != round($request->quantity*$request->unit_price_without_vat,4)) {
//                        $fail($attribute.' is not correct');
//                    }
//                }
//            ],
//            'total_price'               => [
//                'required',
//                'numeric',
//                'required_with:quantity,unit_price',
//                function ($attribute, $value, $fail) use ($request) {
//                    if ($value != round($request->quantity*$request->unit_price,4)) {
//                        $fail($attribute.' is not correct');
//                    }
//                }
//            ],
//            'service_notes'             => 'string|nullable'
//        ]);

        if($request->purchase_request_id){
            $purchaseServiceExists = PurchaseRequestService::where('service_description','=',$request->service_description)->where('vehicle_id','=',$request->vehicle_id)->get();
            if(!count($purchaseServiceExists)){
                return response()->json([
                    'success'   => false,
                    'status'    => 404,
                    'errors'    => ['الخدمة غير موجود'],
                    'message'   => __('الخدمة غير موجود بطلب الشراء المختار'),
                ],404);
              //  return back()->withErrors(['error_msg'=>'الصنف غير موجود بطلب الشراء المختار'])->withInput($request->input());
            }
        }
        $item_exists = $purchaseInvoice->services()
            ->where('service_description','=',$request->service_description)
            ->where('vehicle_id','=',$request->vehicle_id)
            ->get();

        if(count($item_exists)){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['تمت إضافة هذة الخدمة مسبقا للفاتورة'],
                'message'   => __('vms::vehicle.service_added_before'),
            ],500);
           // return back()->withErrors(['error_msg'=>'تمت إضافة الخدمة مسبقا للفاتورة'])->withInput($request->input());
        }

        if($purchaseInvoice->total_discount > 0){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فضلا إزالة الخصم قبل إضافة الخدمة'],
                'message'   => __('vms::vehicle.please_remove_discount_before_adding_service'),
            ],500);
           // return back()->withErrors(['error_msg'=>'فضلا إزالة الخصم قبل إضافة الخدمة'])->withInput($request->input());
        }

        $service = new PurchaseInvoiceService([
            'invoice_id'                => $purchaseInvoice->id,
            'purchase_requester_id'     => $request->purchase_requester_id,
            'purchase_request_id'       => $request->purchase_request_id,
            'vehicle_id'                => $request->vehicle_id,
            'service_description'       => $request->service_description,
            'unit_id'                   => $request->unit_id,
            'quantity'                  => $request->quantity,
            'unit_price_without_vat'    => $request->unit_price_without_vat,
            'vat_percentage'            => $request->vat_percentage,
            'unit_price_vat_amount'     => $request->unit_price_vat_amount,
            'unit_price'                => $request->unit_price,
            'total_price_without_vat'   => $request->total_price_without_vat,
            'total_price'               => $request->total_price,
            'service_notes'             => $request->service_notes,
            'added_by'                  => Auth::user()->id
        ]);

        $purchaseInvoice->total_amount_without_vat  =  $purchaseInvoice->total_amount_without_vat + $request->total_price_without_vat;
        $purchaseInvoice->total_amount              =  $purchaseInvoice->total_amount + $request->total_price;
        $purchaseInvoice->vat_amount                =  $purchaseInvoice->total_amount - $purchaseInvoice->total_amount_without_vat;
        $purchaseInvoice->vat_percentage            =  ($purchaseInvoice->total_amount_without_vat > 0 )?round($purchaseInvoice->vat_amount / $purchaseInvoice->total_amount_without_vat * 100.00,4):0;

        try{
            DB::beginTransaction();
            $service->save();
            $purchaseInvoice->save();
            DB::commit();

            return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   => __('vms::vehicle.added_successfully'),
            ],200);
            //return back()->with('success_msg','تمت عملية إضافة الخدمة بنجاح');
        }catch (Exception $e){
            DB::rollBack();
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => __('vms::vehicle.add_failed'),
            ],500);
           // return back()->withErrors(['error_msg'=>'فشلت عملية إضافة الخدمة'])->withInput($request->input());
        }
    }

    public function savePurchaseInvoice(Request $request,PurchaseInvoice $purchaseInvoice)
    {
        if(!Auth::user()->hasPermission('Purchase Invoices','Update')){
            abort(403);
        }
        $request->validate([
            'invoice_notes' => 'string|nullable'
        ]);
        if(count($purchaseInvoice->items) < 1 && count($purchaseInvoice->services) < 1){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => __('لم تتم إضافة أى أصناف أو خدمات للفاتورة'),
            ],500);
           // return back()->withErrors(['error_msg'=>'لم تتم إضافة أى أصناف أو خدمات للفاتورة']);
        }
        if(Auth::user()->id == $purchaseInvoice->user->id){
            if($purchaseInvoice->is_saved){
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => [],
                    'message'   => __('تم حفظ الفاتورة مسبقا'),
                ],500);
                //return back()->withErrors(['error_msg'=>'تم حفظ الفاتورة مسبقا']);
            }
            $purchaseInvoice->is_saved = true;
            $purchaseInvoice->is_finance_approved = null;
            $purchaseInvoice->saved_by = Auth::user()->id;
            $purchaseInvoice->saved_at = date('Y-m-d H:i:s');
            $purchaseInvoice->invoice_notes = $request->invoice_notes;

            if($purchaseInvoice->save()){
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('vms::vehicle.saved_successfully'),
                ],200);
               // return back()->with('success_msg','تمت عملية حفظ الفاتورة بنجاح');
            }else{
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الحفظ'],
                    'message'   => __('vms::vehicle.save_failed'),
                ],500);
               // return back()->withErrors(['error_msg'=>'فشلت عملية حفظ الفاتورة']);
            }
        }else{
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['الفاتورة غير خاصة بك'],
                'message'   => __('vms::vehicle.purchaseInvoice_does_not_belongs_to_you'),
            ],500);
           // return back()->withErrors(['error_msg'=>'الفاتورة غير خاصة بك']);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return JsonResponse
     */
    public function show(Request $request,PurchaseInvoice $purchaseInvoice)
    {
        if(!Auth::user()->hasPermission('Purchase Invoices','Read')){
            abort(403);
        }
        $pageTitle      = 'محتويات فاتورة المشتريات';
        $itemTypes      = StoreItemType::all();
        $storeItems     = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit'])->get();
        $requesters     = StorePurchaseRequester::latest()->get();
        $requests       = PurchaseRequest::where('is_approved','=','1')->latest()->get();
        $vehicles       = Vehicle::where('is_external_vehicle','=',false)->where('vehicle_ownership_status_id','!=',3)->latest()->get();
        $units          = StoreItemUnit::all();
        $itemClassifications    = StoreItemClassification::all();
        $purchaseInvoice->load([
            'items.storeItem.itemType',
            'items.storeItem.itemTrademark',
            'items.storeItem.itemUnit',
            'items.purchaseRequest',
            'items.vehicle',
            'services.unit',
            'services.purchaseRequest',
            'services.vehicle'
        ]);
        if($request->ajax()){
            $table_id = $request->table_id;
            if ($table_id == "tbl_invoiceItem") {
                $items = $purchaseInvoice->items()->with([
                    'storeItem.itemType',
                    'storeItem.itemTrademark',
                    'storeItem.itemUnit',
                    'purchaseRequest',
                    'vehicle']);
                return DataTables::of($items)
                    ->addColumn('options', function ($item) use ($purchaseInvoice) {
                        if (!$purchaseInvoice->saved_by):
                            return $options = '
                                  <form class="inline-block frm_del_vClassification" method="post"
                                   action="' . route('PurchaseInvoice.deleteItem', $item->id) . '">'
                                . csrf_field()
                                . method_field('delete') . '
                                               <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                 <i class="fa fa-trash"></i>
                                               </button>
                                   </form>';
                        endif;
                    })
                    ->editColumn('store_item.item_trademark.trademark_name', function ($item) {
                        if ($item->storeItem->itemTrademark):
                            return $item->storeItem->itemTrademark->trademark_name;
                        endif;
                    })
                    ->editColumn('purchase_request.request_number', function ($item) {
                        if ($item->purchaseRequest):
                            return $item->purchaseRequest->request_number;
                        else:
                            return '--';
                        endif;
                    })
                    ->editColumn('vehicle.plate_number', function ($item) {
                        if ($item->vehicle):
                            return $item->vehicle->plate_number;
                        else:
                            return __('vms::vehicle.workshop');
                        endif;
                        // return $lang == 'en' ? $row->vehicle->vehicle_plate_char_en : $row->vehicle->vehicle_plate_char_ar;
                    })
                    ->rawColumns(['options','store_item.item_trademark.trademark_name','purchase_request.request_number','vehicle.plate_number'])
                    ->addIndexColumn()
                    ->make(true);
            }
            elseif($table_id == "tbl_invoiceService"){
                $services = $purchaseInvoice->services()->with([
                    'unit',
                    'purchaseRequest',
                    'vehicle','user']);
                return DataTables::of($services)
                    ->addColumn('options', function ($service) use ($purchaseInvoice) {
                        if (!$purchaseInvoice->saved_by):
                            return $options = '
                                  <form class="inline-block frm_del_vClassification" method="post"
                                   action="' . route('PurchaseInvoice.deleteService', $service->id) . '">'
                                . csrf_field()
                                . method_field('delete') . '
                                               <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                 <i class="fa fa-trash"></i>
                                               </button>
                                   </form>';
                        endif;
                    })
                    ->editColumn('purchase_request.request_number', function ($service) {
                        if ($service->purchaseRequest):
                            return $service->purchaseRequest->request_number;
                        else:
                            return '--';
                        endif;
                    })
                    ->editColumn('vehicle.plate_number', function ($service) {
                        if($service->vehicle):
                            return $service->vehicle->plate_number;
                        else:
                            return __('vms::vehicle.workshop');
                        endif;
                        // return $lang == 'en' ? $row->vehicle->vehicle_plate_char_en : $row->vehicle->vehicle_plate_char_ar;
                    })
                    ->rawColumns(['options','purchase_request.request_number','vehicle.plate_number'])
                    ->addIndexColumn()
                    ->make(true);
            }
        }

        $pageTitle = 'Show PurchaseInvoice';
        $pageTitle = __('vms::vehicle.show_purchaseInvoice');

        return view('vms::invoice.show',compact(['pageTitle','purchaseInvoice','storeItems','vehicles','requesters','requests','units','itemTypes','itemClassifications']));
    }

    public function downloadInvoiceAttachment(PurchaseInvoice $purchaseInvoice)
    {
        if(!Auth::user()->hasPermission('Purchase Invoices','Read')){
            abort(403);
        }
        if(Storage::exists($purchaseInvoice->invoice_attachment)){
            return Storage::download($purchaseInvoice->invoice_attachment);
        }
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        if(!Auth::user()->hasPermission('Purchase Invoices','Update')){
            abort(403);
        }
        $pageTitle  = 'تعديل بيانات فاتورة مشتريات';
        $storeItems = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit'])->get();
        $suppliers  = StoreSupplier::all();
       // $purchaseInvoice= PurchaseInvoice::with('')->find($id);
        $purchaseInvoice= PurchaseInvoice::with('supplier')->find($id);
            if($purchaseInvoice){
                return response()->json($purchaseInvoice);
            }
        return view('vms::invoice.edit',compact(['pageTitle','purchaseInvoice','suppliers']));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request,PurchaseInvoice $purchaseInvoice)
    {
        if(!Auth::user()->hasPermission('Purchase Invoices','Update')){
            abort(403);
        }
//        $request->validate([
//            'invoice_number'        => 'required|string',
//            'invoice_date'          => 'required|date|before:tomorrow',
//            'supplier_id'           => 'required|integer|exists:store_suppliers,id',
//            'invoice_attachment'    => 'sometimes|required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480',
//            'invoice_notes'         => 'string|nullable'
//        ]);

        $invoice_exists = PurchaseInvoice::where([
            'invoice_number' => $request->invoice_number,
            'supplier_id'   => $request->supplier_id
        ])->where('id','!=',$purchaseInvoice->id)->get();
        if(count($invoice_exists)){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => __('تمت تعديل هذة الفاتورة مسبقا'),
            ],500);
        }

        if($request->hasFile('invoice_attachment')){
            $filePath = $request->file('invoice_attachment')->store('public/invoice_attchments');
            if($filePath){
                $purchaseInvoice->invoice_attachment = $filePath;
            }else{
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => [],
                    'message'   => __('فشلت عملية إضافة المرفق'),
                ],500);
            }
        }
        $purchaseInvoice->invoice_number    =  $request->invoice_number;
        $purchaseInvoice->invoice_date      =  $request->invoice_date;
        $purchaseInvoice->supplier_id       =  $request->supplier_id;
        $purchaseInvoice->invoice_notes     =  $request->invoice_notes;

        try {
            if ($purchaseInvoice->save()) {
                //return redirect(url('/vms/PurchaseInvoices'))->with('success_msg','تمت عملية تعديل الفاتورة بنجاح');
                return response()->json([
                    'success' => true,
                    'status' => 200,
                    'errors' => [],
                    'message' => __('vms::vehicle.updated_successfully'),
                ], 200);
            } else {
                //return back()->withErrors(['error_msg'=>'فشلت عملية إضافة الفاتورة']);
                return response()->json([
                    'success' => false,
                    'status' => 500,
                    'errors' => ['فشلت عملية التعديل'],
                    'message' => __('vms::vehicle.update_failed'),
                ], 500);
            }
        }catch (\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
            'success'   => false,
            'status'    => 500,
            'errors'    => ['Unexpected error occured, kindly contact system admin'],
            ],500);
            }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(PurchaseInvoice $purchaseInvoice)
    {
        if(!Auth::user()->hasPermission('Purchase Invoices','Delete')){
            abort(403);
        }
        if (!$purchaseInvoice->is_saved){
           // if($purchaseInvoice->delete()){
                try {
                    if ($purchaseInvoice->delete()) {
                        return response()->json([
                            'success'   => true,
                            'status'    => 200,
                            'errors'    => [],
                            'message'   =>  __('vms::vehicle.deleted_successfully'),
                        ],200);
                    }else {
                        return response()->json([
                            'success'   => false,
                            'status'    => 500,
                            'errors'    => ['فشلت عملية الحذف'],
                            'message'   => __('vms::vehicle.delete_failed'),
                        ],500);
                    }
                }catch (\Throwable $e){
                    Log::error($e->getMessage());
                    return response()->json([
                        'success'   => false,
                        'status'    => 500,
                        'errors'    => ['Unexpected error occured, kindly contact system admin'],
                    ],500);
                }
//                return back()->with('success_msg','تمت عملية حذف الفاتورة بنجاح');
//            }else{
//                return back()->withErrors(['error_msg'=>'فشلت عملية حذف الفاتورة']);
//            }
        }else{
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['لا يمكن حذف الفاتورة'],
                'message'   => __('vms::vehicle.can_not_delete_invoice'),
            ],500);
          //  return back()->withErrors(['error_msg'=>'لا يمكن حذف الفاتورة']);
        }
    }

    public function deleteItem(PurchaseInvoiceItem $purchaseInvoiceItem){
        if(!Auth::user()->hasPermission('Purchase Invoices','Update')){
            abort(403);
        }
        if (!$purchaseInvoiceItem->invoice->is_saved){

            if($purchaseInvoiceItem->invoice->total_discount > 0){
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => [],
                    'message'   => __(['error_msg'=>'فضلا إزالة الخصم قبل حذف الخدمة']),
                ],500);
               // return back()->withErrors(['error_msg'=>'فضلا إزالة الخصم قبل حذف الخدمة']);
            }

//        $purchaseInvoiceItem->invoice->total_amount -= $purchaseInvoiceItem->total_price;
            $purchaseInvoiceItem->invoice->total_amount_without_vat  =  $purchaseInvoiceItem->invoice->total_amount_without_vat - $purchaseInvoiceItem->total_price_without_vat;
            $purchaseInvoiceItem->invoice->total_amount              =  $purchaseInvoiceItem->invoice->total_amount - $purchaseInvoiceItem->total_price;
            $purchaseInvoiceItem->invoice->vat_amount                =  $purchaseInvoiceItem->invoice->total_amount - $purchaseInvoiceItem->invoice->total_amount_without_vat;
            $purchaseInvoiceItem->invoice->vat_percentage            = ($purchaseInvoiceItem->invoice->total_amount_without_vat > 0 )?round($purchaseInvoiceItem->invoice->vat_amount / $purchaseInvoiceItem->invoice->total_amount_without_vat * 100.00,4):0;

            DB::beginTransaction();
            try{
                $purchaseInvoiceItem->invoice->save();
                $purchaseInvoiceItem->delete();
                DB::commit();

                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>  __('vms::vehicle.deleted_successfully'),
                ],200);

               // return back()->with('success_msg','تمت عملية الحذف بنجاح');
            }catch (Exception $e){
                DB::rollBack();
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الحذف'],
                    'message'   => __('vms::vehicle.delete_failed'),
                ],500);
               // return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
            }
        }else{
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => __(['error_msg'=>'لا يمكن حذف العنصر']),
            ],500);
           // return back()->withErrors(['error_msg'=>'لا يمكن حذف العنصر']);
        }
    }

    public function deleteService(PurchaseInvoiceService $purchaseInvoiceService){
        if(!Auth::user()->hasPermission('Purchase Invoices','Update')){
            abort(403);
        }
        if (!$purchaseInvoiceService->invoice->is_saved){

            if($purchaseInvoiceService->invoice->total_discount > 0){
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => [],
                    'message'   => __(['error_msg'=>'فضلا إزالة الخصم قبل حذف الخدمة']),
                ],500);
               // return back()->withErrors(['error_msg'=>'فضلا إزالة الخصم قبل حذف الخدمة']);
            }

//        $purchaseInvoiceService->invoice->total_amount -=  $purchaseInvoiceService->total_price;
            $purchaseInvoiceService->invoice->total_amount_without_vat  =  $purchaseInvoiceService->invoice->total_amount_without_vat - $purchaseInvoiceService->total_price_without_vat;
            $purchaseInvoiceService->invoice->total_amount              =  $purchaseInvoiceService->invoice->total_amount - $purchaseInvoiceService->total_price;
            $purchaseInvoiceService->invoice->vat_amount                =  $purchaseInvoiceService->invoice->total_amount - $purchaseInvoiceService->invoice->total_amount_without_vat;
            $purchaseInvoiceService->invoice->vat_percentage            =  ($purchaseInvoiceService->invoice->total_amount_without_vat > 0 )?round($purchaseInvoiceService->invoice->vat_amount / $purchaseInvoiceService->invoice->total_amount_without_vat * 100.00,4):0;

            try{
                DB::beginTransaction();
                $purchaseInvoiceService->invoice->save();
                $purchaseInvoiceService->delete();
                DB::commit();
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>  __('vms::vehicle.deleted_successfully'),
                ],200);

               // return back()->with('success_msg','تمت عملية الحذف بنجاح');
            }catch (Exception $e){
                DB::rollBack();
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الحذف'],
                    'message'   => __('vms::vehicle.delete_failed'),
                ],500);
               // return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
            }
        }else{
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => __(['error_msg'=>'لا يمكن حذف العنصر']),
            ],500);
            //return back()->withErrors(['error_msg'=>'لا يمكن حذف العنصر']);
        }
    }

    public function approvePurchaseInvoice(Request $request, PurchaseInvoice $purchaseInvoice)
    {
        if (!(
            $purchaseInvoice->is_saved && (
                (!$purchaseInvoice->is_finance_approved) && Auth::user()->hasPermission('Purchase Invoices Finance Approval', 'Update')
                /*(($purchaseInvoice->is_accounting_approved === null) && Auth::user()->hasPermission('Purchase Invoices Accountant Approval', 'Update')) ||
                (($purchaseInvoice->is_accounting_approved && $purchaseInvoice->is_finance_approved === null) && Auth::user()->hasPermission('Purchase Invoices Finance Approval', 'Update'))*/
            )
        )
        ) {
            abort(403);
        }

        $request->validate([
            'is_approved' => 'required|boolean',
        ]);
        try {
            DB::beginTransaction();
            if ((!$purchaseInvoice->is_finance_approved) && Auth::user()->hasPermission('Purchase Invoices Finance Approval', 'Update')) {
                $purchaseInvoice->is_finance_approved = $request->is_approved;
                $purchaseInvoice->finance_approved_at = date('Y-m-d H:i:s');
                $purchaseInvoice->finance_approved_by = Auth::user()->id;

                if ($request->is_approved) {
                    $items = $purchaseInvoice->items;
                    foreach ($items as $item){
                        $itemEntry = new StoreItemEntry([
                            'store_item_id'         => $item->store_item_id,
                            'purchase_requester_id' => $item->purchase_requester_id,
                            'purchase_request_id'   => $item->purchase_request_id,
                            'purchase_invoice_id'   => $item->invoice_id,
                            'vehicle_id'            => $item->vehicle_id,
                            'quantity'              => $item->quantity,
                            'unit_price'            => $item->unit_price,
                            'total_price'           => $item->total_price,
    //                        'entry_attachment'      => $filePath,
    //                        'entry_notes'           => $request->entry_notes,
                            'added_by'              => Auth::user()->id
                        ]);
                        $itemEntry->save();
                        $quantity = new StoreItemQuantity([
                            'store_item_id'         => $item->store_item_id,
                            'vehicle_id'            => $item->vehicle_id,
                            'entry_quantity'        => $item->quantity,
                            'available_quantity'    => $item->quantity,
                            'entry_unit_price'      => $item->unit_price,
                            'avg_unit_price'        => $item->unit_price,
                            'added_by'              => Auth::user()->id
                        ]);
                        $itemEntry->storeQuantity()->save($quantity);
                    }

                    $services = $purchaseInvoice->services;
                    foreach ($services as $service){
                        $maintenanceService = new VehicleMaintenanceService([
                            'purchase_request_id'   => $service->purchase_request_id,
                            'invoice_service_id'    => $service->id,
                            'is_for_id'             => $service->vehicle_id,
                            'is_for_type'           => 'Vehicle',
//                            'vehicle_id'            => $service->vehicle_id,
                            'quantity'              => $service->quantity,
                            'unit_price'            => $service->unit_price,
                            'total_price'           => $service->total_price,
    //                        'service_attachment'    => $filePath,
    //                        'service_notes'         => $request->service_notes,
                            'added_by'              => Auth::user()->id
                        ]);
                        $maintenanceService->save();
                    }
                }else{
                    $purchaseInvoice->is_saved = false;
                }
                $purchaseInvoice->save();
            }
            DB::commit();

            return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   =>  __('success_msg', 'تم تعديل حالة الموافقة على فاتورة الشراء'),
            ],200);
           // return back()->with('success_msg', 'تم تعديل حالة الموافقة على فاتورة الشراء');
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الحذف'],
                'message'   => __(['error_msg' => 'فشلت عملية تعديل حالة الموافقة على فاتورة الشراء']),
            ],500);
           // return back()->withErrors(['error_msg' => 'فشلت عملية تعديل حالة الموافقة على فاتورة الشراء'])->withInput($request->input());
        }
    }

    public function addInvoiceDiscount(Request $request, PurchaseInvoice $purchaseInvoice)
    {
        if ($purchaseInvoice->is_saved && !Auth::user()->hasPermission('Purchase Invoices','Update') ) {
            abort(403);
        }

        $request->validate([
            'total_discount' => 'required|numeric|min:0.01'
        ]);
        $items      = $purchaseInvoice->items;
        $services   = $purchaseInvoice->services;
        if(count($items) || count($services)){
            if($purchaseInvoice->total_discount > 0){
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => [],
                    'message'   => __(['error_msg'=>'فضلا إزالة الخصم الموجود أولا']),
                ],500);
               // return back()->withErrors(['error_msg' => 'يرجى حذف الخصم الموجود أولا'])->withInput($request->input());
            }
            try {
                DB::beginTransaction();

                $total = $purchaseInvoice->total_amount_without_vat;

                foreach ($items as $item){
                    $invoice_percent                    = round($item->total_price_without_vat / $total,2);
                    $item_total_discount                = round($invoice_percent*$request->total_discount, 2);
                    $item->unit_price_discount          = round($item_total_discount / $item->quantity,2);
                    $item->total_price_without_vat      = round($item->total_price_without_vat - $item_total_discount,2);

                    $item->unit_price_before_discount   = $item->unit_price_without_vat;
                    $item->unit_price_without_vat       = round($item->total_price_without_vat / $item->quantity,2);

                    $item->unit_price_vat_amount        = round($item->unit_price_without_vat * $item->vat_percentage / 100.00,2);
                    $item->unit_price                   = round($item->unit_price_without_vat + $item->unit_price_vat_amount,2);
                    $item->total_price                  = round($item->unit_price * $item->quantity,2);


                    $item->save();
                }

                foreach ($services as $service){
                    $invoice_percent                        = round($service->total_price_without_vat / $total,2);
                    $service_total_discount                 = round($invoice_percent*$request->total_discount, 2);
                    $service->unit_price_discount           = round($service_total_discount / $service->quantity,2);
                    $service->total_price_without_vat       = round($service->total_price_without_vat - $service_total_discount,2);

                    $service->unit_price_before_discount    = $service->unit_price_without_vat;
                    $service->unit_price_without_vat        = round($service->total_price_without_vat / $service->quantity,2);

                    $service->unit_price_vat_amount         = round($service->unit_price_without_vat * $service->vat_percentage / 100.00,2);
                    $service->unit_price                    = round($service->unit_price_without_vat + $service->unit_price_vat_amount,2);
                    $service->total_price                   = round($service->unit_price * $service->quantity,2);
                    $service->save();
                }

                $purchaseInvoice->total_amount_before_discount  = $purchaseInvoice->total_amount_without_vat;
                $purchaseInvoice->total_discount                = $request->total_discount;

                $purchaseInvoice->total_amount_without_vat  = round($purchaseInvoice->total_amount_without_vat - $request->total_discount,2);
                $purchaseInvoice->vat_amount                = round($purchaseInvoice->total_amount_without_vat* $purchaseInvoice->vat_percentage / 100.00,2);
                $purchaseInvoice->total_amount              = round($purchaseInvoice->total_amount_without_vat + $purchaseInvoice->vat_amount,2);
                $purchaseInvoice->save();

                DB::commit();

                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>  __('success_msg', 'تمت إضافة الخصم على فاتورة الشراء'),
                ],200);
                //return back()->with('success_msg', 'تمت إضافة الخصم على فاتورة الشراء');
            } catch (Exception $e) {
                DB::rollBack();

                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الحذف'],
                    'message'   => __(['error_msg' => 'فشلت عملية إضافة الخصم على فاتورة الشراء']),
                ],500);
               // return back()->withErrors(['error_msg' => 'فشلت عملية إضافة الخصم على فاتورة الشراء'])->withInput($request->input());
            }
        }else{
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الحذف'],
                'message'   => __(['error_msg' => 'لا يمكن إضافة خصم على فاتورة بدون محتوى']),
            ],500);
            //return back()->withErrors(['error_msg' => 'لا يمكن إضافة خصم على فاتورة بدون محتوى'])->withInput($request->input());
        }
    }

    public function removeInvoiceDiscount(Request $request, PurchaseInvoice $purchaseInvoice)
    {
        if ($purchaseInvoice->is_saved && !Auth::user()->hasPermission('Purchase Invoices','Update') ) {
            abort(403);
        }
        if($purchaseInvoice->total_discount > 0){
            $items      = $purchaseInvoice->items;
            $services   = $purchaseInvoice->services;
            if(count($items) || count($services)){
                try {
                    DB::beginTransaction();

                    $total = $purchaseInvoice->total_amount_without_vat;

                    foreach ($items as $item){
                        $item->unit_price_without_vat   = $item->unit_price_before_discount;
                        $item->total_price_without_vat  = round($item->unit_price_without_vat * $item->quantity,4);
                        $item->unit_price_vat_amount    = round($item->unit_price_without_vat * $item->vat_percentage / 100.00,4);
                        $item->unit_price               = round($item->unit_price_without_vat + $item->unit_price_vat_amount,4);
                        $item->total_price              = round($item->unit_price * $item->quantity,4);
                        $item->save();
                    }

                    foreach ($services as $service){

                        $service->unit_price_without_vat   = $service->unit_price_before_discount;
                        $service->total_price_without_vat  = round($service->unit_price_without_vat * $service->quantity,4);
                        $service->unit_price_vat_amount    = round($service->unit_price_without_vat * $service->vat_percentage / 100.00,4);
                        $service->unit_price               = round($service->unit_price_without_vat + $service->unit_price_vat_amount,4);
                        $service->total_price              = round($service->unit_price * $service->quantity,4);
                        $service->save();
                    }

                    $purchaseInvoice->total_discount            = 0.00;
                    $purchaseInvoice->total_amount_without_vat  = $purchaseInvoice->total_amount_before_discount;
                    $purchaseInvoice->vat_amount                = round($purchaseInvoice->total_amount_without_vat* $purchaseInvoice->vat_percentage / 100.00,4);
                    $purchaseInvoice->total_amount              = round($purchaseInvoice->total_amount_without_vat + $purchaseInvoice->vat_amount,4);
                    $purchaseInvoice->save();

                    DB::commit();

                    return response()->json([
                        'success'   => true,
                        'status'    => 200,
                        'errors'    => [],
                        'message'   =>  __('success_msg', 'تم إلغاء الخصم على فاتورة الشراء'),
                    ],200);
                   // return back()->with('success_msg', 'تم إلغاء الخصم على فاتورة الشراء');
                } catch (Exception $e) {
                    DB::rollBack();

                    return response()->json([
                        'success'   => false,
                        'status'    => 500,
                        'errors'    => ['فشلت عملية الحذف'],
                        'message'   => __(['error_msg' => 'فشلت عملية إلغاء الخصم على فاتورة الشراء']),
                    ],500);
                    //return back()->withErrors(['error_msg' => 'فشلت عملية إلغاء الخصم على فاتورة الشراء'])->withInput($request->input());
                }
            }else{
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الحذف'],
                    'message'   => __(['error_msg' => 'لا يمكن إضافة خصم على فاتورة بدون محتوى']),
                ],500);
               // return back()->withErrors(['error_msg' => 'لا يمكن إضافة خصم على فاتورة بدون محتوى'])->withInput($request->input());
            }
        }else{
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الحذف'],
                'message'   => __(['error_msg' => 'لا يوجد خصم على الفاتورة']),
            ],500);
            //return back()->withErrors(['error_msg' => 'لا يوجد خصم على الفاتورة'])->withInput($request->input());
        }
    }
}
