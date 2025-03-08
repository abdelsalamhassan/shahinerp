<?php

namespace Modules\Maintenance\Http\Controllers;

use App\Employee;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Maintenance\Entities\MaintenanceRequest;
use Modules\Maintenance\Entities\MaintenanceRequestLog;
use Modules\Vms\Entities\JobOrderWork;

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
        $machines = Auth()->user()->userMachines;

        $requests = MaintenanceRequest::whereIn('maintenance_machine_id', $machines->pluck('id'))->get();

        return view('maintenance::requests.index', compact('pageTitle', 'requests', 'machines'));
    }

    //end of index function

    /**
     * @return $this|\Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Maintenance Requests', 'Create')) {
            abort(403);
        }
        $request->validate([
               'request_attachment' => 'nullable|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480',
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
            return back()->withInput($request->input())->withErrors('error_msg', 'فشلت عملية اضافة الطلب ');
        }//end if
    }

    //end of store function Complete

    public function edit(MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Requests', 'Update')) {
            abort(403);
        }
        if ($maintenanceRequest->is_accepted || $maintenanceRequest->is_closed) {
            return back()->withErrors(['error_msg' => 'لا يمكن تعديل طلب بدأت الصيانة به او انتهت !!']);
        } else {
            $pageTitle = __('maintenance::maintenance.editMaintenanceRequest');

            $machines = Auth()->user()->userMachines;
            $maintenanceRequest->load(['formanCreator']);

            return view('maintenance::requests.edit', compact('pageTitle', 'maintenanceRequest', 'machines'));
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
        if (count($checkMaintenance) > 1) {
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
        $maintenanceRequest->problem = $request->problem;

        if ($maintenanceRequest->save()) {
            return redirect(config('app.url').'/maintenance/requests')->with('success_msg', 'تم التعديل بنجاح');
        } else {
            return redirect(config('app.url').'/maintenance/requests')->withErrors(['error_msg' => 'فشلت عملية التعديل']);
        }
    }

    /**
     * Show the specified resource.
     *
     * @return Response
     */
    public function show(MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Requests', 'Read')) {
            abort(403);
        }
        $pageTitle = __('maintenance::maintenance.MRDetails');
        $maintenanceRequest->load(['formanCreator', 'maintenanceLabor', 'formanReceiver', 'maintenanceEngineer', 'productionEngineer', 'works.user', 'works.employee']);
        $employees = Employee::where([
            'current_state' => 1,
            'emp_on_job' => true,
        ])->orderBy('employee_number', 'ASC')->get();
        $works = $maintenanceRequest->works()->with(['employee', 'user'])->get();
        $problemHistory = MaintenanceRequest::where('id', '<>', $maintenanceRequest->id)->where('is_finished', true)->where('maintenance_machine_id', $maintenanceRequest->maintenance_machine_id)->get();

           $storeIssues = $maintenanceRequest->issueOrder? $maintenanceRequest->issueOrder->load(['issues.entry', 'serviceIssues', 'issues.item.itemSecondaryUnit']) : $maintenanceRequest->issueOrder;
        //    $storeIssues =   ($maintenanceRequest->issueOrder()->get());

        return view('maintenance::requests.show', compact(['pageTitle', 'maintenanceRequest', 'employees', 'works', 'problemHistory', 'storeIssues']));
    }

    //end of request reject

    //end of request_status if maintenance is finished

    public function reopenRequest(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Request Reopen', 'Update')) {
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

    public function acceptRequest(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Request Accept', 'Update')) {
            abort(403);
        }

        $request->validate([
            'inspection_before_work' => 'string|required',
            'problem_history' => 'nullable|integer',
            'acceptRequest' => 'required|integer',
            'piriority' => 'required|integer|in:0,1,2,3',
            'oldProblem' => $request->problem_history ? 'required_if:problem_history,1|integer|exists:maintenance_requests,id' : 'nullable',
        ]);

        //if request is finish or received you can reopen request
        if (!$maintenanceRequest->is_closed) {
            /////////reset Request Record to Add Jobs, Workers and manage Maintenance again //////////
            $maintenanceRequest->is_accepted = $request->acceptRequest;
            $maintenanceRequest->accepted_by = Auth::id();
            $maintenanceRequest->accepted_at = Carbon::now();

            $maintenanceRequest->problem_history = $request->problem_history ? 1 : 0;
            $maintenanceRequest->problem_id = $request->oldProblem;

            $maintenanceRequest->inspection_before_work = $request->inspection_before_work;
            $maintenanceRequest->piriority = $request->piriority;

            $maintenanceRequest->save();
            if ($maintenanceRequest->is_accepted == 1) {
                return back()->with('success_msg', 'Maintenance Request Is Accepted');
            } elseif ($maintenanceRequest->is_accepted == 0) {
                return back()->with('success_msg', 'Maintenance Request Is Rejected');
            }
        } else {
            return back()->withErrors(['error_msg' => 'Failure In Updating Closed Maintenance Request Create New One']);
        }
    }

    //end of ACCEPT method

    public function receivedRequest(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Request Receive', 'Update')) {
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
        if (!Auth::user()->hasPermission('Maintenance Request Finish', 'Update')) {
            abort(403);
        }

        if (!$maintenanceRequest->issueOrder->is_saved) {
            return back()->withInput($request->input())->withErrors(['error_msg' => 'Failure In Finishing Request,You Must Close IssueOrder First']);
        }

        $request->validate([
            'work_performed' => 'string|required',
            'inspection_after_work' => 'string|required',
        ]);

        if (!$maintenanceRequest->problem || !$maintenanceRequest->inspection_before_work  ) {
            return back()->withErrors(['error_msg' => 'Please fill all job information and make sure job order is not closed']);
        }

        //if request is finish or received you can reopen request
        if ($maintenanceRequest->issueOrder->is_saved) {
            /////////reset Request Record to Add Jobs, Workers and manage Maintenance again //////////

            $total_cost = ($maintenanceRequest->issueOrder ? doubleval($maintenanceRequest->issueOrder->total_price) : 0) + doubleval($maintenanceRequest->works()->sum('total_work_cost'));
            if ($total_cost <= 0) {
                return back()->withInput($request->input())->withErrors(['error_msg' => 'Please enter all issued material, maintenance services and human work performed']);
            }

            // $time = Carbon::now()->floatDiffInHours(Carbon::parse($maintenanceRequest->accepted_at)); //Deduction hours
            $days = Carbon::now()->floatDiffInDays(Carbon::parse($maintenanceRequest->accepted_at));
            $workingTime = $days * config('custom.shiftHours');  /////

            $employeeTime = $maintenanceRequest->works()->get()->filter(function ($employee) use ($workingTime) {
                return ($employee->work_hours + $employee->work_minutes / 60) > $workingTime;
            });

            if (count($employeeTime)) {
                return back()->withErrors(['error_msg' => 'Please Enter Work Hours Time Correct For Employee : '.$employeeTime->first()->employee->employee_name]);
            }

            $maintenanceRequest->total_cost = $total_cost;
            $maintenanceRequest->maintenance_time = $workingTime;
            $maintenanceRequest->is_finished = true;
            $maintenanceRequest->finished_by = Auth::id();
            $maintenanceRequest->finished_at = Carbon::now();

            $maintenanceRequest->work_performed = $request->work_performed;
            $maintenanceRequest->inspection_after_work = $request->inspection_after_work;

            $maintenanceRequest->save();

            return back()->with('success_msg', ' Maintenance Request Work Is Finished');
        } else {
            return back()->withInput($request->input())->withErrors(['error_msg' => 'Failure In Finishing Request,You Must Close IssueOrder First']);
        }
    }

    //end of Finished method

    public function closeRequest(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Request Close', 'Update')) {
            abort(403);
        }

        $maintenanceRequest->is_closed = true;
        $maintenanceRequest->closed_at = date('Y-m-d H:i:s');
        $maintenanceRequest->closed_by = Auth::id();
        if ($maintenanceRequest->save()) {
            return back()->with('success_msg', 'تم إغلاق أمر العمل بنجاح');
        } else {
            return back()->withInput($request->input())->withErrors(['error_msg' => 'فشلت عملية إغلاق أمر العمل']);
        }
    }

    //end of Close method

    public function downloadRequestAttachment(MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Request', 'Read')) {
            abort(403);
        }

        return Storage::download($maintenanceRequest->request_attachment);
    }

    //complete Download Attachment

    public function uploadRequestAttachment(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Request', 'Update')) {
            abort(403);
        }
        $request->validate([
            'request_attachment' => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480',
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

    //complete Upload Attachment

    /**
     * Show the specified resource.
     *
     * @return Response
     */
    public function printRequest(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Requests', 'Read')) {
            abort(403);
        }
        $reportTitle = 'أمر اصلاح الماكينة';
        $storeName = 'مستودع الصيانة';
        $reportTitle_en = 'Machine Maintenance Request';
        $storeName_en = 'Maintenance Store';
        $storeIssues = $maintenanceRequest->issueOrder ? $maintenanceRequest->issueOrder->issues->load(['item']): [];
        $serviceIssues = $maintenanceRequest->issueOrder ? $maintenanceRequest->issueOrder->serviceIssues->load(['service']): [];
        // dd($serviceIssues);
        $maintenanceRequest->load(['formanCreator', 'maintenanceLabor', 'formanReceiver', 'maintenanceEngineer', 'works.user', 'works.employee']);
        $works = $maintenanceRequest->works()->with(['employee', 'user'])->get();

        return view('maintenance::requests.print', compact(['reportTitle', 'storeName', 'reportTitle_en', 'storeName_en', 'maintenanceRequest', 'storeIssues',  'works','serviceIssues']));
    }

    //complete Print Request

    public function addJobOrderWork(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        if (!Auth::user()->hasPermission('Maintenance Requests', 'Update')) {
            abort(403);
        }
        $workers = JobOrderWork::where('employee_id', $request->employee_id)->where('type', 'maintenanceMR')->where('type_id', $maintenanceRequest->id)->get();
        if (count($workers) > 0) {
            return back()->withInput($request->input())->withErrors(['error_msg' => 'Cannot add same Employee Twice']);
        }
        $request->validate([
            'employee_id' => 'required|integer',
            'work_hours' => 'required_if:work_minutes,0|integer|min:0',
            'work_minutes' => 'required_if:work_hours,0|integer|min:0|max:59',
            'work_description' => 'string|required',
        ]);

        if ($maintenanceRequest->is_closed) {
            return back()->withInput($request->input())->withErrors(['error_msg' => 'Cannot edit a closed ScsJob Order']);
        }
        if (0 >= ($request->work_hours + $request->work_minutes)) {
            return back()->withErrors(['error_msg' => 'Invalid work time']);
        }
        $employee = Employee::with('workLocation')->findOrFail($request->employee_id);
        if (!$employee || !$employee->workLocation) {
            return back()->withInput($request->input())->withErrors(['error_msg' => 'Employee is not assigned to a work location']);
        }
        $shift = $employee->workLocation->workShifts()->where('active', '=', '1')->first();
        if (!$shift || !$shift->shift_time) {
            return back()->withInput($request->input())->withErrors(['error_msg' => 'Employee is not assigned to an active shift or invalid shift time']);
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
            return back()->withInput($request->input())->withErrors(['error_msg' => 'فشلت عملية إضافة العمل']);
        }
    }

    //complete Maintenance Workers

    public function deleteJobWork(JobOrderWork $work)
    {
        if (!Auth::user()->hasPermission('Maintenance Requests', 'Update')) {
            abort(403);
        }
        if ($work->type == 'maintenanceMR') {
            $jobOrder = MaintenanceRequest::findOrFail($work->type_id);
            if ($jobOrder->is_finished) {
                return back()->withErrors(['error_msg' => 'ScsJob Order is Finished You Can Not Change Anything Now']);
            } else {
                if ($work->delete()) {
                    return back()->with('success_msg', 'تمت عملية الحذف  بنجاح');
                } else {
                    return back()->withErrors(['error_msg' => 'فشلت عملية الحذف ']);
                }
            }
        }
    }

    //complete Delete Maintenance Workers

    /**
     * Remove the specified resource from storage.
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
