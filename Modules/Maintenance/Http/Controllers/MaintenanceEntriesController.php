<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Maintenance\Entities\MaintenanceEntry;
use Modules\Maintenance\Entities\MaintenanceInvoice;
use Modules\Maintenance\Entities\MaintenanceItem;
use Modules\Maintenance\Entities\MaintenanceRequest;
use Modules\Maintenance\Entities\MaintenancePurchaseRequestItem;
use Illuminate\Support\Facades\DB;
use Modules\Maintenance\Entities\MaintenanceShelve;

class MaintenanceEntriesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Maintenance Store Entries', 'Read')) {
            abort(403);
        }
        $pageTitle = 'Maintenance Entries';
        $entries = MaintenanceEntry::whereHas(
            'MaintenanceInvoice', function ($query) {
                $query->where('is_finance_approved', 1);
            }
        )->with(['item', 'PurchaseRequest', 'MaintenanceInvoice'])->get();
        $maintenance_requests = MaintenanceRequest::with(['machine'])->get();

        return view('maintenance::entries.index', compact('pageTitle', 'entries', 'maintenance_requests'));
    }

    /**
     * Show the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show(MaintenanceEntry $entry)
    {
        if (!Auth::user()->hasPermission('Maintenance Store Entries', 'Read')) {
            abort(403);
        }
        $pageTitle = 'Entry Transactions';
        $entry = $entry->load(['issues', 'allocations']);

        return view('maintenance::entries.details', compact('pageTitle', 'entry'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function addInvoiceItem(Request $request, MaintenanceInvoice $purchaseInvoice)
    {
        if (!Auth::user()->hasPermission('Maintenance Invoice Items', 'Create')) {
            abort(403);
        }
        $request->validate([
            'item_id' => 'required|integer|exists:maintenance_items,id',
            'request_id' => 'nullable|integer|exists:maintenance_purchase_requests,id',
            'storage' => 'required|integer|exists:maintenance_storages,id',
            'shelve' => 'required|integer|exists:maintenance_shelves,id',
            'primary_unit_quantity' => 'required|numeric|min:0.0001',
            'pr_paper_serial' => 'required|numeric',
            'unit_quantity_coefficient' => 'required|numeric|min:0.0001',
            'secondary_unit_quantity' => [
                'required',
                'numeric',
                'min:0.0001',
                'required_with:primary_unit_quantity,unit_quantity_coefficient',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value != ($request->primary_unit_quantity * $request->unit_quantity_coefficient)) {
                        $fail($attribute.' is not correct');
                    }
                },
            ],
            'primary_unit_price' => 'required|numeric|min:0.0001',
            'secondary_unit_price' => [
                'required',
                'numeric',
                'min:0.0001',
                'required_with:primary_unit_quantity,primary_unit_price,secondary_unit_quantity',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value != ($request->primary_unit_quantity * $request->primary_unit_price / $request->secondary_unit_quantity)) {
                        $fail($attribute.' is not correct');
                    }
                },
            ],
            'expiry_date' => 'date|nullable',
            'total_price' => [
                'required',
                'numeric',
                'min:0.0001',
                'required_with:primary_unit_quantity,primary_unit_price',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value != ($request->primary_unit_quantity * $request->primary_unit_price)) {
                        $fail($attribute.' is not correct');
                    }
                },
            ],
            'entry_notes' => 'string|nullable',
        ]);

        //////////////////////////////// Forcing Items to Purchase Request /////////////////////

        // Below code has been commented to
        // if ($request->request_id) {
        //     $purchase_items = MaintenancePurchaseRequestItem::where([
        //         'request_id' => $request->request_id,
        //         'item_id' => $request->item_id,
        //     ])->get();
        //     if (!count($purchase_items)) {
        //         return back()->withErrors(['error_msg' => 'هذا الصنف غير موجود فى طلب الشراء المختار']);
        //     }
        // }

        ////////////////////////////////  item Convertion Rate for Units  /////////////////////

        $item = MaintenanceItem::find($request->item_id);
        if ($item->item_primary_unit_id != $item->item_secondary_unit_id && $request->unit_quantity_coefficient <= 1) {
            return back()->withErrors(['error_msg' => 'معامل التحويل يجب أن يكون أكبر من 1 لأن وحدات التخزين مختلفة']);
        } elseif ($item->item_primary_unit_id == $item->item_secondary_unit_id && $request->unit_quantity_coefficient != 1) {
            return back()->withErrors(['error_msg' => 'معامل التحويل يجب أن تساوى 1 لأن وحدات التخزين متطابقة']);
        }

        //////////////////////////////// Dublicate item in Invoice /////////////////////
        $item_exists = $purchaseInvoice->entryItems()->where('item_id', '=', $request->item_id)->get();
        if (count($item_exists)) {
            return back()->withErrors(['error_msg' => 'تمت إضافة الصنف مسبقا للفاتورة'])->withInput($request->input());
        }
        $code = date('Y').date('m').str_pad(1 + MaintenanceEntry::withTrashed()->where('created_at', 'like', date('Y-m').'-%')->count(), 5, '0', STR_PAD_LEFT);
        $item_description = MaintenanceItem::find($request->item_id)->item_description;

        dd("Calculate Vat && Discount First",$_POST);


        $entry = new MaintenanceEntry([
            'code' => $code,
            'entry_code' => $item_description.' '.$code,
            'item_id' => $request->item_id,
            'request_id' => $request->request_id,
            'invoice_id' => $purchaseInvoice->id,
            'primary_unit_quantity' => $request->primary_unit_quantity,
            'unit_quantity_coefficient' => $request->unit_quantity_coefficient,
            'secondary_unit_quantity' => $request->secondary_unit_quantity,
            'primary_unit_price' => $request->primary_unit_price,
            'secondary_unit_price' => $request->secondary_unit_price,
            'total_price' => $request->total_price,
            'expiry_date' => $request->expiry_date,
            'item_notes' => $request->item_notes,
            'added_by' => Auth::user()->id,
            'storage_id' => $request->storage,
            'shelve_id' => $request->shelve,
            'pr_paper_serial' => $request->pr_paper_serial,
            'status' => $request->status ? $request->status :false ,
        ]);

        $purchaseInvoice->total_amount = $purchaseInvoice->total_amount + ($request->total_price);

        try {
            DB::beginTransaction();
            $entry->save();
            $entry->entryTaxes()->attach($request->tax);
            $purchaseInvoice->save();
            DB::commit();

            return back()->with('success_msg', 'تمت عملية إضافة الصنف بنجاح');
        } catch (Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error_msg' => 'فشلت عملية إضافة الصنف'])->withInput($request->input());
        }

        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return Response
     */
    public function deleteInvoiceItem(MaintenanceEntry $invoiceItem)
    {
        if (!(Auth::user()->hasPermission('Maintenance Invoice Items', 'Delete'))) {
            abort(403);
        }else if($invoiceItem->maintenanceInvoice->is_saved){
            return back()->withErrors(['error_msg' => 'You Can not Delete Saved Invoice']);

        }
        $invoiceItem->maintenanceInvoice->total_amount -= $invoiceItem->total_price;

        try {
            DB::beginTransaction();
            $invoiceItem->maintenanceInvoice->save();
            $invoiceItem->delete();
            DB::commit();

            return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
        } catch (Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error_msg' => 'فشلت عملية حذف العنصر']);
        }
    }

    public function getByStorage(Request $request)
    {
        $shelves = MaintenanceShelve::where('maintenance_storage_id', $request->storage)->get();
        return response()->json($shelves);
    }
}
