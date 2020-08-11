<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Maintenance\Entities\MaintenanceRequest;
use Modules\Maintenance\Entities\MaintenanceRequestLog;
use Modules\Maintenance\Entities\MaintenanceUserMachine;
use Modules\Management\Entities\User;
use Modules\Vms\Entities\JobOrderWork;
use App\Employee;
use Carbon\Carbon;
use DB;

class MaintenanceRequestsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Maintenance Requests', 'Read') && !Auth::user()->hasPermission('Maintenance Requests', 'Create')) {
            abort(403);
        }
        $pageTitle = 'Machine Maintenance Request';
        $user_machines = MaintenanceUserMachine::with(['users', 'machine'])->where('user_id', Auth::id())->get();
        $requests = MaintenanceRequest::where('added_by', Auth::id())->get();

        return view('maintenance::requests.index', compact('pageTitle', 'requests', 'user_machines'));
    }

    //end of index function

    /**
     * @param Request            $request
     * @param MaintenanceRequest $maintenanceRequest
     *
     * @return $this|\Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Requests', 'Create')) {
            abort(403);
        }
        $request->validate([
               'request_attachment' => 'nullable|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:2048',
               'problem' => 'required',
               'maintenance_machine_id' => 'required|exists:maintenance_machines,id',
        ]); //end validation
        $checkMaintenance = MaintenanceRequest::whereNull('is_closed')->where('maintenance_machine_id', $request->maintenance_machine_id)->get();
        if (count($checkMaintenance)) {
            return back()->withErrors(['error_msg' => 'يوجد امر صيانة يتم العمل عليه حاليا لنفس الماكينة']);
        }
        $request_code = date('Y').date('m').str_pad(1 + MaintenanceRequest::where('request_date', 'like', date('Y-m').'-%')->withTrashed()->count(), 4, '0', STR_PAD_LEFT);
        $maintenanceRequest = new MaintenanceRequest([
                'request_number' => $request_code,
                'request_date' => date('Y-m-d'),
                'problem' => $request->problem,
                'maintenance_machine_id' => $request->maintenance_machine_id,
                'added_by' => Auth::user()->id,
        ]);
        if ($request->hasFile('request_attachment')) {
            $filePath = $request->file('request_attachment')->store('public/maintenance_requests');
            if ($filePath) {
                $maintenanceRequest->request_attachment = $filePath;
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
            }
        }

        if ($maintenanceRequest->save()) {
            return back()->with('success_msg', 'تمت اضافة الطلب بنجاح');
        } else {
            return back()->withErrors('error_msg', 'فشلت عملية اضافة الطلب ');
        }//end if
    }

    //end of store function Complete

    public function edit(MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Requests', 'Update')) {
            abort(403);
        }
        if ($maintenanceRequest->status == 0 && $maintenanceRequest->is_accept == 1 || $maintenanceRequest->status == 1 && $maintenanceRequest->is_accept == 1) {
            return back()->withErrors(['error_msg' => 'لا يمكن تعديل الطلب']);
        } else {
            $pageTitle = 'تعديل طلب صيانة الماكينة';
            $user_machines = MaintenanceUserMachine::all();
            $user_machines = MaintenanceUserMachine::with(['users', 'machine'])->where('added_by', Auth::id())->get();

            return view('maintenance::requests.edit', compact('pageTitle', 'maintenanceRequest', 'user_machines'));
        }
    }

    //end of edit function

    public function update(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Requests', 'Update')) {
            abort(403);
        }
        $request->validate([
            'problem' => 'required',
            'maintenance_machine_id' => 'required|exists:maintenance_machines,id',
        ]); //end validation

        $checkMaintenance = MaintenanceRequest::whereNull('is_closed')->where('maintenance_machine_id', $request->maintenance_machine_id)->get();
        if (count($checkMaintenance)) {
            return back()->withErrors(['error_msg' => 'يوجد امر صيانة يتم العمل عليه حاليا لنفس الماكينة']);
        }

        if ($request->hasFile('request_attachment')) {
            Storage::delete($maintenanceRequest->request_attachment);
            $filePath = $request->file('request_attachment')->store('public/maintenance_requests');
            if ($filePath) {
                $maintenanceRequest->request_attachment = $filePath;
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
            }
        }//end if to save attachment

        $maintenanceRequest->maintenance_machine_id = $request->maintenance_machine_id;
        $maintenanceRequest->problem = $request->request_note;

        if ($maintenanceRequest->save()) {
            return redirect(config('app.url').'/maintenance/requests')->with('success_msg', 'تم التعديل بنجاح');
        } else {
            return redirect(config('app.url').'/maintenance/requests')->withErrors(['error_msg' => 'فشلت عملية التعديل']);
        }
    }

    /**
     * Show the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show(MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Job Orders', 'Read')) {
            abort(403);
        }
        $pageTitle = 'تفاصيل أمر صيانة الماكينة';
        $maintenanceRequest->load(['user', 'receivedBy', 'works.user', 'works.employee', 'location']);
        $employees = Employee::where([
            'current_state' => 1,
            'emp_on_job' => true,
        ])->orderBy('employee_number', 'ASC')->get();
        $works = $maintenanceRequest->works()->with(['employee', 'user'])->get();
        $problemHistory = MaintenanceRequest::where('maintenance_machine_id', $request->oldMachine)->get();
        $storeIssues = $maintenanceRequest->issueOrder ? $maintenanceRequest->issueOrder->load(['issues.entry', 'issues.item.itemSecondaryUnit']) : $maintenanceRequest->issueOrder;
        $locations = MaintenanceWorkLocation::all();

        return view('maintenance::requests.show', compact(['pageTitle', 'maintenanceRequest', 'employees', 'works', 'storeIssues', 'locations']));
    }


    //end of request reject

    //changeStatus
    public function request_status(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Requests', 'Update')) {
            abort(403);
        }

        if ($maintenanceRequest->status == 1 && $maintenanceRequest->is_accept == 0) {
            $maintenanceRequest->is_accept = 1;
            $maintenanceRequest->save();

            return redirect(config('app.url').'/maintenance/requests')->with('success_msg', 'تم الانتهاء من صيانة الماكينه ');
        }
    }

    //end of request_status if maintenance is finished

    public function reOpenRequest(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Request', 'Update')) {
            abort(403);
        }
        //if request is finish or received you can reopen request
        if (!$maintenanceRequest->is_closed) {
            try {
                ///////// calculation begin //////////
                DB::beginTransaction();

                /////////log old data in request //////////
                $logs = new MaintenanceRequestLog();

                $logs->problem_id = $maintenanceRequest->id;

                $logs->reopened_by = $maintenanceRequest->reopened_by;
                $logs->reopened_at = $maintenanceRequest->reopened_at;

                $logs->work_performed = $maintenanceRequest->work_performed;
                $logs->inspection_after_work = $maintenanceRequest->inspection_after_work;

                $logs->total_cost = $maintenanceRequest->total_cost;
                $logs->maintenance_time = $maintenanceRequest->maintenance_time;

                $logs->is_finished = $maintenanceRequest->is_finished;
                $logs->finished_at = $maintenanceRequest->finished_at;
                $logs->finished_by = $maintenanceRequest->finished_by;

                $logs->received_by = $maintenanceRequest->received_by;
                $logs->received_at = $maintenanceRequest->received_at;
                $logs->is_received = $maintenanceRequest->is_received;

                $logs->save();

                /////////reset Request Record to Add Jobs, Workers and manage Maintenance again //////////
                $maintenanceRequest->reopened_by = Auth::id();
                $maintenanceRequest->reopened_at = Carbon::now();

                $maintenanceRequest->total_cost = 0;
                $maintenanceRequest->maintenance_time = 0;

                $maintenanceRequest->is_finished = null;
                $maintenanceRequest->finished_at = null;
                $maintenanceRequest->finished_at = null;

                $maintenanceRequest->received_by = null;
                $maintenanceRequest->received_at = null;
                $maintenanceRequest->is_received = null;

                $maintenanceRequest->save();

                DB::commit();

                return back()->with('success_msg', 'Now Maintenance Request is Opened Again');
            } catch (Exception $e) {
                DB::rollBack();

                return back()->withErrors(['error_msg' => 'Failure In Reopenning Maintenance Request']);
            }
        } else {
            return back()->withErrors(['error_msg' => 'Failure In Reopenning Closed Maintenance Request Create new One']);
        }
    }

    //end of reopen method if request is mark is finished but machine does not maintenance

    public function acceptRequset(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Request', 'accept')) {
            abort(403);
        }
        //if request is finish or received you can reopen request
        if (!$maintenanceRequest->is_closed) {
            /////////reset Request Record to Add Jobs, Workers and manage Maintenance again //////////
            $maintenanceRequest->is_accepted = true;
            $maintenanceRequest->accepted_by = Auth::id();
            $maintenanceRequest->accepted_at = Carbon::now();

            $maintenanceRequest->save();

            return back()->with('success_msg', ' Maintenance Request Is Accepted');
        } else {
            return back()->withErrors(['error_msg' => 'Failure In Updating Closed Maintenance Request Create new One']);
        }
    }

    //end of ACCEPT method

    public function receivedRequest(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Request', 'received')) {
            abort(403);
        }
        //if request is finish or received you can reopen request
        if (!$maintenanceRequest->is_closed) {
            /////////reset Request Record to Add Jobs, Workers and manage Maintenance again //////////

            $maintenanceRequest->received_by = Auth::id();
            $maintenanceRequest->received_at = Carbon::now();
            $maintenanceRequest->is_received = true;

            $maintenanceRequest->save();

            return back()->with('success_msg', ' Maintenance Request Is Received');
        } else {
            return back()->withErrors(['error_msg' => 'Failure In Updating Closed Maintenance Request']);
        }
    }

    //end of RECEIVED method

    public function finishedRequest(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Request', 'finished')) {
            abort(403);
        }
        //if request is finish or received you can reopen request
        if (!$maintenanceRequest->is_closed) {
            /////////reset Request Record to Add Jobs, Workers and manage Maintenance again //////////

            $maintenanceRequest->is_finished = true;
            $maintenanceRequest->finished_by = Auth::id();
            $maintenanceRequest->finished_at = Carbon::now();

            $maintenanceRequest->save();

            return back()->with('success_msg', ' Maintenance Request Work Is Finished');
        } else {
            return back()->withErrors(['error_msg' => 'Failure In Updating Closed Maintenance Request']);
        }
    }

    //end of Finished method

    public function saveRequest(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Job Orders', 'Create')) {
            abort(403);
        }
        $request->validate([
            'job_order_problem' => 'string|nullable',
            'inspection_before_work' => 'string|nullable',
            'work_performed' => 'string|nullable',
            'inspection_after_work' => 'string|nullable',
        ]);

        if ($maintenanceRequest->is_closed) {
            return back()->withErrors(['error_msg' => 'Cannot edit a closed Job Order']);
        }
        $maintenanceRequest->job_order_problem = $request->job_order_problem;
        $maintenanceRequest->inspection_before_work = $request->inspection_before_work;
        $maintenanceRequest->work_performed = $request->work_performed;
        $maintenanceRequest->inspection_after_work = $request->inspection_after_work;

        if ($maintenanceRequest->save()) {
            return back()->with('success_msg', 'تم حفظ بيانات أمر العمل بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية حفظ بيانات أمر العمل']);
        }
    }

    public function addJobOrderWork(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Job Orders', 'Create')) {
            abort(403);
        }
        $request->validate([
            'employee_id' => 'required|integer',
            'work_hours' => 'required_if:work_minutes,0|integer|min:0',
            'work_minutes' => 'required_if:work_hours,0|integer|min:0|max:59',
            'work_description' => 'string|required',
        ]);

        if ($maintenanceRequest->is_closed) {
            return back()->withErrors(['error_msg' => 'Cannot edit a closed Job Order']);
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
            'type_id' => $maintenanceRequest->id,
            'type' => 'maintenanceMR',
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

    public function closeRequest(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Job Orders', 'Create')) {
            abort(403);
        }
        $request->validate([
            'job_order_problem' => 'string|nullable',
            'inspection_before_work' => 'string|nullable',
            'work_performed' => 'string|nullable',
            'inspection_after_work' => 'string|nullable',
            'receiver' => 'required|integer',
        ]);

        if (!$maintenanceRequest->job_order_problem || !$maintenanceRequest->inspection_before_work || !$maintenanceRequest->work_performed || !$maintenanceRequest->inspection_after_work || $maintenanceRequest->is_closed) {
            return back()->withErrors(['error_msg' => 'Please fill all job information and make sure job order is not closed']);
        }

        $total_cost = ($maintenanceRequest->issueOrder ? doubleval($maintenanceRequest->issueOrder->total_price) : 0) + doubleval($maintenanceRequest->works()->sum('total_work_cost'));
        if ($total_cost <= 0) {
            return back()->withErrors(['error_msg' => 'Please enter all issued material, maintenance services and human work performed']);
        }
        $maintenanceRequest->total_amount = $total_cost;
        $maintenanceRequest->is_closed = true;
        $maintenanceRequest->closed_at = date('Y-m-d H:i:s');
        $maintenanceRequest->closed_by = Auth::id();
        $maintenanceRequest->work_received_by = $request->receiver;

        if ($maintenanceRequest->save()) {
            return back()->with('success_msg', 'تم إغلاق أمر العمل بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية إغلاق أمر العمل']);
        }
    }

    public function downloadRequestAttachment(MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Request', 'Read')) {
            abort(403);
        }

        return Storage::download($maintenanceRequest->request_attachment);
    }

    //complete

    public function uploadRequestAttachment(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Request', 'Update')) {
            abort(403);
        }
        $request->validate([
            'request_attachment' => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:1024',
        ]);

        if ($maintenanceRequest->request_attachment) {
            return back()->withErrors(['error_msg' => 'تم رفع المرفق سابقا']);
        }

        $filePath = $request->file('request_attachment')->store('public/maintenance_requests');
        if (!$filePath) {
            return back()->withErrors(['error_msg' => 'فشلت عملية رفع الملف المرفق']);
        }

        $maintenanceRequest->request_attachment = $filePath;
        if ($maintenanceRequest->save()) {
            return back()->with('success_msg', 'تمت عملية إرفاق الملف بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
        }
    }

    //complete

    /**
     * Show the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function printRequest(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Job Orders', 'Read')) {
            abort(403);
        }
        $reportTitle = 'أمر اصلاح الماكينة';
        $storeName = 'مستودع الصيانة';
        $reportTitle_en = 'Machine Maintenance Request';
        $storeName_en = 'Maintenance Store';
        $storeIssues = $maintenanceRequest->issueOrder ? $maintenanceRequest->issueOrder->issues->load(['item']) : [];
        $maintenanceRequest->load(['location', 'user', 'receivedBy', 'works.user', 'works.employee']);

        $works = $maintenanceRequest->works()->with(['employee', 'user'])->get();
        $total_cost = ($maintenanceRequest->issueOrder ? doubleval($maintenanceRequest->issueOrder->total_price) : 0) + doubleval($maintenanceRequest->works()->sum('total_work_cost'));

        return view('maintenance::requests.print', compact(['reportTitle', 'storeName', 'reportTitle_en', 'storeName_en', 'maintenanceRequest', 'storeIssues',  'works', 'total_cost']));
    }

    public function deleteJobWork(JobOrderWork $work)
    {
        if (!Auth::user()->hasPermission('Job Orders', 'Update')) {
            abort(403);
        }
        if ($work->type == 'maintenanceJO') {
            $jobOrder = MaintenanceRequest::findOrFail($work->type_id);
            if ($jobOrder->is_closed) {
                return back()->withErrors(['error_msg' => 'Job Order is closed']);
            } else {
                if ($work->delete()) {
                    return back()->with('success_msg', 'تمت عملية حذف العمل بنجاح');
                } else {
                    return back()->withErrors(['error_msg' => 'فشلت عملية حذف العمل']);
                }
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return Response
     */
    public function destroy(MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Request', 'Delete')) {
            abort(403);
        }
        if ($maintenanceRequest->is_closed || $maintenanceRequest->is_accepted || $maintenanceRequest->is_accepted === 0) {
            return back()->withErrors(['error_msg' => 'Cannot delete Pending Maintenance Request']);
        } else {
            if ($maintenanceRequest->delete()) {
                $maintenanceRequest->request_attachment ? Storage::delete($maintenanceRequest->request_attachment) : '';

                return back()->with('success_msg', 'تمت عملية حذف أمر العمل بنجاح');
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية حذف أمر العمل']);
            }
        }
    }

    //complete
}
