<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Maintenance\Entities\MaintenanceItem;
use Modules\Maintenance\Entities\MaintenanceMachine;
use Modules\Maintenance\Entities\MaintenanceRequest;
use Modules\Maintenance\Entities\MaintenanceUserMachine;
use Modules\Management\Entities\User;

class MaintenancerequestController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index(Request $request)
    {

        $pageTitle = 'طلب صيانه';

        $user_machines = MaintenanceUserMachine::with(['users' , 'machines'])->where('added_by' , Auth::id())->get();
        // dd($user_machines);
        $orders = MaintenanceRequest::all();
        //dd($orders)
        return view('maintenance::requests.index',compact('pageTitle','orders','user_machines'));
    }//end of index function


//    public function create()
//    {
//        return view('maintenance::create');
//    }//end of create function


    public function store(Request $request , MaintenanceRequest $maintenance_requests )
    {

     //   $order = MaintenanceRequest::all();
        $request->validate([
                'request_number' => 'required|unique:maintenance_requests',
               'problem_history' => 'required',
               //'request_attachment' => 'required',
               'machine_request_description'=>'required',
             // 'request_note' => 'required',
              'maintenance_machine_id' => 'required|exists:maintenance_machines,id',
           ]);//end validation

            $maintenance_requests = new MaintenanceRequest([
                'request_number' => $request->request_number,
                'problem_history' =>$request->get('problem_history'),
               'machine_request_description' => $request->machine_request_description,
                'maintenance_machine_id' => $request->maintenance_machine_id,
                'added_by' => Auth::id(),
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
      //  $maintenance_requests = MaintenanceRequest::create($request->all());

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

       if ($order->status == 0 && $order->is_accept == 1 )
       {
           return back()->withErrors(['error_msg'=>'تم رفض الطلب من قبل']);
       }
       else {
           if ($order->status == 0) {
               $order->status = 1;
               $order->save();
               return back()->with('success_msg', 'تمت الموافقه على طلب الصيانه');
           } else {
               return back()->withErrors(['error_msg' => 'تمت الموافقه على طلب الصيانه من قبل']);
           }
       }
    }//end changeStatus method if manager accept maintenance request .


    public function manager_reject(Request $request , MaintenanceRequest $order)
    {
        if (!($order->status == 0 && $order->is_accept == 1)) {
            $order->status = 0;
            $order->is_accept = 1;
            $order->save();
            return back()->with('success_msg', 'تمت رفض طلب الصيانه');
        }
        else
        {
            return back()->withErrors(['error_msg'=>'تم رفض الطلب من قبل']);
        }
    }//end of request reject

    //changeStatus
    public function request_status(Request $request , MaintenanceRequest $order)
    {
        if ($order->status == 0 && $order->is_accept == 1 )
        {
            return back()->withErrors(['error_msg'=>'تم رفض الطلب من قبل']);
        }
        else {
            if ($order->status == 1 && $order->is_accept == 0) {
                $order->is_accept = 1;
                $order->save();
                return back()->with('success_msg', 'تم الانتهاء من صيانة الماكينه ');
            } elseif ($order->status == 1 && $order->is_accept == 1) {
                return back()->withErrors(['error_msg' => 'تم الانتهاء من صيانة الماكينه']);
            } else {
                return back()->withErrors(['error_msg' => 'يجب الموافقه على طلب الصيانه اولا']);
            }
        }
    }//end of request_status if maintenance is finished

    public function reopen(Request $request , MaintenanceRequest $order)
    {

        if ($order->status == 1 && $order->is_accept == 1 || $order->status == 0 && $order->is_accept == 1) {
            $order->status = 0;
            $order->is_accept = 0;
            $order->save();
            return back()->with('success_msg', 'تمت اعادة فتح طلب الصيانه');
        } else {
            return back()->withErrors(['error_msg' => 'لا يمكنك الغاء اعادة فتح الطلب']);
        }
    }//end of reopen method if request is mark is finished but machine does not maintenance


    public function show($id)
    {
        return view('maintenance::show');
    }//end of show function


    public function edit(MaintenanceRequest $order)
    {
        $pageTitle = 'تعديل الطلب';
        $user_machines = MaintenanceUserMachine::all();
        return view('maintenance::requests.edit' , compact('pageTitle','order','user_machines'));
    }//end of edit function


    public function update(Request $request, $id)
    {
        //
    }//end of update function


    public function destroy(MaintenanceRequest $order)
    {


        if ($order->delete())
        {
            Storage::delete($order->request_attachment);
            return back()->with('success','deleted_successfully');
        }
        else
        {
            return back()->withErrors('error_msg' , ' delete failed');
        }
    }//end of destroy function
}




