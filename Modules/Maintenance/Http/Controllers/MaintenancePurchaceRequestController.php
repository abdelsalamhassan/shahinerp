<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Management\Entities\User;
use Illuminate\Support\Facades\Storage;
use Modules\Maintenance\Entities\MaintenanceItem;
use Modules\Maintenance\Entities\MaintenancePurchaceRequest;
use Modules\Maintenance\Entities\maintenanceJobOrder;
use Modules\Maintenance\Entities\MaintenanceRequest;

class MaintenancePurchaceRequestController extends Controller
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
        $pageTitle = 'طلبات الصيانة';
        $purhacseRequests = MaintenancePurchaceRequest::with(['user'])->get();

        return view('maintenance::purchaseRequests.index', compact(['pageTitle', 'purhacseRequests']));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Create')) {
            abort(403);
        }

        $openRequest = MaintenancePurchaceRequest::where('is_saved', 0)->where('added_by', Auth::user()->id)->get();
        if (count($openRequest)) {
            return back()->withErrors(['error_msg' => 'لديك أمر شراء تحت الإنشاء']);
        }

        $requestCode = date('Y').date('m').str_pad(1 + MaintenancePurchaceRequest::withTrashed()->where('request_date', 'like', date('Y-m').'-%')->count(), 4, '0', STR_PAD_LEFT);

        $maintenancePurchaceRequest = new MaintenancePurchaceRequest([
            'request_number' => $requestCode,
            'request_date' => date('Y-m-d'),
            'added_by' => Auth::user()->id,
        ]);
        if ($maintenancePurchaceRequest->save()) {
            return redirect(config('app.url').'/maintenance/purchase_requests/'.$maintenancePurchaceRequest->id)->with('success_msg', 'تم إنشاء طلب الشراء بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية إنشاء طلب الشراء']);
        }
    }

    /**
     * Show the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show(MaintenancePurchaceRequest $maintenancePurchaceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Read')) {
            abort(403);
        }
        $pageTitle = 'محتويات طلب الشراء';

        $storeItems = MaintenanceItem::with(['itemPrimaryUnit', 'itemSecondaryUnit'])->get();
        $jobOrders = maintenanceJobOrder::where('is_closed', 0)->get();
        $maintenanceRequests = MaintenanceRequest::where('is_closed', 0)->get();

        $maintenancePurchaceRequest->load([
            'items.maintenanceItem.itemPrimaryUnit',
            'items.maintenanceItem.itemSecondaryUnit',
        ]);

        return view('maintenance::purchaseRequests.show', compact(['pageTitle', 'maintenancePurchaceRequest', 'storeItems', 'jobOrders', 'maintenanceRequests']));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function savePurchaseRequest(Request $request, MaintenancePurchaceRequest $maintenancePurchaceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Create')) {
            abort(403);
        }
        $request->validate([
            'request_notes' => 'string|nullable',
        ]);
        if (count($maintenancePurchaceRequest->items) < 1 && count($maintenancePurchaceRequest->services) < 1) {
            return back()->withErrors(['error_msg' => 'لم تتم إضافة أى أصناف أو خدمات لطلب الشراء']);
        }
        if (Auth::user()->id == $maintenancePurchaceRequest->user->id) {
            if ($maintenancePurchaceRequest->is_saved) {
                return back()->withErrors(['error_msg' => 'تم حفظ طلب الشراء مسبقا']);
            }
            $maintenancePurchaceRequest->is_saved = true;
            $maintenancePurchaceRequest->saved_at = date('Y-m-d H:i:s');
            $maintenancePurchaceRequest->saved_by = Auth::user()->id;
            $maintenancePurchaceRequest->request_notes = $request->request_notes;

            if ($maintenancePurchaceRequest->save()) {
                return redirect(config('app.url').'/maintenance/purchase_requests')->with('success_msg', 'تمت عملية حفظ طلب الشراء بنجاح');
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية حفظ طلب الشراء']);
            }
        } else {
            return back()->withErrors(['error_msg' => 'طلب الشراء غير خاص بك']);
        }
    }

    public function approvePurchaseRequest(Request $request, MaintenancePurchaceRequest $maintenancePurchaceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Requests Approval', 'Update')) {
            abort(403);
        }
        if (!(
            $maintenancePurchaceRequest->is_saved && (
                (($maintenancePurchaceRequest->is_stores_approved === null) && Auth::user()->hasPermission('Stores Approval', 'Update')) ||
                (($maintenancePurchaceRequest->is_stores_approved && $maintenancePurchaceRequest->is_purchases_approved === null) && Auth::user()->hasPermission('Purchases Approval', 'Update')) ||
                (($maintenancePurchaceRequest->is_purchases_approved && $maintenancePurchaceRequest->is_finance_approved === null) && Auth::user()->hasPermission('Finance Approval', 'Update')) ||
                (($maintenancePurchaceRequest->is_finance_approved && $maintenancePurchaceRequest->is_cfo_approved === null) && Auth::user()->hasPermission('CFO Approval', 'Update')) ||
                (($maintenancePurchaceRequest->is_cfo_approved && $maintenancePurchaceRequest->is_approved === null) && Auth::user()->hasPermission('Management Approval', 'Update'))
            ))
        ) {
            abort(403);
        }

        $request->validate([
            'is_approved' => 'required|boolean',
        ]);
        if (($maintenancePurchaceRequest->is_approved === null) && Auth::user()->hasPermission('Maintenance Requests Approval', 'Update')) {
            if ($maintenancePurchaceRequest->is_approved) {
                return back()->withErrors(['error_msg' => 'تم تعديل حالة الموافقة على طلب الشراء من قبل المستودعات مسبقا']);
            }
            $maintenancePurchaceRequest->is_stores_approved = $request->is_approved;
            $maintenancePurchaceRequest->stores_approved_at = date('Y-m-d H:i:s');
            $maintenancePurchaceRequest->stores_approved_by = Auth::user()->id;
        } elseif (($maintenancePurchaceRequest->is_stores_approved && $maintenancePurchaceRequest->is_purchases_approved === null) && Auth::user()->hasPermission('Purchases Approval', 'Update')) {
            if ($maintenancePurchaceRequest->is_purchases_approved) {
                return back()->withErrors(['error_msg' => 'تم تعديل حالة الموافقة على طلب الشراء من قبل المشتريات مسبقا']);
            }
            $maintenancePurchaceRequest->is_purchases_approved = $request->is_approved;
            $maintenancePurchaceRequest->purchases_approved_at = date('Y-m-d H:i:s');
            $maintenancePurchaceRequest->purchases_approved_by = Auth::user()->id;
        } elseif (($maintenancePurchaceRequest->is_purchases_approved && $maintenancePurchaceRequest->is_finance_approved === null) && Auth::user()->hasPermission('Finance Approval', 'Update')) {
            if ($maintenancePurchaceRequest->is_finance_approved) {
                return back()->withErrors(['error_msg' => 'تم تعديل حالة الموافقة على طلب الشراء من قبل المالية مسبقا']);
            }
            $maintenancePurchaceRequest->is_finance_approved = $request->is_approved;
            $maintenancePurchaceRequest->finance_approved_at = date('Y-m-d H:i:s');
            $maintenancePurchaceRequest->finance_approved_by = Auth::user()->id;
        } elseif (($maintenancePurchaceRequest->is_finance_approved && $maintenancePurchaceRequest->is_cfo_approved === null) && Auth::user()->hasPermission('CFO Approval', 'Update')) {
            if ($maintenancePurchaceRequest->is_cfo_approved) {
                return back()->withErrors(['error_msg' => 'تم تعديل حالة الموافقة على طلب الشراء من قبل المدير المالي مسبقا']);
            }
            $maintenancePurchaceRequest->is_cfo_approved = $request->is_approved;
            $maintenancePurchaceRequest->cfo_approved_at = date('Y-m-d H:i:s');
            $maintenancePurchaceRequest->cfo_approved_by = Auth::user()->id;
        } elseif (($maintenancePurchaceRequest->is_cfo_approved && $maintenancePurchaceRequest->is_approved === null) && Auth::user()->hasPermission('Management Approval', 'Update')) {
            if ($maintenancePurchaceRequest->is_approved) {
                return back()->withErrors(['error_msg' => 'تم تعديل حالة الموافقة على طلب الشراء من قبل الإدارة مسبقا']);
            }
            $maintenancePurchaceRequest->is_approved = $request->is_approved;
            $maintenancePurchaceRequest->approved_at = date('Y-m-d H:i:s');
            $maintenancePurchaceRequest->approved_by = Auth::user()->id;
        }

        if ($maintenancePurchaceRequest->save()) {
            return redirect(config('app.url').'/maintenance/purchase_requests')->with(['success_msg' => 'تم تعديل حالة الموافقة على طلب الشراء']);
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية تعديل حالة الموافقة طلب الشراء']);
        }
    }

    public function uploadAttachment(Request $request, MaintenancePurchaceRequest $maintenancePurchaceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Update')) {
            abort(403);
        }
        $request->validate([
            'request_attachment' => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:1024',
        ]);

        if ($maintenancePurchaceRequest->request_attachment) {
            return back()->withErrors(['error_msg' => 'تمت إضافة المرفق مسبقا']);
        }

        $filePath = $request->file('request_attachment')->store('public/maintenance_request_attchments');
        if ($filePath) {
            $maintenancePurchaceRequest->request_attachment = $filePath;

            if ($maintenancePurchaceRequest->save()) {
                return back()->with('success_msg', 'تمت إضافة المرفق بنجاح');
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
            }
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية رفع الملف']);
        }
    }

    public function printPurchaseRequest(MaintenancePurchaceRequest $maintenancePurchaceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Read')) {
            abort(403);
        }

        $pageTitle = 'طلب الشراء';
        $reportTitle_en = 'Report Purchase Request';
        $reportTitle ='تقرير طلب الشراء';

        $maintenancePurchaceRequest->load([
            'items.maintenanceItem.itemPrimaryUnit',
            'items.maintenanceItem.itemSecondaryUnit',
        ]);

//        return view('maintenance::purchaseRequests.print', compact(['pageTitle', 'maintenance_request','reportTitle_en','reportTitle']));
        return view('maintenance::purchaseRequests.print', compact(['pageTitle', 'maintenancePurchaceRequest','reportTitle_en','reportTitle']));
    }

    /**
     * downloadRequestAttachment the specified resource in storage.
     *
     * @param Request $request
     * @param int     $id
     *
     * @return Response
     */
    public function downloadRequestAttachment(MaintenancePurchaceRequest $maintenancePurchaceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Read')) {
            abort(403);
        }

        return Storage::download($maintenancePurchaceRequest->request_attachment);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return Response
     */
    public function destroy(MaintenancePurchaceRequest $maintenancePurchaceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Delete')) {
            abort(403);
        }
        if (!($maintenancePurchaceRequest->is_saved)) {
            $maintenancePurchaceRequest->items()->delete();

            if ($maintenancePurchaceRequest->delete()) {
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
     * @param Request $request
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
}
