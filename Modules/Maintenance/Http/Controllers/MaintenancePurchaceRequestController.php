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

        $maintenance_request = new MaintenancePurchaceRequest([
            'request_number' => $requestCode,
            'request_date' => date('Y-m-d'),
            'added_by' => Auth::user()->id,
        ]);
        if ($maintenance_request->save()) {
            return redirect(config('app.url').'/maintenance/purchase_requests/'.$maintenance_request->id)->with('success_msg', 'تم إنشاء طلب الشراء بنجاح');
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
    public function show(MaintenancePurchaceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Read')) {
            abort(403);
        }
        $pageTitle = 'محتويات طلب الشراء';

        $storeItems = MaintenanceItem::with(['itemPrimaryUnit', 'itemSecondaryUnit'])->get();
        $jobOrders = maintenanceJobOrder::where('is_closed', 0)->get();
        $maintenanceRequests = MaintenanceRequest::all();

        $maintenanceRequest->load([
            'items.maintenanceItem.itemPrimaryUnit',
            'items.maintenanceItem.itemSecondaryUnit',
        ]);

        return view('maintenance::purchaseRequests.show', compact(['pageTitle', 'maintenanceRequest', 'storeItems', 'jobOrders', 'maintenanceRequests']));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function savePurchaseRequest(Request $request, MaintenancePurchaceRequest $maintenance_request)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Create')) {
            abort(403);
        }
        $request->validate([
            'request_notes' => 'string|nullable',
        ]);
        if (count($maintenance_request->items) < 1 && count($maintenance_request->services) < 1) {
            return back()->withErrors(['error_msg' => 'لم تتم إضافة أى أصناف أو خدمات لطلب الشراء']);
        }
        if (Auth::user()->id == $maintenance_request->user->id) {
            if ($maintenance_request->is_saved) {
                return back()->withErrors(['error_msg' => 'تم حفظ طلب الشراء مسبقا']);
            }
            $maintenance_request->is_saved = true;
            $maintenance_request->saved_at = date('Y-m-d H:i:s');
            $maintenance_request->saved_by = Auth::user()->id;
            $maintenance_request->request_notes = $request->request_notes;

            if ($maintenance_request->save()) {
                return redirect(config('app.url').'/maintenance/purchase_requests')->with('success_msg', 'تمت عملية حفظ طلب الشراء بنجاح');
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية حفظ طلب الشراء']);
            }
        } else {
            return back()->withErrors(['error_msg' => 'طلب الشراء غير خاص بك']);
        }
    }

    public function approvePurchaseRequest(Request $request, MaintenancePurchaceRequest $maintenance_request)
    {
        if (!Auth::user()->hasPermission('Maintenance Requests Approval', 'Update')) {
            abort(403);
        }
        if (!(
            $maintenance_request->is_saved && (
                (($maintenance_request->is_stores_approved === null) && Auth::user()->hasPermission('Stores Approval', 'Update')) ||
                (($maintenance_request->is_stores_approved && $maintenance_request->is_purchases_approved === null) && Auth::user()->hasPermission('Purchases Approval', 'Update')) ||
                (($maintenance_request->is_purchases_approved && $maintenance_request->is_finance_approved === null) && Auth::user()->hasPermission('Finance Approval', 'Update')) ||
                (($maintenance_request->is_finance_approved && $maintenance_request->is_cfo_approved === null) && Auth::user()->hasPermission('CFO Approval', 'Update')) ||
                (($maintenance_request->is_cfo_approved && $maintenance_request->is_approved === null) && Auth::user()->hasPermission('Management Approval', 'Update'))
            ))
        ) {
            abort(403);
        }

        $request->validate([
            'is_approved' => 'required|boolean',
        ]);
        if (($maintenance_request->is_approved === null) && Auth::user()->hasPermission('Maintenance Requests Approval', 'Update')) {
            if ($maintenance_request->is_approved) {
                return back()->withErrors(['error_msg' => 'تم تعديل حالة الموافقة على طلب الشراء من قبل المستودعات مسبقا']);
            }
            $maintenance_request->is_stores_approved = $request->is_approved;
            $maintenance_request->stores_approved_at = date('Y-m-d H:i:s');
            $maintenance_request->stores_approved_by = Auth::user()->id;
        } elseif (($maintenance_request->is_stores_approved && $maintenance_request->is_purchases_approved === null) && Auth::user()->hasPermission('Purchases Approval', 'Update')) {
            if ($maintenance_request->is_purchases_approved) {
                return back()->withErrors(['error_msg' => 'تم تعديل حالة الموافقة على طلب الشراء من قبل المشتريات مسبقا']);
            }
            $maintenance_request->is_purchases_approved = $request->is_approved;
            $maintenance_request->purchases_approved_at = date('Y-m-d H:i:s');
            $maintenance_request->purchases_approved_by = Auth::user()->id;
        } elseif (($maintenance_request->is_purchases_approved && $maintenance_request->is_finance_approved === null) && Auth::user()->hasPermission('Finance Approval', 'Update')) {
            if ($maintenance_request->is_finance_approved) {
                return back()->withErrors(['error_msg' => 'تم تعديل حالة الموافقة على طلب الشراء من قبل المالية مسبقا']);
            }
            $maintenance_request->is_finance_approved = $request->is_approved;
            $maintenance_request->finance_approved_at = date('Y-m-d H:i:s');
            $maintenance_request->finance_approved_by = Auth::user()->id;
        } elseif (($maintenance_request->is_finance_approved && $maintenance_request->is_cfo_approved === null) && Auth::user()->hasPermission('CFO Approval', 'Update')) {
            if ($maintenance_request->is_cfo_approved) {
                return back()->withErrors(['error_msg' => 'تم تعديل حالة الموافقة على طلب الشراء من قبل المدير المالي مسبقا']);
            }
            $maintenance_request->is_cfo_approved = $request->is_approved;
            $maintenance_request->cfo_approved_at = date('Y-m-d H:i:s');
            $maintenance_request->cfo_approved_by = Auth::user()->id;
        } elseif (($maintenance_request->is_cfo_approved && $maintenance_request->is_approved === null) && Auth::user()->hasPermission('Management Approval', 'Update')) {
            if ($maintenance_request->is_approved) {
                return back()->withErrors(['error_msg' => 'تم تعديل حالة الموافقة على طلب الشراء من قبل الإدارة مسبقا']);
            }
            $maintenance_request->is_approved = $request->is_approved;
            $maintenance_request->approved_at = date('Y-m-d H:i:s');
            $maintenance_request->approved_by = Auth::user()->id;
        }

        if ($maintenance_request->save()) {
            return redirect(config('app.url').'/maintenance/purchase_requests')->with(['success_msg' => 'تم تعديل حالة الموافقة على طلب الشراء']);
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية تعديل حالة الموافقة طلب الشراء']);
        }
    }

    public function uploadAttachment(Request $request, MaintenancePurchaceRequest $maintenance_request)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Update')) {
            abort(403);
        }
        $request->validate([
            'request_attachment' => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:1024',
        ]);

        if ($maintenance_request->request_attachment) {
            return back()->withErrors(['error_msg' => 'تمت إضافة المرفق مسبقا']);
        }

        $filePath = $request->file('request_attachment')->store('public/maintenance_request_attchments');
        if ($filePath) {
            $maintenance_request->request_attachment = $filePath;

            if ($maintenance_request->save()) {
                return back()->with('success_msg', 'تمت إضافة المرفق بنجاح');
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
            }
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية رفع الملف']);
        }
    }

    public function printPurchaseRequest(MaintenancePurchaceRequest $maintenance_request)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Read')) {
            abort(403);
        }

        $pageTitle = 'طلب الشراء';
        $reportTitle_en = 'Report Purchase Request';
        $reportTitle ='تقرير طلب الشراء';

        $maintenance_request->load([
            'items.maintenanceItem.itemPrimaryUnit',
            'items.maintenanceItem.itemSecondaryUnit',
        ]);

        return view('maintenance::purchaseRequests.print', compact(['pageTitle', 'maintenance_request','reportTitle_en','reportTitle']));
    }

    /**
     * downloadRequestAttachment the specified resource in storage.
     *
     * @param Request $request
     * @param int     $id
     *
     * @return Response
     */
    public function downloadRequestAttachment(MaintenancePurchaceRequest $maintenance_request)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Read')) {
            abort(403);
        }

        return Storage::download($maintenance_request->request_attachment);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return Response
     */
    public function destroy(MaintenancePurchaceRequest $maintenance_request)
    {
        if (!Auth::user()->hasPermission('Maintenance Purchase Requests', 'Delete')) {
            abort(403);
        }
        if (!($maintenance_request->is_saved)) {
            $maintenance_request->items()->delete();

            if ($maintenance_request->delete()) {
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
