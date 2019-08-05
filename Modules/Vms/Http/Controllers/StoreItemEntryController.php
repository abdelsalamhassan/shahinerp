<?php

namespace Modules\Vms\Http\Controllers;

use function back;
use function count;
use function dd;
use function floatval;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use function intval;
use Modules\Vms\Entities\PurchaseInvoiceItem;
use Modules\Vms\Entities\PurchaseRequest;
use Modules\Vms\Entities\PurchaseRequestItem;
use Modules\Vms\Entities\StoreItem;
//use Modules\Vms\Entities\StoreItemType;
use Modules\Vms\Entities\StoreItemEntry;
use Modules\Vms\Entities\StoreItemEntryQuantityLog;
use Modules\Vms\Entities\StoreItemIssue;
use Modules\Vms\Entities\StoreItemQuantity;
use Modules\Vms\Entities\StorePurchaseRequester;
use Modules\Vms\Entities\StorePurchaseRequest;
use Modules\Vms\Entities\PurchaseInvoice;
use Modules\Vms\Entities\StoreSupplier;
use Modules\Vms\Entities\Vehicle;


class StoreItemEntryController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Store Entries','Read') && !Auth::user()->hasPermission('Store Entries','Create')){
            abort(403);
        }
        $storeItems     = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit','user'])->latest()->get();
        $requesters     = StorePurchaseRequester::latest()->get();
        $requests       = PurchaseRequest::where('is_approved','=','1')->latest()->get();
        $invoices       = PurchaseInvoice::with('supplier')->where('is_saved','=',1)->latest()->get();
//        $suppliers      = StoreSupplier::latest()->get();
        $vehicles       = Vehicle::where('is_external_vehicle','=',false)->where('vehicle_ownership_status_id','!=',3)->latest()->get();
        $storeEntries   = StoreItemEntry::with(['storeItem','vehicle','user','purchaseRequester','purchaseRequest','purchaseInvoice.supplier'])->latest()->get();
        $pageTitle      = 'مدخلات المستودع';
        return view('vms::storeEntries.index',compact(['pageTitle','storeEntries','storeItems','requesters','requests','invoices','vehicles']));//,'suppliers'
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Store Entries','Create')){
            abort(403);
        }
        $request->validate([
            'store_item_id'         => 'required|integer|exists:store_items,id',
            'purchase_requester_id' => 'required|integer|exists:store_purchase_requesters,id',
            'purchase_request_id'   => 'required|integer|exists:purchase_requests,id',
            'purchase_invoice_id'   => 'required|integer|exists:purchase_invoices,id',
            'vehicle_id'            => 'nullable|integer|exists:vehicles,id',
//            'supplier_id'           => 'required|integer|exists:store_suppliers,id',
            'quantity'              => 'required|integer|min:1',
            'entry_attachment'      => 'sometimes|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:1024',
            'entry_notes'           => 'string|nullable'
        ]);

        $purchaseRequestItem = PurchaseRequestItem::where([
            'store_item_id' =>$request->store_item_id,
            'request_id'    =>$request->purchase_request_id,
        ])->first();
        $purchaseInvoiceItem = PurchaseInvoiceItem::where([
            'store_item_id' =>$request->store_item_id,
            'invoice_id'    =>$request->purchase_invoice_id,
        ])->first();
        $invoicePrevQuantity = intval(StoreItemEntry::where([
            'store_item_id'         => $request->store_item_id,
            'purchase_invoice_id'   => $request->purchase_invoice_id
        ])->sum('quantity'));

        if(!$purchaseRequestItem){
            return back()->withErrors(['error_msg'=>'الصنف غير موجود فى طلب الشراء المختار'])->withInput($request->input());
        }elseif(!$purchaseInvoiceItem){
            return back()->withErrors(['error_msg'=>'الصنف غير موجود فى فاتورة الشراء المختارة'])->withInput($request->input());
        }elseif($purchaseInvoiceItem->quantity < ($invoicePrevQuantity + $request->quantity)){
            return back()->withErrors(['error_msg'=>'مجموع الكمية المدخلة من الصنف أعلى من الكمية الموجودة على الفاتورة'])->withInput($request->input());
        }
        $filePath = null;


        if($request->hasFile('entry_attachment')){
            $filePath = $request->file('entry_attachment')->store('public/store_entries_attchments');
            if(!$filePath){
                return back()->withErrors(['error_msg'=>'فشلت عملية إضافة المرفق']);
            }
        }

        try{
            DB::beginTransaction();

            $quantityLog = StoreItemQuantity::where([
                ['store_item_id','=',$request->store_item_id],
                ['available_quantity','>',0]
            ])->get();

            $itemEntry = new StoreItemEntry([
                'store_item_id'         => $request->store_item_id,
                'purchase_requester_id' => $request->purchase_requester_id,
                'purchase_request_id'   => $request->purchase_request_id,
                'purchase_invoice_id'   => $request->purchase_invoice_id,
                'vehicle_id'            => $request->vehicle_id,
                'quantity'              => $request->quantity,
                'unit_price'            => $purchaseInvoiceItem->unit_price,
                'total_price'           => $request->quantity*$purchaseInvoiceItem->unit_price,
                'entry_attachment'      => $filePath,
                'entry_notes'           => $request->entry_notes,
                'added_by'              => Auth::user()->id
            ]);

            $itemEntry->save();

            $quantityLogData = [];
            if(count($quantityLog)){
                foreach($quantityLog as $item){
                    $quantityLogData[] = new StoreItemEntryQuantityLog([
                        'quantity_id'           => $item->id,
                        'store_item_id'         => $item->store_item_id,
                        'store_item_entry_id'   => $item->store_item_entry_id,
                        'vehicle_id'            => $item->vehicle_id,
                        'entry_quantity'        => $item->entry_quantity,
                        'available_quantity'    => $item->available_quantity,
                        'entry_unit_price'      => $item->entry_unit_price,
                        'avg_unit_price'        => $item->avg_unit_price,
                        'parent_quantity_id'    => $item->parent_quantity_id,
                        'added_by'              => Auth::user()->id
                    ]);
                }
                $itemEntry->quantitiesLog()->saveMany($quantityLogData);
            }

            $quantity = new StoreItemQuantity([
                'store_item_id'         => $request->store_item_id,
                'vehicle_id'            => $request->vehicle_id,
                'entry_quantity'        => $request->quantity,
                'available_quantity'    => $request->quantity,
                'entry_unit_price'      => $purchaseInvoiceItem->unit_price,
                'avg_unit_price'        => $purchaseInvoiceItem->unit_price,
                'added_by'              => Auth::user()->id
            ]);
            $itemEntry->storeQuantity()->save($quantity);

            if(!$request->vehicle_id){

                $total_free = StoreItemQuantity::where([
                    ['store_item_id','=',$request->store_item_id],
                    ['available_quantity','>',0]
                ])->whereNull('vehicle_id')->select(DB::raw('sum(available_quantity*avg_unit_price) as total_price, sum(available_quantity) as total_quantity'))->get()[0];


                $totalQuantity  = intval($total_free->total_quantity);
                $totalPrice     = floatval($total_free->total_price);
                $avg_price      = floatval($totalPrice / $totalQuantity);

                StoreItemQuantity::where([
                    ['store_item_id','=',$request->store_item_id],
                    ['available_quantity','>',0]
                ])->whereNull('vehicle_id')->update(['avg_unit_price' => $avg_price]);
            }

            DB::commit();

            return back()->with('success_msg','تمت عملية إدخال المواد بنجاح');
        }catch (Exception $e){
            DB::rollBack();
            return back()->withErrors(['error_msg'=>'فشلت عملية إضافة المواد']);
        }

        /*dd([
            'qty'       => $quantityLog,
            'request'   => $purchaseRequestItem,
            'invoice'   => $purchaseInvoiceItem
        ]);*/
    }

    public function downloadEntryAttachment(StoreItemEntry $storeItemEntry)
    {
        if(!Auth::user()->hasPermission('Store Entries','Read')){
            abort(403);
        }
        return Storage::download($storeItemEntry->entry_attachment);
    }

    public function uploadEntryAttachment(Request $request, StoreItemEntry $storeItemEntry){
        if(!Auth::user()->hasPermission('Store Entries','Update')){
            abort(403);
        }
        $request->validate([
            'add_entry_attachment' => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:1024'
        ]);

        if($storeItemEntry->entry_attachment){
            return back()->withErrors(['error_msg'=>'تم رفع المرفق سابقا']);
        }

        $filePath = $request->file('add_entry_attachment')->store('public/store_entries_attchments');
        if(!$filePath){
            return back()->withErrors(['error_msg'=>'فشلت عملية رفع الملف المرفق']);
        }

        $storeItemEntry->entry_attachment = $filePath;
        if($storeItemEntry->save()){
            return back()->with('success_msg','تمت عملية إرفاق الملف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية إضافة المرفق']);
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    /*public function edit()
    {
        return view('vms::edit');
    }*/

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    /*public function update(Request $request)
    {
    }*/

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(StoreItemEntry $storeItemEntry)
    {
        if(!Auth::user()->hasPermission('Store Entries','Delete')){
            abort(403);
        }
        if($storeItemEntry->vehicle_id){
            $quantity = $storeItemEntry->storeQuantity;
            if($quantity->available_quantity == $storeItemEntry->quantity && $quantity->vehicle_id == $storeItemEntry->vehicle_id && $quantity->avg_unit_price == $storeItemEntry->unit_price){
                try{
                    DB::beginTransaction();
                    $storeItemEntry->quantitiesLog()->delete();
                    $storeItemEntry->storeQuantity()->delete();
                    $storeItemEntry->delete();
                    DB::commit();

                    return back()->with('success_msg','تمت عملية الحذف بنجاح');
                }catch (Exception $e){
                    DB::rollBack();
                    return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
                }
            }else{
                return back()->withErrors(['error_msg'=>'يرجى إلغاء عمليات الإخراج والتأكد من عدم إجراء تعديل أو حجز على عملية الإدخال']);
            }
        }else{
            $quantityLogs   = $storeItemEntry->quantitiesLog()->whereNull('vehicle_id')->get();
            $issues_after   = StoreItemIssue::whereHas('issueQuantities', function($query){
                $query->whereNull('vehicle_id');
            })->where('store_item_id','=',$storeItemEntry->store_item_id)
                ->where('created_at','>',$storeItemEntry->created_at)
                ->get();
            $entries_after  = StoreItemEntry::where('store_item_id','=',$storeItemEntry->store_item_id)->where('created_at','>',$storeItemEntry->created_at)->whereNull('vehicle_id')->get();

            if(count($issues_after) > 0 || count($entries_after) > 0 ){
                return back()->withErrors(['error_msg'=>'يرجى إلغاء عمليات الإخراج و الإدخال التالية لعملية الإدخال المراد حذفها']);
            }else{
                try{
                    DB::beginTransaction();
                    foreach ($quantityLogs as $quantityLog){
                        StoreItemQuantity::where('id','=',$quantityLog->quantity_id)->update(['avg_unit_price'=>$quantityLog->avg_unit_price]);
                    }
                    $storeItemEntry->quantitiesLog()->delete();
                    $storeItemEntry->storeQuantity()->delete();
                    $storeItemEntry->delete();
                    DB::commit();

                    return back()->with('success_msg','تمت عملية الحذف بنجاح');
                }catch (Exception $e){
                    DB::rollBack();
                    return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
                }
            }
        }
    }
}
