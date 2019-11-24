<?php

namespace Modules\KitchenInventory\Http\Controllers;

use function count;
use function dd;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\KitchenInventory\Entities\KitchenEntry;
use Modules\KitchenInventory\Entities\KitchenInvoice;
use Modules\KitchenInventory\Entities\KitchenItem;
use Modules\KitchenInventory\Entities\KitchenItemUnit;
use Modules\KitchenInventory\Entities\KitchenQuantity;
use Modules\KitchenInventory\Entities\KitchenRequest;
use Modules\KitchenInventory\Entities\KitchenRequestItem;
use Modules\KitchenInventory\Entities\KitchenSupplier;
use Modules\Vms\Entities\PurchaseInvoice;

class KitchenInvoicesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
//        if(!Auth::user()->hasPermission('Kitchen Invoices','Read') && !Auth::user()->hasPermission('Kitchen Invoices','Create')){
//            abort(403);
//        }
        $purchaseInvoices   = KitchenInvoice::with(['supplier','user'])->get();
        $suppliers          = KitchenSupplier::all();
        $pageTitle          = 'فواتير المشتريات';
        return view('kitcheninventory::invoice.index',compact(['pageTitle','purchaseInvoices','suppliers']));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    /*public function create()
    {
        return view('kitcheninventory::create');
    }*/

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
//        if(!Auth::user()->hasPermission('Kitchen Invoices','Create')){
//            abort(403);
//        }
        $request->validate([
            'invoice_number'        => 'required|string',
            'invoice_date'          => 'required|date',
            'supplier_id'           => 'required|integer|exists:kitchen_suppliers,id',
            'invoice_attachment'    => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:1024',
            'invoice_notes'         => 'string|nullable'
        ]);

        $purchaseInvoice_exists = KitchenInvoice::where([
            'invoice_number'    => $request->invoice_number,
            'supplier_id'       => $request->supplier_id
        ])->get();
        if(count($purchaseInvoice_exists)){
            return back()->withErrors(['error_msg'=>'تمت إضافة هذة الفاتورة مسبقا']);
        }
        $filePath = $request->file('invoice_attachment')->store('public/kitchen_invoices');
        if($filePath){
            $purchaseInvoice = new KitchenInvoice([
                'invoice_number'        => $request->invoice_number,
                'invoice_date'          => $request->invoice_date,
                'supplier_id'           => $request->supplier_id,
                'invoice_attachment'    => $filePath,
                'invoice_notes'         => $request->invoice_notes,
                'added_by'              => Auth::user()->id
            ]);

            if($purchaseInvoice->save()){
                return redirect('kitcheninventory/Invoices/'.$purchaseInvoice->id)->with('success_msg','تمت عملية إضافة الفاتورة بنجاح');
            }else{
                return back()->withErrors(['error_msg'=>'فشلت عملية إضافة الفاتورة']);
            }
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية إضافة المرفق']);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show(KitchenInvoice $purchaseInvoice)
    {
//        if(!Auth::user()->hasPermission('Kitchen Invoices','Read')){
//            abort(403);
//        }
        $pageTitle  = 'محتويات فاتورة المشتريات';
        $storeItems = KitchenItem::with(['itemPrimaryUnit','itemSecondaryUnit'])->get();
        $units      = KitchenItemUnit::all();
        $requests   = KitchenRequest::where('is_approved','=','1')->latest()->get();
        $purchaseInvoice->load([
            'items.kitchenItem.itemPrimaryUnit',
            'items.kitchenItem.itemSecondaryUnit',
            'items.kitchenRequest',
        ]);

//        dd($purchaseRequest->items);

//        dd(compact(['pageTitle','purchaseInvoice','storeItems','units']));
        return view('kitcheninventory::invoice.show',compact(['pageTitle','purchaseInvoice','storeItems','units','requests']));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(KitchenInvoice $purchaseInvoice)
    {
//        if(!Auth::user()->hasPermission('Kitchen Invoices','Update')){
//            abort(403);
//        }
        $pageTitle  = 'تعديل بيانات فاتورة مشتريات';
        $suppliers  = KitchenSupplier::all();
        return view('kitcheninventory::invoice.edit',compact(['pageTitle','purchaseInvoice','suppliers']));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, KitchenInvoice $purchaseInvoice)
    {
//        if(!Auth::user()->hasPermission('Kitchen Invoices','Update')){
//            abort(403);
//        }
        $request->validate([
            'invoice_number'        => 'required|string',
            'invoice_date'          => 'required|date',
            'supplier_id'           => 'required|integer|exists:kitchen_suppliers,id',
            'invoice_attachment'    => 'sometimes|required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:1024',
            'invoice_notes'         => 'string|nullable'
        ]);

        $purchaseInvoice_exists = KitchenInvoice::where([
            'invoice_number' => $request->invoice_number,
            'supplier_id'   => $request->supplier_id
        ])->where('id','!=',$purchaseInvoice->id)->get();
        if(count($purchaseInvoice_exists)){
            return back()->withErrors(['error_msg'=>'تمت إضافة هذة الفاتورة مسبقا']);
        }


        if($request->hasFile('invoice_attachment')){
            $filePath = $request->file('invoice_attachment')->store('public/kitchen_invoices');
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
            return redirect('kitcheninventory/Invoices')->with('success_msg','تمت عملية تعديل الفاتورة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية إضافة الفاتورة']);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(KitchenInvoice $purchaseInvoice)
    {
//        if(!Auth::user()->hasPermission('Kitchen Invoices','Delete')){
//            abort(403);
//        }
        if($purchaseInvoice->delete()){
            return back()->with('success_msg','تمت عملية حذف الفاتورة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف الفاتورة']);
        }
    }

    public function downloadInvoiceAttachment(KitchenInvoice $purchaseInvoice)
    {
//        if(!Auth::user()->hasPermission('Kitchen Invoices','Read')){
//            abort(403);
//        }
        return Storage::download($purchaseInvoice->invoice_attachment);
    }

    /**
     *
     **/
    public function addPurchaseInvoiceItem(Request $request,KitchenInvoice $purchaseInvoice)
    {
//        if(!Auth::user()->hasPermission('Kitchen Invoices','Update')){
//            abort(403);
//        }
        $request->validate([
            'item_id'                   => 'required|integer|exists:kitchen_items,id',
            'request_id'                => 'required|integer|exists:kitchen_requests,id',
//            'invoice_id'                => 'required|integer|exists:kitchen_invoices,id',
            'primary_unit_quantity'     => 'required|numeric|min:1',
            'unit_quantity_coefficient' => 'required|numeric|min:1',
            'secondary_unit_quantity'   => [
                'required',
                'numeric',
                'min:1',
                'required_with:primary_unit_quantity,unit_quantity_coefficient',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value != ($request->primary_unit_quantity*$request->unit_quantity_coefficient)) {
                        $fail($attribute.' is not correct');
                    }
                }
            ],
            'primary_unit_price'        => 'required|numeric|min:1',
            'secondary_unit_price'      => [
                'required',
                'numeric',
                'min:1',
                'required_with:primary_unit_quantity,primary_unit_price,secondary_unit_quantity',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value != ($request->primary_unit_quantity * $request->primary_unit_price / $request->secondary_unit_quantity)) {
                        $fail($attribute.' is not correct');
                    }
                }
            ],
            'expiry_date'               => 'date|nullable',
            'total_price'               => [
                'required',
                'numeric',
                'min:1',
                'required_with:primary_unit_quantity,primary_unit_price',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value != ($request->primary_unit_quantity*$request->primary_unit_price)) {
                        $fail($attribute.' is not correct');
                    }
                }
            ],
            'entry_notes'    => 'string|nullable'
        ]);

//        $purchaseRequest = KitchenRequest::findOrFail($request->request_id);
        $purchase_items = KitchenRequestItem::where([
            'request_id'=>$request->request_id,
            'item_id'   =>$request->item_id
        ])->get();
        if(! count($purchase_items)){
            return back()->withErrors(['error_msg'=>'هذا الصنف غير موجود فى طلب الشراء المختار']);
        }

        $item_exists = $purchaseInvoice->items()->where('item_id','=',$request->item_id)->get();

        if(count($item_exists)){
            return back()->withErrors(['error_msg'=>'تمت إضافة الصنف مسبقا للفاتورة'])->withInput($request->input());
        }

        $item = new KitchenEntry([
            'item_id'                   =>  $request->item_id,
            'request_id'                =>  $request->request_id,
            'invoice_id'                =>  $purchaseInvoice->id,
            'primary_unit_quantity'     =>  $request->primary_unit_quantity,
            'unit_quantity_coefficient' =>  $request->unit_quantity_coefficient,
            'secondary_unit_quantity'   =>  $request->secondary_unit_quantity,
            'primary_unit_price'        =>  $request->primary_unit_price,
            'secondary_unit_price'      =>  $request->secondary_unit_price,
            'total_price'               =>  $request->total_price,
            'expiry_date'               =>  $request->expiry_date,
            'item_notes'                =>  $request->item_notes,
            'added_by'                  => Auth::user()->id
        ]);

        $purchaseInvoice->total_amount =  $purchaseInvoice->total_amount + ($request->total_price);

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

    public function deletePurchaseInvoiceItem(KitchenEntry $purchaseInvoiceItem){
//        if(!Auth::user()->hasPermission('Kitchen Invoices','Update')){
//            abort(403);
//        }
        $purchaseInvoiceItem->kitchenInvoice->total_amount -= $purchaseInvoiceItem->total_price;

        try{
            DB::beginTransaction();
            $purchaseInvoiceItem->kitchenInvoice->save();
            $purchaseInvoiceItem->delete();
            DB::commit();

            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }catch (Exception $e){
            DB::rollBack();
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }

    public function savePurchaseInvoice(Request $request,KitchenInvoice $purchaseInvoice)
    {
//        if(!Auth::user()->hasPermission('Kitchen Invoices','Update')){
//            abort(403);
//        }
        $request->validate([
            'invoice_notes' => 'string|nullable'
        ]);
        if(count($purchaseInvoice->items) < 1){
            return back()->withErrors(['error_msg'=>'لم تتم إضافة أى أصناف للفاتورة']);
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

    public function approveKitchenInvoice(Request $request,KitchenInvoice $purchaseInvoice)
    {
        if(!(
                $purchaseInvoice->is_saved && (
                (($purchaseInvoice->is_accounting_approved === null)    /*&& Auth::user()->hasPermission('Kitchen Invoice Account Approval','Update')*/) ||
                (($purchaseInvoice->is_accounting_approved              && $purchaseInvoice->is_finance_approved === null)        /*&& Auth::user()->hasPermission('Kitchen Invoice Finance Approval','Update')*/)
            )
            )
        ){

            abort(403);
        }

        /*if(!Auth::user()->hasPermission('Purchase Requests','Update')){
            abort(403);
        }*/

        $request->validate([
            'is_approved' => 'required|boolean'
        ]);
        try{
            DB::beginTransaction();
            if(($purchaseInvoice->is_accounting_approved === null) /*&& Auth::user()->hasPermission('Kitchen Invoice Account Approval','Update')*/){
                /*if($purchaseInvoice->is_accounting_approved){
                    return back()->withErrors(['error_msg'=>'تم تعديل حالة الموافقة على طلب الشراء من قبل محاسب المطبخ مسبقا']);
                }*/
                $purchaseInvoice->is_accounting_approved = $request->is_approved;
                $purchaseInvoice->accounting_approved_at = date('Y-m-d H:i:s');
                $purchaseInvoice->accounting_approved_by = Auth::user()->id;
                $purchaseInvoice->save();

            }else if(($purchaseInvoice->is_accounting_approved && $purchaseInvoice->is_finance_approved === null) /*&& Auth::user()->hasPermission('Kitchen Invoice Finance Approval','Update')*/){
                /*if($purchaseInvoice->is_finance_approved){
                    return back()->withErrors(['error_msg'=>'تم تعديل حالة الموافقة على طلب الشراء من قبل المالية مسبقا']);
                }*/
                $purchaseInvoice->is_finance_approved = $request->is_approved;
                $purchaseInvoice->finance_approved_at = date('Y-m-d H:i:s');
                $purchaseInvoice->finance_approved_by = Auth::user()->id;
                $purchaseInvoice->save();

                $entries = $purchaseInvoice->items;
                foreach ($entries as $entry){
                    $entry->is_approved = $request->is_approved;
                    $entry->save();
                    if($request->is_approved){
                        KitchenQuantity::create([
                            'entry_id'                      => $entry->id,
                            'item_id'                       => $entry->kitchenItem->id,
                            'available_primary_quantity'    => $entry->primary_unit_quantity,
                            'available_secondary_quantity'  => $entry->secondary_unit_quantity
                        ]);
                    }
                }
            }
            DB::commit();

            return back()->with('success_msg','تم تعديل حالة الموافقة على فاتورة الشراء');
        }catch (Exception $e){
            DB::rollBack();
            return back()->withErrors(['error_msg'=>'فشلت عملية تعديل حالة الموافقة فاتورة الشراء'])->withInput($request->input());
        }

        /*if($purchaseInvoice->save()){
            return back()->with(['success_msg'=>'تم تعديل حالة الموافقة على فاتورة الشراء']);
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية تعديل حالة الموافقة فاتورة الشراء']);
        }*/
    }

}
