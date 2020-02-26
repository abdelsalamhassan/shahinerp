<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Maintenance\Entities\MaintenanceItem;
use Modules\Maintenance\Entities\MaintenanceMachine;
use Modules\Maintenance\Entities\MaintenanceShelve;
use Modules\Maintenance\Entities\MaintenanceStorage;
use Modules\Maintenance\Entities\MaintenanceType;
use Modules\Maintenance\Entities\MaintenanceUnit;
use Modules\Management\Entities\User;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index(Request $request)
    {

        $pageTitle = 'الأصناف';
        $items = MaintenanceItem::all();
        $units = MaintenanceUnit::all();
        $machines=MaintenanceMachine::all();
        $shelves = MaintenanceShelve::all();
        $types = MaintenanceType::all();
        $users = User::all();

      // dd($users);
      //    $items = MaintenanceItem::with(['units','machines','shelves','types','users'])->get();

        return view('maintenance::items.index',compact(['pageTitle','items','units','machines','shelves','types','users']));
    }
    //End Of index function

    public function create()
    {
        return view('maintenance::create');

    }//End Of Create Function


    public function store(Request $request)
    {
        $request->validate([
           'item_name_ar'=>'required',
           'item_name_en'=>'required',
           'description' =>'required',
            'image' => 'required',
            'maintenance_unit_id'=>'required|exists:maintenance_units,id',
            'maintenance_machine_id'=>'required|exists:maintenance_machines,id',
            'maintenance_shelve_id'=>'required|exists:maintenance_shelves,id',
            'maintenance_type_id' =>'required|exists:maintenance_types,id',
            'added_by' =>'sometimes|required|exists:users,id',
        ]);

        $items =new MaintenanceItem([
            'item_name_ar'=>$request->item_name_ar,
            'item_name_en'=>$request->item_name_en,
            'description' =>$request->description,
//            'image' =>$request->image,
            'maintenance_unit_id'=>$request->maintenance_unit_id,
            'maintenance_machine_id'=>$request->maintenance_machine_id,
            'maintenance_shelve_id'=>$request->maintenance_shelve_id,
            'maintenance_type_id' =>$request->maintenance_type_id,
//            'added_by'=>$request->added_by,
        ]);
        $filePath = $request->file('image')->store('/uploads');
        if ($filePath) {
            $items->image = $filePath;
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
        }
            $items->added_by = $request->user_id;
//        dd($request->all());
        if ($items->save())
        {
            return back()->with('success_msg','تمت عملية الاضافه بنجاح');
        }
        else
        {
            return back()->withErrors('error_msg','فشلت عملية الاضافه')->withInput($request->input());
        }
        dd($items);
    }
  //End Of Store function

    public function show($id)
    {
        return view('maintenance::show');

    }//End Of Show function


    public function edit($id)
    {
        return view('maintenance::edit');
    }

    //End Of edit Function

    public function update(Request $request, $id)
    {
        //
    }//End Of update Function


    public function destroy($id)
    {
        //
    }//End Of destroy function
}
