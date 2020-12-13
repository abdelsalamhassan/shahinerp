<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Maintenance\Entities\MaintenancePurchaseRequest;
use Modules\Maintenance\Entities\MaintenancePurchaseRequestItem;

class MaintenancePurchaseRequestItemsController extends Controller
{
    /**
     * store request items  form for creating a new resource.
     *
     * @return Response
     */
    public function addPurchaseRequestItem(Request $request, $id )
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

        $item_exists = MaintenancePurchaseRequestItem::where('item_id', $request->store_item_id)->where('request_id', $id)->first();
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

        $items = new MaintenancePurchaseRequestItem();
        $items->request_id = $id;
        $items->item_id = $request->store_item_id;
        $items->quantity = $request->quantity.' '.$request->units;
        $items->type = $request->PRType;
        $items->type_id = $type;
        $items->stock_quantity = $request->stock_quantity ? $request->stock_quantity : 0;
        $items->item_notes = $request->item_notes;
        $items->added_by = Auth::user()->id;
        $items->save();

        return back()->with('success_msg', 'تم إنشاء طلب الشراء بنجاح');
    }

    public function deleteItem(MaintenancePurchaseRequestItem $maintenance_request_item)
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
}
