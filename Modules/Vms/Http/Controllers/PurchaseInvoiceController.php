<?php

namespace Modules\Vms\Http\Controllers;

use function back;
use function count;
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
use Modules\Vms\Entities\StoreItem;
use Modules\Vms\Entities\StoreItemUnit;
use Modules\Vms\Entities\StoreSupplier;
use function redirect;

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
        $purchaseInvoices   = PurchaseInvoice::with(['supplier','user'])->get();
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
            'invoice_attachment'    => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:1024',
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
                return redirect('vms/PurchaseInvoices/'.$purchaseInvoice->id)->with('success_msg','تمت عملية إضافة الفاتورة بنجاح');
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
            'store_item_id' => 'required|integer|exists:store_items,id',
            'quantity'      => 'required|numeric|min:0.01',
//            'quantity'      => 'required|integer|min:1',
            'unit_price'    => 'required|numeric|min:0.01',
            'total_price'   => [
                'required',
                'numeric',
                'required_with:quantity,unit_price',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value != ($request->quantity*$request->unit_price)) {
                        $fail($attribute.' is not correct');
                    }
                }
            ],
            'item_notes'    => 'string|nullable'
        ]);

        $item_exists = $purchaseInvoice->items()->where('store_item_id','=',$request->store_item_id)->get();

        if(count($item_exists)){
            return back()->withErrors(['error_msg'=>'تمت إضافة الصنف مسبقا للفاتورة'])->withInput($request->input());
        }

        $item_store_quantity = intval(StoreItem::find($request->store_item_id)->itemQuantities()->sum('available_quantity'));
        $item = new PurchaseInvoiceItem([
            'invoice_id'    =>  $purchaseInvoice->id,
            'store_item_id' =>  $request->store_item_id,
            'quantity'      =>  $request->quantity,
            'unit_price'    =>  $request->unit_price,
            'total_price'   =>  $request->quantity*$request->unit_price,
            'item_notes'        =>  $request->item_notes,
            'added_by'          => Auth::user()->id
        ]);

        $purchaseInvoice->total_amount =  $purchaseInvoice->total_amount + ($request->quantity * $request->unit_price);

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
            'service_description'   => 'required|string',
            'unit_id'               => 'required|integer|exists:store_item_units,id',
            'quantity'              => 'required|integer|min:1',
            'unit_price'            => 'required|numeric|min:0.01',
            'total_price'           => [
                'required',
                'numeric',
                'required_with:quantity,unit_price',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value != ($request->quantity*$request->unit_price)) {
                        $fail($attribute.' is not correct');
                    }
                }
            ],
            'service_notes'         => 'string|nullable'
        ]);

        $item_exists = $purchaseInvoice->services()->where('service_description','=',$request->service_description)->get();

        if(count($item_exists)){
            return back()->withErrors(['error_msg'=>'تمت إضافة الخدمة مسبقا للفاتورة'])->withInput($request->input());
        }

        $service = new PurchaseInvoiceService([
            'invoice_id'            =>  $purchaseInvoice->id,
            'service_description'   =>  $request->service_description,
            'unit_id'               =>  $request->unit_id,
            'vehicle_id'            =>  $request->vehicle_id,
            'quantity'              =>  $request->quantity,
            'unit_price'            =>  $request->unit_price,
            'total_price'           =>  $request->quantity*$request->unit_price,
            'service_notes'         =>  $request->service_notes,
            'added_by'              => Auth::user()->id
        ]);

        $purchaseInvoice->total_amount =  $purchaseInvoice->total_amount + ($request->quantity * $request->unit_price);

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
        $pageTitle  = 'محتويات فاتورة المشتريات';
        $storeItems = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit'])->get();
//        $vehicles   = Vehicle::where('vehicle_ownership_status_id','!=',3)->latest()->get();
        $units      = StoreItemUnit::all();
        $purchaseInvoice->load([
            'items.storeItem.itemType',
            'items.storeItem.itemTrademark',
            'items.storeItem.itemUnit',
            'services.unit'
        ]);

//        dd($purchaseRequest->items);

//        dd($purchaseRequest);
        return view('vms::invoice.show',compact(['pageTitle','purchaseInvoice','storeItems'/*,'vehicles'*/,'units']));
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
            'invoice_attachment'    => 'sometimes|required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:1024',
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
            return redirect('vms/PurchaseInvoices')->with('success_msg','تمت عملية تعديل الفاتورة بنجاح');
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
        if($purchaseInvoice->delete()){
            return back()->with('success_msg','تمت عملية حذف الفاتورة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف الفاتورة']);
        }
    }

    public function deleteItem(PurchaseInvoiceItem $purchaseInvoiceItem){
        if(!Auth::user()->hasPermission('Purchase Invoices','Update')){
            abort(403);
        }
        $purchaseInvoiceItem->invoice->total_amount -= $purchaseInvoiceItem->total_price;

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
    }

    public function deleteService(PurchaseInvoiceService $purchaseInvoiceService){

        if(!Auth::user()->hasPermission('Purchase Invoices','Update')){
            abort(403);
        }
        $purchaseInvoiceService->invoice->total_amount -=  $purchaseInvoiceService->total_price;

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
    }
}
