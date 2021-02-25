<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Maintenance\Entities\MaintenanceEntry;
use Modules\Maintenance\Entities\MaintenanceItem;
use Modules\Maintenance\Entities\maintenanceJobOrder;
use Modules\Maintenance\Entities\MaintenanceMachine;
use Modules\Maintenance\Entities\MaintenancePurchaseRequest;
use Modules\Maintenance\Entities\MaintenancePurchaseRequestService;
use Modules\Maintenance\Entities\MaintenanceRequest;
use Modules\Maintenance\Entities\MaintenanceServiceInvoice;
use Modules\Maintenance\Entities\MaintenanceServices;
use Modules\Management\Entities\User;

class MaintenancePurchaseRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Read') && !Auth::user()->hasPermission('Maintenance Purchase Requests', 'Create')) {
            abort(403);
        }
        $pageTitle = __('maintenance::maintenance.PR');
        $purhacseRequests = MaintenancePurchaseRequest::with(['user'])->get();

        return view('maintenance::purchaseRequests.index', compact(['pageTitle', 'purhacseRequests']));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Create')) {
            abort(403);
        }

        $request->validate([
            'urgent' => 'nullable|integer',
        ]);

        $openRequest = MaintenancePurchaseRequest::where('is_saved', 0)->where('added_by', Auth::user()->id)->get();
        if (count($openRequest)) {
            return back()->withErrors(['error_msg' => 'لديك أمر شراء تحت الإنشاء']);
        }

        $requestCode = date('Y').date('m').str_pad(1 + MaintenancePurchaseRequest::withTrashed()->where('request_date', 'like', date('Y-m').'-%')->count(), 4, '0', STR_PAD_LEFT);

        $maintenancePurchaseRequest = new MaintenancePurchaseRequest([
            'request_number' => $requestCode,
            'request_date' => date('Y-m-d'),
            'added_by' => Auth::user()->id,
            'urgent' => $request->urgent ? 1 : 0,
        ]);
        if ($maintenancePurchaseRequest->save()) {
            return redirect(url('/maintenance/purchase_requests/'.$maintenancePurchaseRequest->id))->with('success_msg', 'تم إنشاء طلب الشراء بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية إنشاء طلب الشراء']);
        }
    }

    /**
     * Show the specified resource.
     *
     * @return Response
     */
    public function show(MaintenancePurchaseRequest $maintenancePurchaseRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Read')) {
            abort(403);
        }
        $pageTitle = __('maintenance::maintenance.PRItems');

        $storeItems = MaintenanceItem::with(['itemPrimaryUnit', 'itemSecondaryUnit'])->get();
        $jobOrders = maintenanceJobOrder::where('is_closed', 0)->get();
        $maintenanceRequests = MaintenanceRequest::whereNull('is_closed')->get();
        $maintenancePurchaseRequest->load([
<<<<<<< HEAD
            'items.maintenanceItem.itemPrimaryUnit',
            'items.maintenanceItem.itemSecondaryUnit',
            'items.maintenanceItem.entries.MaintenanceInvoice.supplier',
        ]);
        // dd($maintenancePurchaseRequest->items);
        // $itemGrouped = $this->itemHistory($maintenancePurchaseRequest);

        // $itemGrouped = 

        return view('maintenance::purchaseRequests.show', compact(['pageTitle', 'maintenancePurchaseRequest', 'storeItems', 'jobOrders', 'maintenanceRequests']));
=======
            // 'items.maintenanceItem.itemPrimaryUnit',
            // 'items.maintenanceItem.itemSecondaryUnit',
            // 'items.maintenanceItem.entries.MaintenanceInvoice.supplier',
            // 'items.maintenanceItem.lastEntries',
            'items.entryItems',
            'services.services',
            'services.machines',
        ]);

//         dd($maintenancePurchaseRequest);
        $itemGrouped = $this->itemHistory($maintenancePurchaseRequest);
        $serviceGrouped = $this->serviceHistory($maintenancePurchaseRequest);
        $machines = MaintenanceMachine::all();
        $services = MaintenanceServices::all();

        return view('maintenance::purchaseRequests.show', compact(['pageTitle', 'services','serviceGrouped','maintenancePurchaseRequest', 'storeItems', 'jobOrders', 'maintenanceRequests', 'itemGrouped','machines']));
>>>>>>> waleeed
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return Response
     */
    public function savePurchaseRequest(Request $request, MaintenancePurchaseRequest $maintenancePurchaseRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Create')) {
            abort(403);
        }
        $request->validate([
            'request_notes' => 'string|nullable',
        ]);
        if (count($maintenancePurchaseRequest->items) < 1 && count($maintenancePurchaseRequest->services) < 1) {
            return back()->withErrors(['error_msg' => 'لم تتم إضافة أى أصناف أو خدمات لطلب الشراء']);
        }
        if (Auth::user()->id == $maintenancePurchaseRequest->user->id) {
            if ($maintenancePurchaseRequest->is_saved) {
                return back()->withErrors(['error_msg' => 'تم حفظ طلب الشراء مسبقا']);
            }
            $maintenancePurchaseRequest->is_saved = true;
            $maintenancePurchaseRequest->saved_at = date('Y-m-d H:i:s');
            $maintenancePurchaseRequest->saved_by = Auth::user()->id;
            $maintenancePurchaseRequest->request_notes = $request->request_notes;

            if ($maintenancePurchaseRequest->save()) {
                return redirect(url('/maintenance/purchase_requests'))->with('success_msg', 'تمت عملية حفظ طلب الشراء بنجاح');
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية حفظ طلب الشراء']);
            }
        } else {
            return back()->withErrors(['error_msg' => 'طلب الشراء غير خاص بك']);
        }
    }

    public function approvePurchaseRequest(Request $request, MaintenancePurchaseRequest $maintenancePurchaseRequest)
    {
        if (!(
            $maintenancePurchaseRequest->is_saved && (
                (($maintenancePurchaseRequest->is_stores_approved === null) && Auth::user()->hasPermission('Maintenance Purchase Request Stores Approval', 'Update')) ||
                (($maintenancePurchaseRequest->is_stores_approved && $maintenancePurchaseRequest->is_purchases_approved === null) && Auth::user()->hasPermission('Maintenance Purchase Request Purchases Approval', 'Update'))
                // (($maintenancePurchaseRequest->is_purchases_approved && $maintenancePurchaseRequest->is_finance_approved === null) && Auth::user()->hasPermission('Maintenance Purchase Request Finance Approval', 'Update')) ||
                // (($maintenancePurchaseRequest->is_finance_approved && $maintenancePurchaseRequest->is_cfo_approved === null) && Auth::user()->hasPermission('Maintenance Purchase Request CFO Approval', 'Update')) ||
                // (($maintenancePurchaseRequest->is_cfo_approved && $maintenancePurchaseRequest->is_approved === null) && Auth::user()->hasPermission('Maintenance Purchase Request Management Approval', 'Update'))
            ))
        ) {
            abort(403);
        }

        $request->validate([
            'is_approved' => 'required|boolean',
        ]);
        if (($maintenancePurchaseRequest->is_stores_approved === null) && Auth::user()->hasPermission('Maintenance Purchase Request Stores Approval', 'Update')) {
            if ($maintenancePurchaseRequest->is_stores_approved) {
                return back()->withErrors(['error_msg' => 'تم تعديل حالة الموافقة على طلب الشراء من قبل المستودعات مسبقا']);
            }
            $maintenancePurchaseRequest->is_stores_approved = $request->is_approved;
            $maintenancePurchaseRequest->stores_approved_at = date('Y-m-d H:i:s');
            $maintenancePurchaseRequest->stores_approved_by = Auth::user()->id;
        } elseif (($maintenancePurchaseRequest->is_stores_approved && $maintenancePurchaseRequest->is_purchases_approved === null) && Auth::user()->hasPermission('Maintenance Purchase Request Purchases Approval', 'Update')) {
            if ($maintenancePurchaseRequest->is_purchases_approved) {
                return back()->withErrors(['error_msg' => 'تم تعديل حالة الموافقة على طلب الشراء من قبل المشتريات مسبقا']);
            }
            $maintenancePurchaseRequest->is_purchases_approved = $request->is_approved;
            $maintenancePurchaseRequest->purchases_approved_at = date('Y-m-d H:i:s');
            $maintenancePurchaseRequest->purchases_approved_by = Auth::user()->id;
        }
        // elseif (($maintenancePurchaseRequest->is_purchases_approved && $maintenancePurchaseRequest->is_finance_approved === null) && Auth::user()->hasPermission('Maintenance Purchase Request Finance Approval', 'Update')) {
        //     if ($maintenancePurchaseRequest->is_finance_approved) {
        //         return back()->withErrors(['error_msg' => 'تم تعديل حالة الموافقة على طلب الشراء من قبل المالية مسبقا']);
        //     }
        //     $maintenancePurchaseRequest->is_finance_approved = $request->is_approved;
        //     $maintenancePurchaseRequest->finance_approved_at = date('Y-m-d H:i:s');
        //     $maintenancePurchaseRequest->finance_approved_by = Auth::user()->id;
        // } elseif (($maintenancePurchaseRequest->is_finance_approved && $maintenancePurchaseRequest->is_cfo_approved === null) && Auth::user()->hasPermission('Maintenance Purchase Request CFO Approval', 'Update')) {
        //     if ($maintenancePurchaseRequest->is_cfo_approved) {
        //         return back()->withErrors(['error_msg' => 'تم تعديل حالة الموافقة على طلب الشراء من قبل المدير المالي مسبقا']);
        //     }
        //     $maintenancePurchaseRequest->is_cfo_approved = $request->is_approved;
        //     $maintenancePurchaseRequest->cfo_approved_at = date('Y-m-d H:i:s');
        //     $maintenancePurchaseRequest->cfo_approved_by = Auth::user()->id;
        // }
        // elseif (($maintenancePurchaseRequest->is_cfo_approved && $maintenancePurchaseRequest->is_approved === null) && Auth::user()->hasPermission('Maintenance Purchase Request Management Approval', 'Update')) {
        //     if ($maintenancePurchaseRequest->is_approved) {
        //         return back()->withErrors(['error_msg' => 'تم تعديل حالة الموافقة على طلب الشراء من قبل الإدارة مسبقا']);
        //     }
        //     $maintenancePurchaseRequest->is_approved = $request->is_approved;
        //     $maintenancePurchaseRequest->approved_at = date('Y-m-d H:i:s');
        //     $maintenancePurchaseRequest->approved_by = Auth::user()->id;
        // }

        if ($maintenancePurchaseRequest->save()) {
            return redirect(url('/maintenance/purchase_requests'))->with(['success_msg' => 'تم تعديل حالة الموافقة على طلب الشراء']);
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية تعديل حالة الموافقة طلب الشراء']);
        }
    }

    public function uploadAttachment(Request $request, MaintenancePurchaseRequest $maintenancePurchaseRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Update')) {
            abort(403);
        }
        $request->validate([
            'request_attachment' => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:2048',
        ]);

        if ($maintenancePurchaseRequest->request_attachment) {
            return back()->withErrors(['error_msg' => 'تمت إضافة المرفق مسبقا']);
        }

        $filePath = $request->file('request_attachment')->store('public/maintenance_request_attchments');
        if ($filePath) {
            $maintenancePurchaseRequest->request_attachment = $filePath;

            if ($maintenancePurchaseRequest->save()) {
                return back()->with('success_msg', 'تمت إضافة المرفق بنجاح');
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
            }
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية رفع الملف']);
        }
    }

    public function printPurchaseRequest(MaintenancePurchaseRequest $maintenancePurchaseRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Read')) {
            abort(403);
        }

        $pageTitle = 'طلب الشراء';
        $reportTitle_en = 'Purchase Request';
        $reportTitle = 'تقرير طلب الشراء';

        $maintenancePurchaseRequest->load([
            'items.maintenanceItem.itemPrimaryUnit',
            'items.maintenanceItem.itemSecondaryUnit',
        ]);

        $itemGrouped = $this->itemHistory($maintenancePurchaseRequest);

        return view('maintenance::purchaseRequests.print', compact(['pageTitle', 'maintenancePurchaseRequest', 'reportTitle_en', 'reportTitle', 'itemGrouped']));
    }

    /**
     * downloadRequestAttachment the specified resource in storage.
     *
     * @return Response
     */
    public function downloadRequestAttachment(MaintenancePurchaseRequest $maintenancePurchaseRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Read')) {
            abort(403);
        }

        return Storage::download($maintenancePurchaseRequest->request_attachment);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return Response
     */
    public function destroy(MaintenancePurchaseRequest $maintenancePurchaseRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Delete')) {
            abort(403);
        }
        if (!($maintenancePurchaseRequest->is_saved)) {
            $maintenancePurchaseRequest->items()->delete();

            if ($maintenancePurchaseRequest->delete()) {
                return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية حذف أمر الشراء']);
            }
        } else {
            return back()->withErrors(['error_msg' => 'لا يمكن حذف أمر الشراء المحفوظ']);
        }
    }

    /**
     * Ajax Request Get specified resource from Items.
     *
     * @return Response
     */
    public function getItemDetails(Request $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Read')) {
            abort(403);
        }
        $item = MaintenanceItem::findorfail($request->item)->load(['itemPrimaryUnit', 'itemSecondaryUnit']);

        return response()->json($item);
    }

    public function closePurchaseRequest(Request $request, MaintenancePurchaseRequest $maintenancePurchaseRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Request Close', 'Update')) {
            abort(403);
        }

        if (!$maintenancePurchaseRequest->is_approved) {
            return back()->withErrors(['error_msg' => 'Please Be Sure To Take all Approvals information Before Closing Purchace Request']);
        }
        $maintenancePurchaseRequest->is_closed = true;
        $maintenancePurchaseRequest->closed_at = date('Y-m-d H:i:s');
        $maintenancePurchaseRequest->closed_by = Auth::id();

        if ($maintenancePurchaseRequest->save()) {
            return back()->with('success_msg', 'تم إغلاق أمر الشراء بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية إغلاق أمر الشراء']);
        }
    }

<<<<<<< HEAD
   
=======
    private function itemHistory($maintenancePurchaseRequest)
    {
        $itemsPurchased = $maintenancePurchaseRequest->items()->pluck('item_id');

        $itemHistories = MaintenanceEntry::with(['MaintenanceInvoice.supplier', 'item'])->whereHas('MaintenanceInvoice', function ($query) {
            $query->where('is_finance_approved', 1);
        })->whereIn('item_id', $itemsPurchased)->latest()->get()->groupBy('item_id');

//        dd($itemsPurchased ,$itemHistories );
        $data = [];
        foreach ($itemHistories as $itemHistory) {
            $steps = count($itemHistory) >= 3 ? 3 : count($itemHistory);
            for ($itration = 0; $itration < $steps; ++$itration) {
                array_push($data, (object) [
                                'entry_id' => $itemHistory[$itration]->id,
                                'supplierName' => $itemHistory[$itration]->MaintenanceInvoice->supplier->supplier_name_en.'/'.$itemHistory[$itration]->MaintenanceInvoice->supplier->supplier_name_ar,
                                'itemName' => $itemHistory[$itration]->item->item_name_en.'/'.$itemHistory[$itration]->item->item_name_ar,
                                'primaryPrice' => $itemHistory[$itration]->primary_unit_price,
                                'secondaryPrice' => $itemHistory[$itration]->secondary_unit_price,
                                'totalPrice' => $itemHistory[$itration]->total_price,
                                'invoiceDate' => $itemHistory[$itration]->MaintenanceInvoice->invoice_date,
                ]);
            }
        }
        $collectionUnique = collect($data)->unique(function ($item) {
            return $item->supplierName.$item->itemName;
        });
        $itemGrouped = $collectionUnique->groupBy('itemName');
        return $itemGrouped;
    }
    private function serviceHistory($maintenancePurchaseRequest)
    {
        $servicePurchased = $maintenancePurchaseRequest->services()->pluck('service_id');
//        dd($servicePurchased);
        $serviceHistories = MaintenanceServiceInvoice::whereIn('service_id', $servicePurchased)->with(['MaintenanceInvoice.supplier', 'service'])->whereHas('MaintenanceInvoice', function ($query) {
            $query->where('is_finance_approved', 1);
        })->latest()->get()->groupBy('service_id');
//        dd($servicePurchased , $serviceHistories );
        $data = [];
        foreach ($serviceHistories as $serviceHistory) {
            $steps = count($serviceHistory) >= 3 ? 3 : count($serviceHistory);
            for ($itration = 0; $itration < $steps; ++$itration) {
                array_push($data, (object) [
                                'service_id' => $serviceHistory[$itration]->id,
                                'supplierName' => $serviceHistory[$itration]->MaintenanceInvoice->supplier->supplier_name_en.'/'.$serviceHistory[$itration]->MaintenanceInvoice->supplier->supplier_name_ar,
                                'serviceName' => $serviceHistory[$itration]->service->service_name,
                                'Quantity' => $serviceHistory[$itration]->s_unit_quantity,
                                'UnitPrice' => $serviceHistory[$itration]->s_unit_quantity_price,
                                'totalPrice' => $serviceHistory[$itration]->s_total_price,
                                'invoiceDate' => $serviceHistory[$itration]->MaintenanceInvoice->invoice_date,
                ]);
            }
        }
        $collectionUnique = collect($data)->unique(function ($item) {
            return $item->supplierName.$item->serviceName;
        });
        $serviceGrouped = $collectionUnique->groupBy('serviceName');
//        dd($collectionUnique);

        return $serviceGrouped;
    }
>>>>>>> waleeed
}
