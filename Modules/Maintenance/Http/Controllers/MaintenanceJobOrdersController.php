<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Vms\Entities\JobOrderWork;
use Modules\Maintenance\Entities\MaintenanceJobOrder;
use Modules\Maintenance\Entities\MaintenanceWorkLocation;
use App\Employee;

class MaintenanceJobOrdersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Maintenance ScsJob Orders', 'Read') && !Auth::user()->hasPermission('Maintenance ScsJob Orders', 'Create')) {
            abort(403);
        }
        $cards = MaintenanceJobOrder::with(['user', 'receivedBy', 'works', 'issueOrder', 'location'])->latest()->get();
        $locations = MaintenanceWorkLocation::all();

        $pageTitle = __('maintenance::maintenance.jobOrders');

        return view('maintenance::JobOrders.index', compact(['pageTitle', 'cards', 'locations']));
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
        if (!Auth::user()->hasPermission('Maintenance ScsJob Orders', 'Create')) {
            abort(403);
        }
        $request->validate([
            'location_id' => 'required|integer|exists:maintenance_work_locations,id',
            'job_order_attachment' => 'nullable|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480',
        ]);
        $OpenCard = MaintenanceJobOrder::where([
            'is_closed' => false,
            'location_id' => $request->location_id,
        ])->get();
        if (count($OpenCard)) {
            return back()->withErrors(['error_msg' => 'الصيانة لديها أمر عمل مفتوح لنفس مكان العمل']);
        }
        $cardCode = 'JO-'.str_pad(1 + MaintenanceJobOrder::withTrashed()->where('job_order_date', 'like', date('Y-m').'-%')->count(), 4, '0', STR_PAD_LEFT).'-'.date('m').'-'.date('y');
        $card = new MaintenanceJobOrder([
            'location_id' => $request->location_id,
            'job_order_number' => $cardCode,
            'job_order_date' => date('Y-m-d'),
            'added_by' => Auth::user()->id,
        ]);
        if ($request->hasFile('job_order_attachment')) {
            $filePath = $request->file('job_order_attachment')->store('public/maintenance_job_orders');
            if ($filePath) {
                $card->job_order_attachment = $filePath;
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
            }
        }
        if ($card->save()) {
            return redirect(url('/maintenance/JobOrders/'.$card->id))->with('success_msg', 'تم إنشاء أمر العمل بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية إنشاء أمر العمل']);
        }
    }

    /**
     * Show the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show(MaintenanceJobOrder $card)
    {
        if (!Auth::user()->hasPermission('Maintenance ScsJob Orders', 'Read')) {
            abort(403);
        }
        $pageTitle = __('maintenance::maintenance.jobOrderDetails');
        $card->load(['user', 'receivedBy', 'works.user', 'works.employee', 'location']);
        $employees = Employee::where([
            'current_state' => 1,
            'emp_on_job' => true,
        ])->orderBy('employee_number', 'ASC')->get();
        $works = $card->works()->with(['employee', 'user'])->get();

        $storeIssues = $card->issueOrder ? $card->issueOrder->load(['issues.entry', 'issues.item.itemSecondaryUnit']) : $card->issueOrder;
        $locations = MaintenanceWorkLocation::all();

        return view('maintenance::JobOrders.show', compact(['pageTitle', 'card', 'employees', 'works', 'storeIssues', 'locations']));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit(MaintenanceJobOrder $card)
    {
        if (!Auth::user()->hasPermission('Maintenance ScsJob Orders', 'Update')) {
            abort(403);
        }
        $pageTitle = __('maintenance::maintenance.editJobOrder');
        $card->load(['user']);

        return view('maintenance::JobOrders.edit', compact(['pageTitle', 'card']));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int     $id
     *
     * @return Response
     */
    public function update(Request $request, MaintenanceJobOrder $card)
    {
        if (!Auth::user()->hasPermission('Maintenance ScsJob Orders', 'Update')) {
            abort(403);
        }
        $request->validate([
            'job_order_attachment' => 'nullable|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480',
            'location_id' => 'required|integer|exists:maintenance_work_locations,id',
        ]);

        if ($card->is_closed) {
            return back()->withErrors(['error_msg' => 'Cannot edit a closed ScsJob Order']);
        }

        $OpenCard = MaintenanceJobOrder::where([
            'is_closed' => false,
            'location_id' => $request->location_id,
        ])->get();
        if (count($OpenCard)) {
            return back()->withErrors(['error_msg' => 'الصيانة لديها أمر عمل مفتوح لنفس مكان العمل']);
        }

        $storeIssues = $card->issues()->with(['user'])->latest()->get();
        $workers = $card->works()->with(['user'])->latest()->get();
        if (count($storeIssues) || count($workers)) {
            return back()->withErrors(['error_msg' => 'Cannot edit ScsJob Order with issues or services']);
        }
        $card->location_id = $request->location_id;

        if ($request->hasFile('job_order_attachment')) {
            $filePath = $request->file('job_order_attachment')->store('public/vehicle_job_orders');
            if ($filePath) {
                $card->card_attachment = $filePath;
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
            }
        }

        if ($card->save()) {
            return redirect(url('/maintenance/JobOrders'))->with('success_msg', 'تمت عملية تعديل أمر العمل بنجاح');
        } else {
            return redirect(url('/maintenance/JobOrders'))->withErrors(['error_msg' => 'فشلت عملية تعديل أمر العمل']);
        }
    }

    public function saveJobOrder(Request $request, MaintenanceJobOrder $card)
    {
        if (!Auth::user()->hasPermission('Maintenance ScsJob Orders', 'Create')) {
            abort(403);
        }
        $request->validate([
            'job_order_problem' => 'string|nullable',
            'inspection_before_work' => 'string|nullable',
            'work_performed' => 'string|nullable',
            'inspection_after_work' => 'string|nullable',
        ]);

        if ($card->is_closed) {
            return back()->withErrors(['error_msg' => 'Cannot edit a closed ScsJob Order']);
        }
        $card->job_order_problem = $request->job_order_problem;
        $card->inspection_before_work = $request->inspection_before_work;
        $card->work_performed = $request->work_performed;
        $card->inspection_after_work = $request->inspection_after_work;

        if ($card->save()) {
            return back()->with('success_msg', 'تم حفظ بيانات أمر العمل بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية حفظ بيانات أمر العمل']);
        }
    }

    public function addJobOrderWork(Request $request, MaintenanceJobOrder $card)
    {
        if (!Auth::user()->hasPermission('Maintenance ScsJob Orders', 'Create')) {
            abort(403);
        }
        $request->validate([
            'employee_id' => 'required|integer',
            'work_hours' => 'required_if:work_minutes,0|integer|min:0',
            'work_minutes' => 'required_if:work_hours,0|integer|min:0|max:59',
            'work_description' => 'string|required',
        ]);
        $workers = JobOrderWork::where('employee_id',$request->employee_id)->where('type','maintenanceMR')->where
        ('type_id',$card->id)->get();
        if (count($workers)>0) {
            return back()->withErrors(['error_msg' => 'Cannot add same Employee Twice']);
        }

        if ($card->is_closed) {
            return back()->withErrors(['error_msg' => 'Cannot edit a closed ScsJob Order']);
        }
        if (0 >= ($request->work_hours + $request->work_minutes)) {
            return back()->withErrors(['error_msg' => 'Invalid work time']);
        }
        $employee = Employee::with('workLocation')->findOrFail($request->employee_id);
        if (!$employee || !$employee->workLocation) {
            return back()->withErrors(['error_msg' => 'Employee is not assigned to a work location']);
        }
        $shift = $employee->workLocation->workShifts()->where('active', '=', '1')->first();
        if (!$shift || !$shift->shift_time) {
            return back()->withErrors(['error_msg' => 'Employee is not assigned to an active shift or invalid shift time']);
        }
        $duty_hours = doubleval($shift->shift_time) + 1.00; //add break time
        $tot_salary = $employee->total_salary;
        $hour_cost = doubleval($tot_salary / 30 / $duty_hours);
        $tot_hours = doubleval($request->work_hours + doubleval($request->work_minutes / 60));
        $total_cost = $tot_hours * $hour_cost;

        $job_work = new JobOrderWork([
            'type_id' => $card->id,
            'type' => 'maintenanceJO',
            'employee_id' => $request->employee_id,
            'work_description' => $request->work_description,
            'work_hours' => $request->work_hours,
            'work_minutes' => $request->work_minutes,
            'total_salary' => $tot_salary,
            'shift_hours' => $duty_hours,
            'hour_salary' => $hour_cost,
            'total_work_cost' => $total_cost,
            'added_by' => Auth::user()->id,
        ]);

        if ($job_work->save()) {
            return back()->with('success_msg', 'تمت إضافة العمل بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية إضافة العمل']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return Response
     */
    public function destroy(MaintenanceJobOrder $card)
    {
        if (!Auth::user()->hasPermission('Maintenance ScsJob Orders', 'Delete')) {
            abort(403);
        }
        if ($card->is_closed) {
            return back()->withErrors(['error_msg' => 'Cannot delete a closed ScsJob Order']);
        } else {
            $issues = $card->issueOrder;
            if (count($issues)) {
                return back()->withErrors(['error_msg' => 'Cannot delete ScsJob Order with issues or services']);
            } else {
                if ($card->delete()) {
                    return back()->with('success_msg', 'تمت عملية حذف أمر العمل بنجاح');
                } else {
                    return back()->withErrors(['error_msg' => 'فشلت عملية حذف أمر العمل']);
                }
            }
        }
    }

    public function deleteJobWork(JobOrderWork $work)
    {
        if (!Auth::user()->hasPermission('Maintenance ScsJob Orders', 'Update')) {
            abort(403);
        }
        if ($work->type == 'maintenanceJO') {
            $jobOrder = MaintenanceJobOrder::findOrFail($work->type_id);
            if ($jobOrder->is_closed) {
                return back()->withErrors(['error_msg' => 'ScsJob Order is closed']);
            } else {
                if ($work->delete()) {
                    return back()->with('success_msg', 'تمت عملية حذف العمل بنجاح');
                } else {
                    return back()->withErrors(['error_msg' => 'فشلت عملية حذف العمل']);
                }
            }
        }
    }

    public function closeJobOrder(Request $request, MaintenanceJobOrder $card)
    {
        if (!Auth::user()->hasPermission('Maintenance ScsJob Orders', 'Create')) {
            abort(403);
        }
        $request->validate([
            'job_order_problem' => 'string|nullable',
            'inspection_before_work' => 'string|nullable',
            'work_performed' => 'string|nullable',
            'inspection_after_work' => 'string|nullable',
            'receiver' => 'required|integer',
        ]);

        if (!$card->job_order_problem || !$card->inspection_before_work || !$card->work_performed || !$card->inspection_after_work || $card->is_closed) {
            return back()->withErrors(['error_msg' => 'Please fill all job information and make sure job order is not closed']);
        }

        $total_cost = ($card->issueOrder ? doubleval($card->issueOrder->total_price) : 0) + doubleval($card->works()->sum('total_work_cost'));
        if ($total_cost <= 0) {
            return back()->withErrors(['error_msg' => 'Please enter all issued material, maintenance services and human work performed']);
        }
        $card->total_amount = $total_cost;
        $card->is_closed = true;
        $card->closed_at = date('Y-m-d H:i:s');
        $card->closed_by = Auth::id();
        $card->work_received_by = $request->receiver;

        if ($card->save()) {
            return back()->with('success_msg', 'تم إغلاق أمر العمل بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية إغلاق أمر العمل']);
        }
    }

    public function downloadJobOrderAttachment(MaintenanceJobOrder $card)
    {
        if (!Auth::user()->hasPermission('Maintenance ScsJob Orders', 'Read')) {
            abort(403);
        }

        return Storage::download($card->job_order_attachment);
    }

    public function uploadJobOrderAttachment(Request $request, MaintenanceJobOrder $card)
    {
        if (!Auth::user()->hasPermission('Maintenance ScsJob Orders', 'Update')) {
            abort(403);
        }
        $request->validate([
            'job_order_attachment' => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480',
        ]);

        if ($card->job_order_attachment) {
            return back()->withErrors(['error_msg' => 'تم رفع المرفق سابقا']);
        }

        $filePath = $request->file('job_order_attachment')->store('public/maintenance_job_orders');
        if (!$filePath) {
            return back()->withErrors(['error_msg' => 'فشلت عملية رفع الملف المرفق']);
        }

        $card->job_order_attachment = $filePath;
        if ($card->save()) {
            return back()->with('success_msg', 'تمت عملية إرفاق الملف بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
        }
    }

    /**
     * Show the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function printJobOrder(Request $request, MaintenanceJobOrder $card)
    {
        if (!Auth::user()->hasPermission('Maintenance ScsJob Orders', 'Read')) {
            abort(403);
        }
        $reportTitle = 'أمر العمل';
        $storeName = 'مستودع الصيانة';
        $reportTitle_en = 'ScsJob Order';
        $storeName_en = 'Maintenance Store';
        $storeIssues = $card->issueOrder ? $card->issueOrder->issues->load(['item']) : [];
        $serviceIssues = $card->issueOrder ? $card->issueOrder->serviceIssues->load(['service']) : [];
        // dd($serviceIssues);
        $card->load(['location', 'user', 'receivedBy', 'works.user', 'works.employee']);

        $works = $card->works()->with(['employee', 'user'])->get();
        $total_cost = ($card->issueOrder ? doubleval($card->issueOrder->total_price) : 0) + doubleval($card->works()->sum('total_work_cost'));

        return view('maintenance::JobOrders.print', compact(['reportTitle', 'storeName', 'reportTitle_en', 'storeName_en', 'card', 'storeIssues','serviceIssues', 'works', 'total_cost']));
    }
}
