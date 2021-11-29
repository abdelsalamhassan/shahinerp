<?php

namespace Modules\Maintenance\Http\Controllers;

use App\Employee;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Maintenance\Entities\MaintenanceEntry;
use Modules\Maintenance\Entities\MaintenanceIssue;
use Modules\Maintenance\Entities\MaintenanceIssueOrder;
use Modules\Maintenance\Entities\maintenanceJobOrder;
use Modules\Maintenance\Entities\MaintenanceMachine;
use Modules\Maintenance\Entities\MaintenanceRequest;
use Modules\Maintenance\Entities\MaintenanceServiceInvoice;

class MaintenanceIssueOrdersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Maintenance Issue Orders', 'Read') && !Auth::user()->hasPermission('Maintenance Issue Orders', 'Create')) {
            abort(403);
        }
        $pageTitle = __('maintenance::maintenance.issueOrders');
        $issueOrders = MaintenanceIssueOrder::with(['user'])->get();
        $jobOrders = maintenanceJobOrder::where('is_closed', 0)->get();
        $maintenanceRequests = MaintenanceRequest::where('is_accepted', true)->whereNull('is_finished')->get();

        return view('maintenance::issues.orders', compact(['pageTitle', 'issueOrders', 'jobOrders', 'maintenanceRequests']));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        // dd($request->all());
        if (!Auth::user()->hasPermission('Maintenance Issue Orders', 'Create')) {
            abort(403);
        }
        $request->validate([
            'orderDate' => 'required|date|before:tomorrow',
            'issueType' => 'required',
            'requestNumber' => 'required_if:issueType,maintenanceRequest|exists:maintenance_requests,id',
            'jobNumber' => 'required_if:issueType,maintenanceJobOrder|exists:maintenance_job_orders,id',
        ]);

        switch ($request->issueType) {
            case 'maintenanceRequest':
                $type = $request->requestNumber;
                break;
            case 'maintenanceJobOrder':
                $type = $request->jobNumber;
                break;
            default:
                $type = null;
        }

        $orders = MaintenanceIssueOrder::where('type_id', $type)->where('type', $request->issueType) /*->where('date', $request->orderDate)->where('is_saved', false)*/->get();
        if (count($orders) > 0) {
            return back()->withErrors(['error_msg' => '  أمر صرف مواد متكرر ']);
        }
        $orderNumber = date('Y') . date('m') . str_pad(1 + MaintenanceIssueOrder::withTrashed()->where('created_at', 'like', date('Y-m') . '-%')->count(), 4, '0', STR_PAD_LEFT);
        $issueOrder = new MaintenanceIssueOrder();
        $issueOrder->number = $orderNumber;
        $issueOrder->type_id = $type;
        $issueOrder->type = $request->issueType;
        $issueOrder->date = $request->orderDate;
        $issueOrder->total_price = 0.00;
        $issueOrder->added_by = Auth::user()->id;

        if ($issueOrder->save()) {
            return redirect(url('/maintenance/IssueOrders/' . $issueOrder->id))->with('success_msg', 'تم إنشاء أمر الصرف بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية إنشاء أمر الصرف']);
        }
    }

    /**
     * Show the specified resource.
     *
     * @param int $issueOrder
     *
     * @return Response
     */
    public function show(MaintenanceIssueOrder $issueOrder)
    {
        // if (!Auth::user()->hasPermission('Maintenance Issue Orders', 'Read')) {
        //     abort(403);
        // }
        // $pageTitle = __('maintenance::maintenance.inventory');
        // $userStorage = count(Auth()->user()->storeUsers) ? Auth()->user()->storeUsers()->pluck('maintenance_storage_id') : [];
        // // dd($userStorage);
        // $entries = MaintenanceEntry::whereIn('storage_id', $userStorage)->where('available_secondary_quantity', '<>', 0)
        //     ->whereHas('MaintenanceInvoice', function ($query) {
        //         $query->where('is_finance_approved', 1);
        //     }
        // )->with(['item.itemSecondaryUnit'])->get();
        // $maintenance_requests = MaintenanceRequest::with(['machine'])->get();
        // $storeIssues = $issueOrder->load('issues');
        // $employees = Employee::where([
        //     'current_state' => 1,
        //     'emp_on_job' => true,
        // ])->orderBy('employee_number', 'ASC')->get();

        // return view('maintenance::issues.index', compact(['pageTitle', 'entries', 'storeIssues', 'maintenance_requests', 'employees']));

        if (!Auth::user()->hasPermission('Maintenance Issue Orders', 'Read')) {
            abort(403);
        }
        $pageTitle = __('maintenance::maintenance.inventory');
        $userStorage = count(Auth()->user()->storeUsers) ? Auth()->user()->storeUsers()->pluck('maintenance_storage_id') : [];
        // dd($userStorage);
        $entries = MaintenanceEntry::whereIn('storage_id', $userStorage)->where('available_secondary_quantity', '<>', 0)
            ->whereHas(
                'MaintenanceInvoice',
                function ($query) {
                    $query->where('is_finance_approved', 1);
                }
            )->with(['item.itemSecondaryUnit'])->get();

        $services = MaintenanceServiceInvoice::where('s_available_quantity', '<>', 0)
            ->whereHas(
                'MaintenanceInvoice',
                function ($query) {
                    $query->where('is_finance_approved', 1);
                }
            )->with(['service'])->get();
        // dd($services);
        $maintenance_requests = MaintenanceRequest::with(['machine'])->get();
        $storeIssues = $issueOrder->load('issues', 'serviceIssues');

        $machines = MaintenanceMachine::all();
        $employees = Employee::where([
            'current_state' => 1,
            'emp_on_job' => true,
        ])->orderBy('employee_number', 'ASC')->get();

        return view('maintenance::issues.index', compact(['pageTitle', 'entries', 'services', 'storeIssues', 'maintenance_requests', 'machines', 'employees']));
    }

    public function downloadOrderAttachment(MaintenanceIssueOrder $issueOrder)
    {
        if (!Auth::user()->hasPermission('Maintenance Issue Orders', 'Read')) {
            abort(403);
        }

        return Storage::download($issueOrder->attachment);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $issueOrder
     *
     * @return Response
     */
    public function destroy(MaintenanceIssueOrder $issueOrder)
    {
        if (!Auth::user()->hasPermission('Maintenance Issue Orders', 'Delete')) {
            abort(403);
        }

        if (!$issueOrder->is_saved) {
            $issues = $issueOrder->issues;
            $serviceIssues = $issueOrder->serviceIssues;

            foreach ($issues as $issue) {
                ///////////////////////////////retrieve quantity////////////////////////////////
                $issue->entry->available_primary_quantity += $issue->primary_quantity;
                $issue->entry->available_secondary_quantity += $issue->secondary_quantity;
                $issue->entry->save();
                /////////////Delete Issue//////////////
                $issue->delete();
            }
            foreach ($serviceIssues as $issue) {
                ///////////////////////////////retrieve quantity////////////////////////////////
                $issue->serviceInvoice->s_available_quantity += $issue->service_quantity;
                $issue->serviceInvoice->save();
                /////////////Delete Issue//////////////
                $issue->delete();
            }
            if ($issueOrder->delete()) {
                return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية حذف العنصر']);
            }
        } else {
            return back()->withErrors(['error_msg' => 'لا يمكن حذف أمر الصرف المحفوظ']);
        }
    }

    public function orderPaperSerial()
    {
        if (!Auth::user()->hasPermission('Maintenance Issue Notes', 'Read')) {
            abort(403);
        }
        $pageTitle = __('maintenance::maintenance.order_paper_serial');
        $order_paper_serial = MaintenanceIssue::distinct('order_paper_serial')->pluck('order_paper_serial');
        $order_serial = MaintenanceIssue::get()->groupBy(['order_paper_serial']);

        return view('maintenance::issues.orderPaperSerial', compact('pageTitle', 'order_paper_serial', 'order_serial'));
    }
    public function orderPaperSerialItem($serial)
    {
        if (!Auth::user()->hasPermission('Maintenance Issue Notes', 'Read')) {
            abort(403);
        }
        $pageTitle = __('maintenance::maintenance.Issues_Order_Serial_Items');
        $order_serial = MaintenanceIssue::where('order_paper_serial', $serial)->with('item')->get();

        return view('maintenance::issues.serialItems', compact('pageTitle', 'order_serial'));
    }

    public function reOpen($issue)
    {
        if (!Auth::user()->hasPermission('Maintenance Issue Orders', 'Update')) {
            abort(403);
        }
        $issue = MaintenanceIssueOrder::where('id', $issue)->first();
        $request_closed = MaintenanceRequest::where('id', $issue->type_id)->first();
        $job_closed = MaintenanceJobOrder::where('id', $issue->type_id)->first();
        // || $issue->type == 'maintenancejobOrder'

        if ($issue->type == 'maintenanceRequest') {
            if (!($request_closed->is_closed == null)) {

                return back()->withErrors(['error_msg' => ' لا يمكن إعادة فتح أمر الصرف لطلب صيانه منتهى']);

            } else {
                $issue->is_saved = 0;
                $issue->saved_by = null;
                $issue->saved_at = null;
                $issue->total_price = 0;

            }

        }
         elseif ($issue->type == 'maintenancejobOrder') {
            if (!($job_closed->is_closed == null)) {

                return back()->withErrors(['error_msg' => ' لا يمكن إعادة فتح أمر الصرف لأمر عمل  منتهى']);

            } else {
                $issue->is_saved = 0;
                $issue->saved_by = null;
                $issue->saved_at = null;
                $issue->total_price = 0;

            }

        }
         else {
            return back()->withErrors(['error_msg' => 'فشلت إعادة فتح أمر الصرف']);

        }

        if ($issue->save()) {
            return back()->with('success_msg', 'تم إعادة فتح أمر الصرف');

        } else {
            return back()->withErrors(['error_msg' => 'فشلت إعادة فتح أمر الصرف']);
        }

    }
}
