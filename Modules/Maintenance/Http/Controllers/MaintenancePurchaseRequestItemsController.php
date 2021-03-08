<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Maintenance\Entities\MaintenanceItem;
use Modules\Maintenance\Entities\MaintenanceEntry;
use Modules\Maintenance\Entities\MaintenancePurchaseRequest;
use Modules\Maintenance\Entities\MaintenancePurchaseRequestItem;

class MaintenancePurchaseRequestItemsController extends Controller
{
    /**
     * store request items  form for creating a new resource.
     *
     * @return Response
     */
    public function addPurchaseRequestItem(Request $request,MaintenancePurchaseRequest $purchaseRequest )
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Request Items', 'Create')) {
            abort(403);
        }
        $request->validate([
            'store_item_id' => 'required|integer|exists:maintenance_items,id',
            'quantity' => 'required|integer',
            'stock_quantity' => 'integer|nullable',
            'PRType' => 'required',
            'requestNumber' => 'required_if:PRType,maintenanceRequest|exists:maintenance_requests,id',
            'jobNumber' => 'required_if:PRType,maintenancejobOrder|exists:maintenance_job_orders,id',
        ]);

        $item_exists = MaintenancePurchaseRequestItem::where('item_id', $request->store_item_id)->where('request_id', $purchaseRequest->id)->first();
        if ($item_exists) {
            return back()->withErrors(['error_msg' => 'تمت إضافة الصنف مسبقا لطلب الشراء'])->withInput($request->input());
        }

        switch ($request->PRType) {
            case'maintenanceRequest':
                $type = $request->requestNumber;
                break;
            case'maintenancejobOrder':
                $type = $request->jobNumber;
                break;
            default:
                    $type = null;
        }
        
        $itemHistory = json_encode(MaintenanceItem::find($request->store_item_id)->entries()->take(-5)->pluck('id'));

        $items = new MaintenancePurchaseRequestItem();
        $items->request_id = $purchaseRequest->id;
        $items->item_id = $request->store_item_id;
        $items->quantity = $request->quantity.' '.$request->units;
        $items->type = $request->PRType;
        $items->type_id = $type;
        $items->stock_quantity = $request->stock_quantity ? $request->stock_quantity : 0;
        $items->item_notes = $request->item_notes;
        $items->added_by = Auth::user()->id;
        $items->item_history = $itemHistory ;
        $items->save();

        return back()->with('success_msg', 'تم إنشاء طلب الشراء بنجاح');
    }

    public function deleteItem(MaintenancePurchaseRequestItem $item)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Request Items', 'Delete')) {
            abort(403);
        }
        if (!$maintenance_request_item->purchaseRequest->is_saved) {
            if ($maintenance_request_item->delete()) {
                return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية حذف عنصر أمر الشراء']);
            }
        } else {
            return back()->withErrors(['error_msg' => 'لا يمكن حذف أمر عنصر الشراء المحفوظ']);
        }
    }

     /**
     * Ajax Request Get specified resource from Items.
     *
     * @return Response
     */
    public function itemDetails(Request $request,MaintenanceItem $item)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Read')) {
            abort(403);
        }
        $item = $item->load(['itemPrimaryUnit', 'itemSecondaryUnit']);

        return response()->json($item);
    }
     /**
     * Ajax Request Get specified resource from Items.
     *
     * @return Response
     */
    public function itemHistory(Request $request, MaintenancePurchaseRequestItem $item)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Read')) {
            abort(403);
        }
        $itemHistory = json_decode($item->item_history) ; 
        if ($itemHistory) {
            $entries = MaintenanceEntry::find($itemHistory)->load(['MaintenanceInvoice.supplier','item.itemPrimaryUnit','item.itemSecondaryUnit']);
            return response()->json($entries);
        }
        else{
            return response('Not Found', 404);
        }
    }
}
