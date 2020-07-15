<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Storage;
use Modules\KitchenInventory\Entities\KitchenRequest;
use Modules\Maintenance\Entities\MaintenanceItem;
use Modules\Maintenance\Entities\MaintenanceMachine;
use Modules\Maintenance\Entities\MaintenanceRequest;
use Modules\Maintenance\Entities\MaintenanceUserMachine;
use Modules\Management\Entities\User;
use function back;
use function count;
use function date;
use Illuminate\Validation\Rule;
use function str_pad;
use const STR_PAD_LEFT;
use function strtotime ;
class MaintenancerequestController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index(Request $request , MaintenanceRequest $maintenance_request)
    {
        if(!Auth::user()->hasPermission('Maintenance Requests','Read') && !Auth::user()->hasPermission('Maintenance Requests','Create')){
            abort(403);
        }
        $pageTitle = 'طلب صيانه';
        $user_machines = MaintenanceUserMachine::with(['users' , 'machine'])->where('added_by' , Auth::id())->get();
        $orders = MaintenanceRequest::all();
        return view('maintenance::requests.index',compact('pageTitle','orders','user_machines','maintenance_request'));
    }//end of index function


//    public function create()
//    {
//        return view('maintenance::create');
//    }//end of create function


    /**
     * @param Request $request
     * @param MaintenanceRequest $maintenance_requests
     * @return $this|\Illuminate\Http\RedirectResponse
     */
    public function store(Request $request , MaintenanceRequest $maintenance_requests )
    {

        if(!Auth::user()->hasPermission('Maintenance Requests','Create')){
            abort(403);
        }
     //   $order = MaintenanceRequest::all();
        $request->validate([
               // 'request_number' => 'required|unique:maintenance_requests',
            // 'request_date' => 'required|date|date_format:Y-m-d|before_or_equal:today',
          //  'problem_history' => 'required',
            'request_attachment'=>'required',
               'machine_request_description'=>'required',
               'request_note' => 'required',
              'maintenance_machine_id' => 'required|exists:maintenance_machines,id',
           ]);//end validation

        $request_code = date('Y').date('m').str_pad(1+MaintenanceRequest::where('request_date','like', date('Y-m').'-%')->withTrashed()->count(),4,'0',STR_PAD_LEFT);
            $maintenance_requests = new MaintenanceRequest([
                'request_number' => $request_code,
                 'request_date'      => date('Y-m-d'),
               // 'request_number' => $request->request_number,
               'problem_history' =>($request->problem_history)?true:false,
               'request_note' =>$request->request_note,

               'machine_request_description' => $request->machine_request_description,
                'maintenance_machine_id' => $request->maintenance_machine_id,
                'added_by' => Auth::user()->id
            ]);
        if ($request->hasFile('request_attachment')) {
            // Storage::delete($order->request_attachment);
            $filePath = $request->file('request_attachment')->store('public/maintenance_requests');
            if ($filePath) {
                $maintenance_requests->request_attachment = $filePath;
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
            }
        }

            if ( $maintenance_requests->save())
            {
                return back()->with('success_msg','تمت اضافة الطلب بنجاح');
            }
            else
            {
                return back()->withErrors('error_msg','فشلت عملية اضافة الطلب ');
            }//end if


    }//end of store function


    public function manager_approve(Request $request , MaintenanceRequest $order)
    {

        if(!Auth::user()->hasPermission('Maintenance Request Approval','Update')){
            abort(403);
        }
       if ($order->status == 0 && $order->is_accept == 1 )
       {
           return back()->withErrors(['error_msg'=>'تم رفض الطلب من قبل']);
       }
       else {
           if ($order->status == 0) {
               $order->status = 1;
               $order->save();
               return redirect(config('app.url').'/maintenance/requests')->with('success_msg', 'تمت الموافقه على طلب الصيانه');
           } else {
               return back()->withErrors(['error_msg' => 'تمت الموافقه على طلب الصيانه من قبل']);
           }
       }
    }//end changeStatus method if manager accept maintenance request .


    public function manager_reject(Request $request , MaintenanceRequest $order)
    {
        if(!Auth::user()->hasPermission('Maintenance Request Approval','Update')){
            abort(403);
        }
        if ($order->status == 1 && $order->is_accept == 0 )
        {
            return redirect(config('app.url').'/maintenance/requests')->withErrors(['error_msg'=>' لا يمكن رفض الطلب تمت الموافقه عليه من قبل']);
        }
    elseif (!($order->status == 0 && $order->is_accept == 1)) {
            $order->status = 0;
            $order->is_accept = 1;
            $order->save();
            return redirect(config('app.url').'/maintenance/requests')->with('success_msg', 'تم رفض طلب الصيانه');
        }

        else
        {
            return back()->withErrors(['error_msg'=>'تم رفض الطلب من قبل']);
        }
    }//end of request reject

    //changeStatus
    public function request_status(Request $request , MaintenanceRequest $order)
    {
        if(!Auth::user()->hasPermission('Maintenance Requests','Update')){
            abort(403);
        }
//        //if maintenance manager rejected request
//        if ($order->status == 0 && $order->is_accept == 1 )
//        {
//            return back()->withErrors(['error_msg'=>'تم رفض الطلب من قبل']);
//        }//end if
//
//        else {

            if ($order->status == 1 && $order->is_accept == 0) {
                $order->is_accept = 1;
                $order->save();
                return redirect(config('app.url').'/maintenance/requests')->with('success_msg', 'تم الانتهاء من صيانة الماكينه ');
            }
//            elseif ($order->status == 1 && $order->is_accept == 1) {
//
//                return redirect(config('app.url').'/maintenance/requests')->with('success_msg' , 'تم الانتهاء من تصليح الماكينه');
//            }
//            else {
//                return redirect(config('app.url').'/maintenance/requests')->withErrors(['error_msg' => 'يجب الموافقه على طلب الصيانه اولا']);
//            }
      //  }//end of outer else

    }//end of request_status if maintenance is finished

    public function reopen(Request $request , MaintenanceRequest $order)
    {
        if(!Auth::user()->hasPermission('Maintenance Requests','Update')){
            abort(403);
        }
          //if request is finish or rejected you can reopen request
        if ($order->status == 1 && $order->is_accept == 1 || $order->status == 0 && $order->is_accept == 1) {
            $order->status = 0;
            $order->is_accept = 0;
            $order->save();
            return back()->with('success_msg', 'تمت اعادة فتح طلب الصيانه');
        } else {
            return back()->withErrors(['error_msg' => 'لا يمكنك اعادة فتح الطلب']);
        }
    }//end of reopen method if request is mark is finished but machine does not maintenance


    /*public function show($id)
    {
        return view('maintenance::show');
    }//end of show function*/


    public function edit(MaintenanceRequest $order)
    {

        if(!Auth::user()->hasPermission('Maintenance Requests','Update')){
            abort(403);
        }
        if ($order->status == 0 && $order->is_accept == 1 || $order->status == 1 && $order->is_accept == 1)
        {
            return back()->withErrors(['error_msg'=>'لا يمكن تعديل الطلب']);
        }
        else {

            $pageTitle = 'تعديل الطلب';
            $user_machines = MaintenanceUserMachine::all();
            $user_machines = MaintenanceUserMachine::with(['users' , 'machine'])->where('added_by' , Auth::id())->get();
            return view('maintenance::requests.edit', compact('pageTitle', 'order', 'user_machines'));

        }
    }//end of edit function


    public function update(Request $request, MaintenanceRequest $maintenance_requests )
    {
        if(!Auth::user()->hasPermission('Maintenance Requests','Update')){
            abort(403);
        }
//        dd($maintenance_requests);
        $request->validate([
            'machine_request_description'=>'required',
            'maintenance_machine_id' => 'required|exists:maintenance_machines,id',
        ]);//end validation

        if ($request->hasFile('request_attachment')) {
             Storage::delete($maintenance_requests->request_attachment);
            $filePath = $request->file('request_attachment')->store('public/maintenance_requests');
            if ($filePath) {
                $maintenance_requests->request_attachment = $filePath;
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
            }
        }//end if to save attachment

        $maintenance_requests->machine_request_description = $request->machine_request_description;
        $maintenance_requests->maintenance_machine_id = $request->maintenance_machine_id;
        $maintenance_requests->problem_history = ($request->problem_history)?true:false;
        $maintenance_requests->request_note = $request->request_note;


        if ($maintenance_requests->save())
        {
            return redirect(config('app.url').'/maintenance/requests')->with('success_msg','تم التعديل بنجاح');
        }
        else
        {
            return redirect(config('app.url').'/maintenance/requests')->withErrors(['error_msg'=>'فشلت عملية التعديل']);
        }



    }//end of update function


    public function destroy(MaintenanceRequest $order)
    {

        if(!Auth::user()->hasPermission('Maintenance Requests','Delete')){
            abort(403);
        }
        if ($order->delete())
        {
            Storage::delete($order->request_attachment);
            return back()->with('success_msg','deleted_successfully');
        }
        else
        {
            return back()->withErrors('error_msg' , ' delete failed');
        }
    }//end of destroy function
}




