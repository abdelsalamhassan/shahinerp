<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Management\Entities\User;
use Modules\Maintenance\Entities\MaintenanceItem;
use Modules\Maintenance\Entities\MaintenanceType;
use Modules\Maintenance\Entities\MaintenanceUnit;
use Modules\Maintenance\Entities\MaintenanceShelve;
use Modules\Maintenance\Entities\MaintenanceMachine;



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
      //  $items = MaintenanceItem::with('users','units','machines','shelves','types');
       //dd($items);
      //    $items = MaintenanceItem::with(['units','machines','shelves','types','users'])->get();

        return view('maintenance::items.index',compact(['pageTitle','items','units','machines','shelves','types','users']));
    }
    //End Of index function

    public function create()
    {
        return view('maintenance::create');

    }//End Of Create Function


    public function store(Request $request , MaintenanceItem $item)
    {

        $request->validate([
           'item_name_ar'=>'required|unique:maintenance_items,item_name_ar'.$item->id,
           'item_name_en'=>'required|unique:maintenance_items,item_name_en'.$item->id,
           'item_description' =>'required|unique:maintenance_items,item_name_en'.$item->id,
            'item_image' => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:1024',
            'maintenance_unit_id'=>'required|exists:maintenance_units,id',
            //'maintenance_machine_id'=>'required|exists:maintenance_machines,id',
            'maintenance_shelve_id'=>'required|exists:maintenance_shelves,id',
            'maintenance_type_id' =>'required|exists:maintenance_types,id',
        ]);

        $items = new MaintenanceItem([
            'item_name_ar'=>$request->item_name_ar,
            'item_name_en'=>$request->item_name_en,
            'item_description' =>$request->item_description,

            'maintenance_unit_id'=>$request->maintenance_unit_id,
            //'maintenance_machine_id'=>$request->maintenance_machine_id,
            'maintenance_shelve_id'=>$request->maintenance_shelve_id,
            'maintenance_type_id' =>$request->maintenance_type_id,
            'added_by'=>Auth::id(),
        ]);
        if ($request->hasFile('item_image')) {
            $filePath = $request->file('item_image')->store('public/items_image');

            if ($filePath) {
                $items->item_image = $filePath;
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
            }
        }

        if ($items->save())
        {
            return back()->with('success_msg','تمت عملية الاضافه بنجاح');
        }
        else
        {
            return back()->withErrors('error_msg','فشلت عملية الاضافه')->withInput($request->input());
        }
        
    }
  //End Of Store function

    public function show($id)
    {
        return view('maintenance::show');

    }//End Of Show function


    public function edit($id)
    {
        $pageTitle = 'تعديل الصنف';
        return view('maintenance::items.edit');
    }

    //End Of edit Function

    public function update(Request $request, MaintenanceItem $item, $id)
    {
//        $request->validate([
//           'item_name_ar'=>'required|unique:maintenance_items,item_name_ar'.$item->id,
//            'item_name_en'=>'required|unique:maintenance_items,item_name_en'.$item->id,
//            'item_description' =>'required|uique:maintenance'
//        ]);
    }//End Of update Function


    public function destroy(MaintenanceItem $item)
    {
        if ($item->delete())
        {
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }
        else
        {
            return back()->withErrors('error_msg','فشلت عملية الحذف');
        }
    }//End Of destroy function
}
