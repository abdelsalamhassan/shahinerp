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
use Modules\Vms\Entities\PurchaseInvoiceItemComp;
use Modules\Vms\Entities\PurchaseInvoiceService;
use Modules\Vms\Entities\PurchaseRequest;
use Modules\Vms\Entities\PurchaseRequestItem;
use Modules\Vms\Entities\PurchaseRequestItemComp;
use Modules\Vms\Entities\PurchaseRequestService;
use Modules\Vms\Entities\StoreItem;
use Modules\Vms\Entities\StoreItemClassification;
use Modules\Vms\Entities\StoreItemCompEntry;
use Modules\Vms\Entities\StoreItemCompQuantity;
use Modules\Vms\Entities\StoreItemEntry;
use Modules\Vms\Entities\StoreItemQuantity;
use Modules\Vms\Entities\StoreItemType;
use Modules\Vms\Entities\StoreItemUnit;
use Modules\Vms\Entities\StorePurchaseRequester;
use Modules\Vms\Entities\StoreSupplier;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleMaintenanceService;
use Modules\Vms\Http\Requests\ApprovePurchaseInvoiceRequest;
use Modules\Vms\Http\Requests\PurchaseInvoiceItemRequest;
use Modules\Vms\Http\Requests\PurchaseInvoiceItemCompRequest;
use Modules\Vms\Http\Requests\PurchaseInvoiceRequest;
use Modules\Vms\Http\Requests\PurchaseInvoiceServiceRequest;
use Modules\Vms\Http\Requests\SavePurchaseInvoiceRequest;
use Modules\Vms\Http\Requests\UpdatePurchaseInvoiceRequest;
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
        $purchaseInvoices   = PurchaseInvoice::with(['supplier','user'])->select('purchase_invoices.*');
        $suppliers          = StoreSupplier::all();
        $pageTitle          = __('vms::vehicle.purchaseInvoices');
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
                })->orderColumn('supplier.supplier_name',function($query, $order){
                    $query->orderBy('store_suppliers.supplier_name_'.app()->getLocale(),$order);
                })->orderColumn('is_saved',function($query, $order){
                    if($order=='asc'){
                        $query->orderBy('is_saved',$order)->orderBy('is_finance_approved',$order);
                    }else{
                        $query->orderBy('is_finance_approved',$order)->orderBy('is_saved',$order);
                    }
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
                })
                ->rawColumns(['options','is_saved'])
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
                    'data'      => [
                        'redirect_url' => route('PurchaseInvoice.show',$purchaseInvoice->id)
                    ]
                ],200);
            }else{
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => __('vms::vehicle.add_failed'),
                ],500);
            }
        }else{
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => __('vms::vehicle.failed_to_upload_file'),
            ],500);
        }
    }

    public function addPurchaseInvoiceItem(PurchaseInvoiceItemRequest $request,PurchaseInvoice $purchaseInvoice)
    {
        if(!Auth::user()->hasPermission('Purchase Invoices','Update')){
            abort(403);
        }
        if($request->purchase_request_id){
            $purchaseItemExists = PurchaseRequestItem::where('store_item_id','=',$request->store_item_id)->where('vehicle_id','=',$request->vehicle_id)->get();
            if(!count($purchaseItemExists)){
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['الصنف غير موجود بطلب الشراء المختار'],
                    'message'   => __('vms::vehicle.item_not_found_in_PurchaseRequestItem'),
                ],404);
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
        }
        if($purchaseInvoice->total_discount > 0){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فضلا إزالة الخصم قبل إضافة الصنف'],
                'message'   => __('vms::vehicle.please_remove_discount_before_adding_item'),
            ],500);
        }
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
                'data'      => [
                    'invoice'=>$purchaseInvoice
                ]
            ],200);
        }catch (Exception $e){
            DB::rollBack();
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [__('vms::vehicle.unexpected error occured, kindly contact system admin')],
                'message'   => __('vms::vehicle.add_failed'),
            ],500);
        }
    }

    public function addPurchaseInvoiceItemComp(PurchaseInvoiceItemCompRequest $request,PurchaseInvoice $purchaseInvoice)
    {
        if(!Auth::user()->hasPermission('Purchase Invoices','Update')){
            abort(403);
        }
        if($request->purchase_request_id){
            $purchaseItemExists = PurchaseRequestItemComp::where('store_item_id','=',$request->store_item_id)->where('vehicle_id','=',$request->vehicle_id)->get();
            if(!count($purchaseItemExists)){
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['الصنف غير موجود بطلب الشراء المختار'],
                    'message'   => __('vms::vehicle.item_not_found_in_PurchaseRequestItem'),
                ],404);
            }
        }
        $item_exists = $purchaseInvoice->itemsComp()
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
        }
        if($purchaseInvoice->total_discount > 0){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فضلا إزالة الخصم قبل إضافة الصنف'],
                'message'   => __('vms::vehicle.please_remove_discount_before_adding_item'),
            ],500);
        }
        $item = new PurchaseInvoiceItemComp([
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
                'data'      => [
                    'invoice'=>$purchaseInvoice
                ]
            ],200);
        }catch (Exception $e){
            DB::rollBack();
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [__('vms::vehicle.unexpected error occured, kindly contact system admin')],
                'message'   => __('vms::vehicle.add_failed'),
            ],500);
        }
    }

    public function addPurchaseInvoiceService(PurchaseInvoiceServiceRequest $request,PurchaseInvoice $purchaseInvoice)
    {
        if(!Auth::user()->hasPermission('Purchase Invoices','Update')){
            abort(403);
        }
        if($request->purchase_request_id){
            $purchaseServiceExists = PurchaseRequestService::where('service_description','=',$request->service_description)->where('vehicle_id','=',$request->vehicle_id)->get();
            if(!count($purchaseServiceExists)){
                return response()->json([
                    'success'   => false,
                    'status'    => 404,
                    'errors'    => ['الخدمة غير موجود'],
                    'message'   =>  __('vms::vehicle.service_not_found_in_PurchaseRequestItem'),
                ],404);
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
        }

        if($purchaseInvoice->total_discount > 0){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فضلا إزالة الخصم قبل إضافة الخدمة'],
                'message'   => __('vms::vehicle.please_remove_discount_before_adding_service'),
            ],500);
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
                'data'      => [
                    'invoice'=>$purchaseInvoice
                ],
            ],200);
        }catch (Exception $e){
            DB::rollBack();
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [__('vms::vehicle.unexpected error occured, kindly contact system admin')],
                'message'   => __('vms::vehicle.add_failed'),
            ],500);
        }
    }

    public function savePurchaseInvoice(SavePurchaseInvoiceRequest $request,PurchaseInvoice $purchaseInvoice)
    {
        if(!Auth::user()->hasPermission('Purchase Invoices','Update')){
            abort(403);
        }

        if(count($purchaseInvoice->items) < 1 && count($purchaseInvoice->itemsComp) < 1 && count($purchaseInvoice->services) < 1){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   =>  __('vms::vehicle.did_not_adding_any_item_or_service_to_invoice'),
            ],500);

        }
        if(Auth::user()->id == $purchaseInvoice->user->id){
            if($purchaseInvoice->is_saved){
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => [],
                    'message'   =>  __('vms::vehicle.this_invoice_saved_before'),
                ],500);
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
            }else{
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الحفظ'],
                    'message'   => __('vms::vehicle.save_failed'),
                ],500);
            }
        }else{
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['الفاتورة غير خاصة بك'],
                'message'   => __('vms::vehicle.purchaseInvoice_does_not_belongs_to_you'),
            ],500);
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
        $pageTitle      = __('vms::vehicle.show_purchaseInvoice');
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
            'itemsComp.storeItem.itemType',
            'itemsComp.storeItem.itemTrademark',
            'itemsComp.storeItem.itemUnit',
            'itemsComp.purchaseRequest',
            'itemsComp.vehicle',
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
                    'vehicle'])->select('purchase_invoice_items.*');
                return DataTables::of($items)
                    ->addColumn('options', function ($item) use ($purchaseInvoice) {
                        $options = '<button type="button" class="btn btn-primary btn-icon-anim btn-square btn-xsm" title="Print Item Barcode" onclick="print_vms_item_barcode(\''.$item->storeItem->item_code.'\',\''.$item->storeItem->item_description.'\')">
                                        <i class="fa fa-barcode"></i>
                                    </button>';

                        if (!$purchaseInvoice->is_saved):
                            $options .= '
                                  <form class="inline-block frm_del_vClassification" method="post"
                                   action="' . route('PurchaseInvoice.deleteItem', $item->id) . '">'
                                . csrf_field()
                                . method_field('delete') . '
                                               <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                 <i class="fa fa-trash"></i>
                                               </button>
                                   </form>';
                        endif;
                        return $options;
                    })
                    ->filterColumn('storeItem.itemType.item_type_name' , function($query , $keyword){
                        $query->whereHas('storeItem.itemType' , function($q) use($keyword){
                            $q->where('item_type_ar','like',"%$keyword%")
                                ->orWhere('item_type_en','like',"%$keyword%");
                        });
                    })
                    ->filterColumn('storeItem.itemTrademark.trademark_name',function ($query,$keyword){
                        $query->whereHas('storeItem.itemTrademark',function ($q)use($keyword){
                            $q->where('item_trademark_ar','like',"%$keyword%")
                                ->orWhere('item_trademark_en','like',"%$keyword%");
                        });
                    })
                    ->filterColumn('storeItem.itemUnit.item_unit_name',function ($query,$keyword){
                        $query->whereHas('storeItem.itemUnit',function ($q)use($keyword){
                            $q->where('item_unit_ar','like',"%$keyword%")
                                ->orWhere('item_unit_en','like',"%$keyword%");
                        });
                    })
                    ->filterColumn('vehicle.plate_number',function ($query,$keyword){
                        $query->whereHas('vehicle',function ($q)use($keyword){
                            $q->where('vehicle_plate_no_en','like',"%$keyword%")
                              ->orWhere('vehicle_plate_char_en','like',"%$keyword%")
                              ->orWhere('vehicle_plate_no_ar','like',"%$keyword%")
                              ->orWhere('vehicle_plate_char_ar','like',"%$keyword%");
                        });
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
                    })
                    ->rawColumns(['options','store_item.item_trademark.trademark_name','purchase_request.request_number','vehicle.plate_number'])
                    ->addIndexColumn()
                    ->make(true);
            }
            elseif ($table_id == "tbl_invoiceItemComp") {
                $itemsComp = $purchaseInvoice->itemsComp()->with([
                    'storeItem.itemType',
                    'storeItem.itemTrademark',
                    'storeItem.itemUnit',
                    'purchaseRequest',
                    'vehicle'])->select('purchase_invoice_itemscomp.*');
                return DataTables::of($itemsComp)
                    ->addColumn('options', function ($item) use ($purchaseInvoice) {
                        $options = '<button type="button" class="btn btn-primary btn-icon-anim btn-square btn-xsm" title="Print Item Barcode" onclick="print_vms_item_barcode(\''.$item->storeItem->item_code.'\',\''.$item->storeItem->item_description.'\')">
                                        <i class="fa fa-barcode"></i>
                                    </button>';

                        if (!$purchaseInvoice->is_saved):
                            $options .= '
                                  <form class="inline-block frm_del_vClassification" method="post"
                                   action="' . route('PurchaseInvoice.deleteItemComp', $item->id) . '">'
                                . csrf_field()
                                . method_field('delete') . '
                                               <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                 <i class="fa fa-trash"></i>
                                               </button>
                                   </form>';
                        endif;
                        return $options;
                    })
                    ->filterColumn('storeItem.itemType.item_type_name' , function($query , $keyword){
                        $query->whereHas('storeItem.itemType' , function($q) use($keyword){
                            $q->where('item_type_ar','like',"%$keyword%")
                                ->orWhere('item_type_en','like',"%$keyword%");
                        });
                    })
                    ->filterColumn('storeItem.itemTrademark.trademark_name',function ($query,$keyword){
                        $query->whereHas('storeItem.itemTrademark',function ($q)use($keyword){
                            $q->where('item_trademark_ar','like',"%$keyword%")
                                ->orWhere('item_trademark_en','like',"%$keyword%");
                        });
                    })
                    ->filterColumn('storeItem.itemUnit.item_unit_name',function ($query,$keyword){
                        $query->whereHas('storeItem.itemUnit',function ($q)use($keyword){
                            $q->where('item_unit_ar','like',"%$keyword%")
                                ->orWhere('item_unit_en','like',"%$keyword%");
                        });
                    })
                    ->filterColumn('vehicle.plate_number',function ($query,$keyword){
                        $query->whereHas('vehicle',function ($q)use($keyword){
                            $q->where('vehicle_plate_no_en','like',"%$keyword%")
                              ->orWhere('vehicle_plate_char_en','like',"%$keyword%")
                              ->orWhere('vehicle_plate_no_ar','like',"%$keyword%")
                              ->orWhere('vehicle_plate_char_ar','like',"%$keyword%");
                        });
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
                    })
                    ->rawColumns(['options','store_item.item_trademark.trademark_name','purchase_request.request_number','vehicle.plate_number'])
                    ->addIndexColumn()
                    ->make(true);
            }
            elseif($table_id == "tbl_invoiceService"){
                $services = $purchaseInvoice->services()->with([
                    'unit',
                    'purchaseRequest',
                    'vehicle','user'])->select('purchase_invoice_services.*');
                return DataTables::of($services)->filterColumn('unit.item_unit_name', function($query, $keyword){
                        $query->whereHas('unit',function($q)use($keyword){
                            $q->where('item_unit_en','like',"%$keyword%")
                                ->orWhere('item_unit_ar','like',"%$keyword%");
                        });
                    })
                    ->filterColumn('vehicle.plate_number', function($query, $keyword) {
                        $query->whereHas('vehicle',function($qq)use($keyword){
                            $qq->where('vehicle_plate_char_ar','Like',"%$keyword%")
                                ->orWhere('vehicle_plate_no_ar','Like',"%$keyword%")
                                ->orWhere('vehicle_plate_char_en','Like',"%$keyword%")
                                ->orWhere('vehicle_plate_no_en','Like',"%$keyword%");
                        });
                    })
                    ->addColumn('options', function ($service) use ($purchaseInvoice) {
                        if (!$purchaseInvoice->is_saved):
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
                    })
                    ->rawColumns(['options','purchase_request.request_number','vehicle.plate_number'])
                    ->addIndexColumn()
                    ->make(true);
            }
        }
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
        $pageTitle  = __('vms::vehicle.edit_data_of_purchase_Invoice');
        $storeItems = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit'])->get();
        $suppliers  = StoreSupplier::all();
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
    public function update(UpdatePurchaseInvoiceRequest $request,PurchaseInvoice $purchaseInvoice)
    {
        if(!Auth::user()->hasPermission('Purchase Invoices','Update')){
            abort(403);
        }

        $invoice_exists = PurchaseInvoice::where([
            'invoice_number' => $request->invoice_number,
            'supplier_id'   => $request->supplier_id
        ])->where('id','!=',$purchaseInvoice->id)->get();
        if(count($invoice_exists)){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   =>  __('vms::vehicle.this_invoice_has_been_updated_before'),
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
                    'message'   =>  __('vms::vehicle.add_invoice_attachment_failed'),
                ],500);
            }
        }
        $purchaseInvoice->invoice_number    =  $request->invoice_number;
        $purchaseInvoice->invoice_date      =  $request->invoice_date;
        $purchaseInvoice->supplier_id       =  $request->supplier_id;
        $purchaseInvoice->invoice_notes     =  $request->invoice_notes;

        try {
            if ($purchaseInvoice->save()) {
                return response()->json([
                    'success' => true,
                    'status' => 200,
                    'errors' => [],
                    'message' => __('vms::vehicle.updated_successfully'),
                ], 200);
            } else {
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
            'errors'    => [__('vms::vehicle.unexpected error occured, kindly contact system admin')],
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
                        'errors'    => [__('vms::vehicle.unexpected error occured, kindly contact system admin')],
                    ],500);
                }
        }else{
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['لا يمكن حذف الفاتورة'],
                'message'   => __('vms::vehicle.can_not_delete_saved_invoice'),
            ],500);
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
                    'message'   =>  __('vms::vehicle.please_remove_discount_before_delete_invoice_service'),
                ],500);
            }
            $purchaseInvoiceItem->invoice->total_amount_without_vat  =  $purchaseInvoiceItem->invoice->total_amount_without_vat - $purchaseInvoiceItem->total_price_without_vat;
            $purchaseInvoiceItem->invoice->total_amount              =  $purchaseInvoiceItem->invoice->total_amount - $purchaseInvoiceItem->total_price;
            $purchaseInvoiceItem->invoice->vat_amount                =  $purchaseInvoiceItem->invoice->total_amount - $purchaseInvoiceItem->invoice->total_amount_without_vat;
            $purchaseInvoiceItem->invoice->vat_percentage            = ($purchaseInvoiceItem->invoice->total_amount_without_vat > 0 )?round($purchaseInvoiceItem->invoice->vat_amount / $purchaseInvoiceItem->invoice->total_amount_without_vat * 100.00,4):0;

            DB::beginTransaction();
            try{
                $purchaseInvoiceItem->invoice->save();
                $purchaseInvoice = $purchaseInvoiceItem->invoice;
                $purchaseInvoiceItem->delete();
                DB::commit();
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>  __('vms::vehicle.deleted_successfully'),
                    'data'      => [
                        'invoice'=>$purchaseInvoice
                    ]
                ],200);
            }catch (Exception $e){
                DB::rollBack();
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => [__('vms::vehicle.unexpected error occured, kindly contact system admin')],
                    'message'   => __('vms::vehicle.delete_failed'),
                ],500);
            }
        }else{
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => __('vms::vehicle.can_not_delete_saved_item'),
            ],500);
        }
    }

    public function deleteItemComp(PurchaseInvoiceItemComp $purchaseInvoiceItemComp){
        if(!Auth::user()->hasPermission('Purchase Invoices','Update')){
            abort(403);
        }
        if (!$purchaseInvoiceItemComp->invoice->is_saved){

            if($purchaseInvoiceItemComp->invoice->total_discount > 0){
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => [],
                    'message'   =>  __('vms::vehicle.please_remove_discount_before_delete_invoice_service'),
                ],500);
            }
            $purchaseInvoiceItemComp->invoice->total_amount_without_vat  =  $purchaseInvoiceItemComp->invoice->total_amount_without_vat - $purchaseInvoiceItemComp->total_price_without_vat;
            $purchaseInvoiceItemComp->invoice->total_amount              =  $purchaseInvoiceItemComp->invoice->total_amount - $purchaseInvoiceItemComp->total_price;
            $purchaseInvoiceItemComp->invoice->vat_amount                =  $purchaseInvoiceItemComp->invoice->total_amount - $purchaseInvoiceItemComp->invoice->total_amount_without_vat;
            $purchaseInvoiceItemComp->invoice->vat_percentage            = ($purchaseInvoiceItemComp->invoice->total_amount_without_vat > 0 )?round($purchaseInvoiceItemComp->invoice->vat_amount / $purchaseInvoiceItemComp->invoice->total_amount_without_vat * 100.00,4):0;

            DB::beginTransaction();
            try{
                $purchaseInvoiceItemComp->invoice->save();
                $purchaseInvoice = $purchaseInvoiceItemComp->invoice;
                $purchaseInvoiceItemComp->delete();
                DB::commit();
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>  __('vms::vehicle.deleted_successfully'),
                    'data'      => [
                        'invoice'=>$purchaseInvoice
                    ]
                ],200);
            }catch (Exception $e){
                DB::rollBack();
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => [__('vms::vehicle.unexpected error occured, kindly contact system admin')],
                    'message'   => __('vms::vehicle.delete_failed'),
                ],500);
            }
        }else{
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => __('vms::vehicle.can_not_delete_saved_item'),
            ],500);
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
                    'message'   =>  __('vms::vehicle.please_remove_discount_before_delete_invoice_service'),
                ],500);
            }
            $purchaseInvoiceService->invoice->total_amount_without_vat  =  $purchaseInvoiceService->invoice->total_amount_without_vat - $purchaseInvoiceService->total_price_without_vat;
            $purchaseInvoiceService->invoice->total_amount              =  $purchaseInvoiceService->invoice->total_amount - $purchaseInvoiceService->total_price;
            $purchaseInvoiceService->invoice->vat_amount                =  $purchaseInvoiceService->invoice->total_amount - $purchaseInvoiceService->invoice->total_amount_without_vat;
            $purchaseInvoiceService->invoice->vat_percentage            =  ($purchaseInvoiceService->invoice->total_amount_without_vat > 0 )?round($purchaseInvoiceService->invoice->vat_amount / $purchaseInvoiceService->invoice->total_amount_without_vat * 100.00,4):0;
            try{
                DB::beginTransaction();
                $purchaseInvoiceService->invoice->save();
                $purchaseInvoice = $purchaseInvoiceService->invoice;
                $purchaseInvoiceService->delete();
                DB::commit();
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>  __('vms::vehicle.deleted_successfully'),
                    'data'      => [
                        'invoice'=>$purchaseInvoice
                    ],
                ],200);
            }catch (Exception $e){
                DB::rollBack();
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => [__('vms::vehicle.unexpected error occured, kindly contact system admin')],
                    'message'   => __('vms::vehicle.delete_failed'),
                ],500);
            }
        }else{
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => __('vms::vehicle.can_not_delete_service'),
            ],500);
        }
    }

    public function approvePurchaseInvoice(ApprovePurchaseInvoiceRequest $request, PurchaseInvoice $purchaseInvoice)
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

                    $itemsComp = $purchaseInvoice->itemsComp;
                    foreach ($itemsComp as $item){
                        $itemCompEntry = new StoreItemCompEntry([
                            'store_item_id'         => $item->store_item_id,
                            'purchase_requester_id' => $item->purchase_requester_id,
                            'purchase_request_id'   => $item->purchase_request_id,
                            'purchase_invoice_id'   => $item->invoice_id,
                            'vehicle_id'            => $item->vehicle_id,
                            'quantity'              => $item->quantity,
                            'unit_price'            => $item->unit_price,
                            'total_price'           => $item->total_price,
                            'added_by'              => Auth::user()->id
                        ]);
                        $itemCompEntry->save();
                        $compQuantity = new StoreItemCompQuantity([
                            'store_item_id'         => $item->store_item_id,
                            'vehicle_id'            => $item->vehicle_id,
                            'entry_quantity'        => $item->quantity,
                            'available_compQuantity'    => $item->quantity,
                            'entry_unit_price'      => $item->unit_price,
                            'avg_unit_price'        => $item->unit_price,
                            'added_by'              => Auth::user()->id
                        ]);
                        $itemCompEntry->storeCompQuantity()->save($compQuantity);
                    }

                    $services = $purchaseInvoice->services;
                    foreach ($services as $service){
                        $maintenanceService = new VehicleMaintenanceService([
                            'purchase_request_id'   => $service->purchase_request_id,
                            'invoice_service_id'    => $service->id,
                            'is_for_id'             => $service->vehicle_id,
                            'is_for_type'           => 'Vehicle',
                            'quantity'              => $service->quantity,
                            'unit_price'            => $service->unit_price,
                            'total_price'           => $service->total_price,
                            'added_by'              => Auth::user()->id
                        ]);
                        $maintenanceService->save();
                    }
                    $purchaseInvoice->save();
                }
                else{
                    $purchaseInvoice->is_saved = false;
                }

            }

            if ($purchaseInvoice->save()){
            DB::commit();

            return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   => __('vms::vehicle.accepting_purchaseInvoice'),
            ],200);
            }
            else{
                $purchaseInvoice->is_saved = false;
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => [ __('vms::vehicle.failed_accepting_purchaseInvoice')],
                    'message'   => __('vms::vehicle.failed_accepting_purchaseInvoice'),
                ],500);
            }
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [__('vms::vehicle.unexpected error occured, kindly contact system admin')],
            ],500);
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
        $itemsComp      = $purchaseInvoice->itemsComp;
        $services   = $purchaseInvoice->services;
        if(count($items) || count($itemsComp) || count($services)){
            if($purchaseInvoice->total_discount > 0){
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => [],
                    'message'   => __('vms::vehicle.please_remove_discount_first'),
                ],500);
            }
            if ($request->total_discount > $purchaseInvoice->total_amount_without_vat)
            {
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => [],
                    'message'   => __('vms::vehicle.total_discount_can_not_be_larger_than_total_invoice_amount'),
                ],500);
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

                foreach ($itemsComp as $item){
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
                    'data'      => [
                        'invoice'=>$purchaseInvoice
                    ],
                    'message'   =>  __('vms::vehicle.discount_added_on_purchaseInvoice'),
                ],200);
            } catch (Exception $e) {
                DB::rollBack();

                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => [__('vms::vehicle.unexpected error occured, kindly contact system admin')],
                    'message'   =>  __('vms::vehicle.failed_adding_discount_on_purchaseInvoice'),
                ],500);
            }
        }else{
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['لايمكن اضافة خصم على فاتورة بدون محتوى'],
                'message'   =>  __('vms::vehicle.can_not_adding_discount_on_invoice_without_content'),
            ],500);
        }
    }

    public function removeInvoiceDiscount(Request $request, PurchaseInvoice $purchaseInvoice)
    {
        if ($purchaseInvoice->is_saved && !Auth::user()->hasPermission('Purchase Invoices','Update') ) {
            abort(403);
        }
        if($purchaseInvoice->total_discount > 0){
            $items      = $purchaseInvoice->items;
            $itemsComp      = $purchaseInvoice->itemsComp;
            $services   = $purchaseInvoice->services;
            if(count($items) || count($itemsComp) || count($services)){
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
                    foreach ($itemsComp as $item){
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
                        'data'      => [
                            'invoice'=>$purchaseInvoice
                        ],
                        'message'   =>  __('vms::vehicle.cancelled_discount_on_purchaseInvoice'),
                    ],200);
                } catch (Exception $e) {
                    DB::rollBack();
                    return response()->json([
                        'success'   => false,
                        'status'    => 500,
                        'errors'    => [__('vms::vehicle.unexpected error occured, kindly contact system admin')],
                        'message'   =>  __('vms::vehicle.failed_cancelling_discount_on_purchaseInvoice'),
                    ],500);
                }
            }else{
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['لا يمكن إضافة خصم على فاتورة بدون محتوى'],
                    'message'   =>  __('vms::vehicle.can_not_adding_discount_on_invoice_without_content'),
                ],500);
            }
        }else{
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['لا يوجد خصم على الفاتورة'],
                'message'   =>  __('vms::vehicle.there_is_no_discount_on_invoice'),
            ],500);
        }
    }
}
