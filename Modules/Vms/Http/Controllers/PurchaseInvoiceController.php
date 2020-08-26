<?php

namespace Modules\Vms\Http\Controllers;

use function back;
use function count;
use function doubleval;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
use function redirect;
use function round;

class PurchaseInvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Purchase Invoices','Read') && !Auth::user()->hasPermission('Purchase Invoices','Create')){
            abort(403);
        }
        $purchaseInvoices   = PurchaseInvoice::with(['supplier','user'])->orderByDesc('invoice_date')->get();
        $suppliers          = StoreSupplier::all();
        $pageTitle          = 'فواتير المشتريات';
        return view('vms::invoice.index',compact(['pageTitle','purchaseInvoices','suppliers']));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Purchase Invoices','Create')){
            abort(403);
        }
        $request->validate([
            'invoice_number'        => 'required|string',
            'invoice_date'          => 'required|date',
            'supplier_id'           => 'required|integer|exists:store_suppliers,id',
            'invoice_attachment'    => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:2048',
            'invoice_notes'         => 'string|nullable'
        ]);

        $invoice_exists = PurchaseInvoice::where([
            'invoice_number' => $request->invoice_number,
            'supplier_id'   => $request->supplier_id
        ])->get();
        if(count($invoice_exists)){
            return back()->withErrors(['error_msg'=>'تمت إضافة هذة الفاتورة مسبقا']);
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
                return redirect(url('/vms/PurchaseInvoices/'.$purchaseInvoice->id))->with('success_msg','تمت عملية إضافة الفاتورة بنجاح');
            }else{
                return back()->withErrors(['error_msg'=>'فشلت عملية إضافة الفاتورة']);
            }
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية إضافة المرفق']);
        }
    }

    public function addPurchaseInvoiceItem(Request $request,PurchaseInvoice $purchaseInvoice)
    {
        if(!Auth::user()->hasPermission('Purchase Invoices','Update')){
            abort(403);
        }
        $request->validate([
            'store_item_id'             => 'required|integer|exists:store_items,id',
            'purchase_requester_id'     => 'nullable|integer|exists:store_purchase_requesters,id',
            'purchase_request_id'       => 'nullable|integer|exists:purchase_requests,id',//required
            'vehicle_id'                => 'nullable|integer|exists:vehicles,id',
            'quantity'                  => 'required|numeric|min:0.01',
            'unit_price_without_vat'    => 'required|numeric|min:0.01',
            'vat_percentage'            => 'required|numeric|min:0',
            'unit_price_vat_amount'     => [
                'required',
                'numeric',
                'required_with:vat_percentage,unit_price_without_vat',
               /* function ($attribute, $value, $fail) use ($request) {
                    if ($value != round($request->unit_price_without_vat*$request->vat_percentage/100.00,4)) {
                        $fail($attribute.' is not correct');
                    }
                }*/
            ],
            'unit_price'                => [
                'required',
                'numeric',
                'min:0.01',
                'required_with:unit_price_without_vat,unit_price_vat_amount',
                /*function ($attribute, $value, $fail) use ($request) {
                    if ($value != round($request->unit_price_without_vat+$request->unit_price_vat_amount,4)) {
                        $fail($attribute.' is not correct');
                    }
                }*/
            ],
            'total_price_without_vat'   => [
                'required',
                'numeric',
                'required_with:quantity,unit_price_without_vat',
                /*function ($attribute, $value, $fail) use ($request) {
                    if ($value != round($request->quantity*$request->unit_price_without_vat,4)) {
                        $fail($attribute.' is not correct');
                    }
                }*/
            ],
            'total_price'               => [
                'required',
                'numeric',
                'required_with:quantity,unit_price',
                /*function ($attribute, $value, $fail) use ($request) {
                    if ($value != round($request->quantity*$request->unit_price,4)) {
                        $fail($attribute.' is not correct');
                    }
                }*/
            ],
            'item_notes'                => 'string|nullable'
        ]);

        if($request->purchase_request_id){
            $purchaseItemExists = PurchaseRequestItem::where('store_item_id','=',$request->store_item_id)->where('vehicle_id','=',$request->vehicle_id)->get();
            if(!count($purchaseItemExists)){
                return back()->withErrors(['error_msg'=>'الصنف غير موجود بطلب الشراء المختار'])->withInput($request->input());
            }
        }
        $item_exists = $purchaseInvoice->items()
            ->where('store_item_id','=',$request->store_item_id)
            ->where('vehicle_id','=',$request->vehicle_id)
            ->get();

        if(count($item_exists)){
            return back()->withErrors(['error_msg'=>'تمت إضافة الصنف مسبقا للفاتورة'])->withInput($request->input());
        }
        if($purchaseInvoice->total_discount > 0){
            return back()->withErrors(['error_msg'=>'فضلا إزالة الخصم قبل إضافة الصنف'])->withInput($request->input());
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

            return back()->with('success_msg','تمت عملية إضافة الصنف بنجاح');
        }catch (Exception $e){
            DB::rollBack();
            return back()->withErrors(['error_msg'=>'فشلت عملية إضافة الصنف'])->withInput($request->input());
        }
    }

    public function addPurchaseInvoiceService(Request $request,PurchaseInvoice $purchaseInvoice)
    {
        if(!Auth::user()->hasPermission('Purchase Invoices','Update')){
            abort(403);
        }
        $request->validate([
            'service_description'       => 'required|string',
            'unit_id'                   => 'required|integer|exists:store_item_units,id',
            'purchase_requester_id'     => 'nullable|integer|exists:store_purchase_requesters,id',
            'purchase_request_id'       => 'nullable|integer|exists:purchase_requests,id',//required
            'vehicle_id'                => 'nullable|integer|exists:vehicles,id',
            'quantity'                  => 'required|integer|min:1',
            'unit_price_without_vat'    => 'required|numeric|min:0.01',
            'vat_percentage'            => 'required|numeric|min:0',
            'unit_price_vat_amount'     => [
                'required',
                'numeric',
                'required_with:vat_percentage,unit_price_without_vat',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value != round($request->unit_price_without_vat*$request->vat_percentage/100.00,4)) {
                        $fail($attribute.' is not correct');
                    }
                }
            ],
            'unit_price'                => [
                'required',
                'numeric',
                'min:0.01',
                'required_with:unit_price_without_vat,unit_price_vat_amount',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value != round($request->unit_price_without_vat+$request->unit_price_vat_amount,4)) {
                        $fail($attribute.' is not correct');
                    }
                }
            ],
            'total_price_without_vat'   => [
                'required',
                'numeric',
                'required_with:quantity,unit_price_without_vat',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value != round($request->quantity*$request->unit_price_without_vat,4)) {
                        $fail($attribute.' is not correct');
                    }
                }
            ],
            'total_price'               => [
                'required',
                'numeric',
                'required_with:quantity,unit_price',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value != round($request->quantity*$request->unit_price,4)) {
                        $fail($attribute.' is not correct');
                    }
                }
            ],
            'service_notes'             => 'string|nullable'
        ]);

        if($request->purchase_request_id){
            $purchaseServiceExists = PurchaseRequestService::where('service_description','=',$request->service_description)->where('vehicle_id','=',$request->vehicle_id)->get();
            if(!count($purchaseServiceExists)){
                return back()->withErrors(['error_msg'=>'الصنف غير موجود بطلب الشراء المختار'])->withInput($request->input());
            }
        }
        $item_exists = $purchaseInvoice->services()
            ->where('service_description','=',$request->service_description)
            ->where('vehicle_id','=',$request->vehicle_id)
            ->get();

        if(count($item_exists)){
            return back()->withErrors(['error_msg'=>'تمت إضافة الخدمة مسبقا للفاتورة'])->withInput($request->input());
        }

        if($purchaseInvoice->total_discount > 0){
            return back()->withErrors(['error_msg'=>'فضلا إزالة الخصم قبل إضافة الخدمة'])->withInput($request->input());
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

            return back()->with('success_msg','تمت عملية إضافة الخدمة بنجاح');
        }catch (Exception $e){
            DB::rollBack();
            return back()->withErrors(['error_msg'=>'فشلت عملية إضافة الخدمة'])->withInput($request->input());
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
            return back()->withErrors(['error_msg'=>'لم تتم إضافة أى أصناف أو خدمات للفاتورة']);
        }
        if(Auth::user()->id == $purchaseInvoice->user->id){
            if($purchaseInvoice->is_saved){
                return back()->withErrors(['error_msg'=>'تم حفظ الفاتورة مسبقا']);
            }
            $purchaseInvoice->is_saved = true;
            $purchaseInvoice->saved_by = Auth::user()->id;
            $purchaseInvoice->saved_at = date('Y-m-d H:i:s');
            $purchaseInvoice->invoice_notes = $request->invoice_notes;

            if($purchaseInvoice->save()){
                return back()->with('success_msg','تمت عملية حفظ الفاتورة بنجاح');
            }else{
                return back()->withErrors(['error_msg'=>'فشلت عملية حفظ الفاتورة']);
            }
        }else{
            return back()->withErrors(['error_msg'=>'الفاتورة غير خاصة بك']);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show(PurchaseInvoice $purchaseInvoice)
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

//        dd($purchaseRequest->items);

//        dd($purchaseRequest);
        return view('vms::invoice.show',compact(['pageTitle','purchaseInvoice','storeItems','vehicles','requesters','requests','units','itemTypes','itemClassifications']));
    }

    public function downloadInvoiceAttachment(PurchaseInvoice $purchaseInvoice)
    {
        if(!Auth::user()->hasPermission('Purchase Invoices','Read')){
            abort(403);
        }
        return Storage::download($purchaseInvoice->invoice_attachment);
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(PurchaseInvoice $purchaseInvoice)
    {
        if(!Auth::user()->hasPermission('Purchase Invoices','Update')){
            abort(403);
        }
        $pageTitle  = 'تعديل بيانات فاتورة مشتريات';
        $storeItems = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit'])->get();
        $suppliers          = StoreSupplier::all();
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
        $request->validate([
            'invoice_number'        => 'required|string',
            'invoice_date'          => 'required|date',
            'supplier_id'           => 'required|integer|exists:store_suppliers,id',
            'invoice_attachment'    => 'sometimes|required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:2048',
            'invoice_notes'         => 'string|nullable'
        ]);

        $invoice_exists = PurchaseInvoice::where([
            'invoice_number' => $request->invoice_number,
            'supplier_id'   => $request->supplier_id
        ])->where('id','!=',$purchaseInvoice->id)->get();
        if(count($invoice_exists)){
            return back()->withErrors(['error_msg'=>'تمت إضافة هذة الفاتورة مسبقا']);
        }


        if($request->hasFile('invoice_attachment')){
            $filePath = $request->file('invoice_attachment')->store('public/invoice_attchments');
            if($filePath){
                $purchaseInvoice->invoice_attachment = $filePath;
            }else{
                return back()->withErrors(['error_msg'=>'فشلت عملية إضافة المرفق']);
            }
        }
        $purchaseInvoice->invoice_number    =  $request->invoice_number;
        $purchaseInvoice->invoice_date      =  $request->invoice_date;
        $purchaseInvoice->supplier_id       =  $request->supplier_id;
        $purchaseInvoice->invoice_notes     =  $request->invoice_notes;

        if($purchaseInvoice->save()){
            return redirect(url('/vms/PurchaseInvoices'))->with('success_msg','تمت عملية تعديل الفاتورة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية إضافة الفاتورة']);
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
            if($purchaseInvoice->delete()){
                return back()->with('success_msg','تمت عملية حذف الفاتورة بنجاح');
            }else{
                return back()->withErrors(['error_msg'=>'فشلت عملية حذف الفاتورة']);
            }
        }else{
            return back()->withErrors(['error_msg'=>'لا يمكن حذف الفاتورة']);
        }
    }

    public function deleteItem(PurchaseInvoiceItem $purchaseInvoiceItem){
        if(!Auth::user()->hasPermission('Purchase Invoices','Update')){
            abort(403);
        }
        if (!$purchaseInvoiceItem->invoice->is_saved){

            if($purchaseInvoiceItem->invoice->total_discount > 0){
                return back()->withErrors(['error_msg'=>'فضلا إزالة الخصم قبل حذف الخدمة']);
            }

//        $purchaseInvoiceItem->invoice->total_amount -= $purchaseInvoiceItem->total_price;
            $purchaseInvoiceItem->invoice->total_amount_without_vat  =  $purchaseInvoiceItem->invoice->total_amount_without_vat - $purchaseInvoiceItem->total_price_without_vat;
            $purchaseInvoiceItem->invoice->total_amount              =  $purchaseInvoiceItem->invoice->total_amount - $purchaseInvoiceItem->total_price;
            $purchaseInvoiceItem->invoice->vat_amount                =  $purchaseInvoiceItem->invoice->total_amount - $purchaseInvoiceItem->invoice->total_amount_without_vat;
            $purchaseInvoiceItem->invoice->vat_percentage            = ($purchaseInvoiceItem->invoice->total_amount_without_vat > 0 )?round($purchaseInvoiceItem->invoice->vat_amount / $purchaseInvoiceItem->invoice->total_amount_without_vat * 100.00,4):0;
            try{
                DB::beginTransaction();
                $purchaseInvoiceItem->invoice->save();
                $purchaseInvoiceItem->delete();
                DB::commit();

                return back()->with('success_msg','تمت عملية الحذف بنجاح');
            }catch (Exception $e){
                DB::rollBack();
                return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
            }
        }else{
            return back()->withErrors(['error_msg'=>'لا يمكن حذف العنصر']);
        }
    }

    public function deleteService(PurchaseInvoiceService $purchaseInvoiceService){
        if(!Auth::user()->hasPermission('Purchase Invoices','Update')){
            abort(403);
        }
        if (!$purchaseInvoiceService->invoice->is_saved){

            if($purchaseInvoiceService->invoice->total_discount > 0){
                return back()->withErrors(['error_msg'=>'فضلا إزالة الخصم قبل حذف الخدمة']);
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

                return back()->with('success_msg','تمت عملية الحذف بنجاح');
            }catch (Exception $e){
                DB::rollBack();
                return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
            }
        }else{
            return back()->withErrors(['error_msg'=>'لا يمكن حذف العنصر']);
        }
    }

    public function approvePurchaseInvoice(Request $request, PurchaseInvoice $purchaseInvoice)
    {
        if (!(
            $purchaseInvoice->is_saved && (
                (($purchaseInvoice->is_accounting_approved === null) && Auth::user()->hasPermission('Purchase Invoices Accountant Approval', 'Update')) ||
                (($purchaseInvoice->is_accounting_approved && $purchaseInvoice->is_finance_approved === null) && Auth::user()->hasPermission('Purchase Invoices Finance Approval', 'Update'))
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
            if (($purchaseInvoice->is_accounting_approved === null) && Auth::user()->hasPermission('Purchase Invoices Accountant Approval', 'Update')) {
                $purchaseInvoice->is_accounting_approved = $request->is_approved;
                $purchaseInvoice->accounting_approved_at = date('Y-m-d H:i:s');
                $purchaseInvoice->accounting_approved_by = Auth::user()->id;
                if (!$request->is_approved){
                    $purchaseInvoice->is_saved = false;
                }
                $purchaseInvoice->save();
            } elseif (($purchaseInvoice->is_accounting_approved && $purchaseInvoice->is_finance_approved === null) && Auth::user()->hasPermission('Purchase Invoices Finance Approval', 'Update')) {
                $purchaseInvoice->is_finance_approved = $request->is_approved;
                $purchaseInvoice->finance_approved_at = date('Y-m-d H:i:s');
                $purchaseInvoice->finance_approved_by = Auth::user()->id;
                $purchaseInvoice->save();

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
                }
            }
            DB::commit();

            return back()->with('success_msg', 'تم تعديل حالة الموافقة على فاتورة الشراء');
        } catch (Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error_msg' => 'فشلت عملية تعديل حالة الموافقة على فاتورة الشراء'])->withInput($request->input());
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
                return back()->withErrors(['error_msg' => 'يرجى حذف الخصم الموجود أولا'])->withInput($request->input());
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

                return back()->with('success_msg', 'تمت إضافة الخصم على فاتورة الشراء');
            } catch (Exception $e) {
                DB::rollBack();

                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة الخصم على فاتورة الشراء'])->withInput($request->input());
            }
        }else{
            return back()->withErrors(['error_msg' => 'لا يمكن إضافة خصم على فاتورة بدون محتوى'])->withInput($request->input());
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

                    return back()->with('success_msg', 'تم إلغاء الخصم على فاتورة الشراء');
                } catch (Exception $e) {
                    DB::rollBack();

                    return back()->withErrors(['error_msg' => 'فشلت عملية إلغاء الخصم على فاتورة الشراء'])->withInput($request->input());
                }
            }else{
                return back()->withErrors(['error_msg' => 'لا يمكن إضافة خصم على فاتورة بدون محتوى'])->withInput($request->input());
            }
        }else{
            return back()->withErrors(['error_msg' => 'لا يوجد خصم على الفاتورة'])->withInput($request->input());
        }
    }
}
