<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Modules\Maintenance\Entities\MaintenanceItem;
use Modules\Maintenance\Entities\MaintenanceMachine;
use Modules\Maintenance\Entities\MaintenanceRequest;

class MaintenancerequestController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $pageTitle = 'طلب صيانه';
        $machines = MaintenanceMachine::all();
        $requests = MaintenanceRequest::all();

        return view('maintenance::requests.index',compact('pageTitle','machines','requests'));
    }//end of index function


//    public function create()
//    {
//        return view('maintenance::create');
//    }//end of create function


    public function store(Request $request , MaintenanceRequest $order)
    {
           $request->validate([
              'request_number' => 'required',
              //'request_status' => 'required',
              'request_note' => 'required',
              'client_punch_number' => 'required',
              'request_attachment' => 'required',
               'machine_request_description'=>'required'
           ]);


//       $is_exist = $request->machine_request_description;
//           if($is_exist)
//           {
//               return back()->withErrors('error_msg' , 'الماكينة دخلت الصيانه من قبل');
//           }
        if ($request->hasFile('request_attachment')) {

            Storage::delete($order->request_attachment);
            $filePath = $request->file('request_attachment')->store('public/maintenance_request');

            if ($filePath) {
                $order->request_attachment = $filePath;
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
            }
        }

           $maintenance_requests = new MaintenanceRequest([
              'request_number' => $request->request_number,
              //'request_status' => $request->request_status,

               'request_note' => $request->request_note,
               'client_punch_number' => $request->client_punch_number,
            //   'request_attachment' => $request->request_attachment,
               'machine_request_description' => $request->machine_request_description,
           ]);
       // dd($request->all());
           if ( $maintenance_requests ->save())
           {
               return back()->with('success_msg','تمت اضافة الطلب بنجاح');
           }
           else
           {
               return back()->withErrors('error_msg','فشلت عملية اضافة الطلب ');
           }

    }//end of store function


    public function show($id)
    {
        return view('maintenance::show');
    }//end of show function


    public function edit($id)
    {
        return view('maintenance::edit');
    }//end of edit function


    public function update(Request $request, $id)
    {
        //
    }//end of update function


    public function destroy($id)
    {
        //
    }//end of destroy function
}
