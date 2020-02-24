<?php

namespace Modules\Maintenance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Validation\Rule;
use Modules\Maintenance\Entities\MaintenanceMachine;
use Modules\Maintenance\Entities\MaintenanceStorage;

class MachineController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $pageTitle = 'الماكينات';
        $machines = MaintenanceMachine::all();
        $storages = MaintenanceStorage::all();
        return view('maintenance::machines.index',compact(['pageTitle','machines','storages']));
    }//end of index function

    public function create()
    {
        return view('maintenance::create');
    }
//end of create function
    public function store(Request $request)
    {
        $request->validate([
           'machine_name_ar'=>'required',
           'machine_name_en'=>'required',
           'machine_equipment_no' =>'required',
            'machine_photo' => 'required|file|jpeg,jpg,png,bmp|max:1024',
            'machine_ami' =>'required',
            'machine_description'=>'required|unique:maintenance_machines',
            'maintenance_storage_id'=>'required|integer|exists:maintenance_storages,id',
        ]);

        $machines = MaintenanceMachine::create([
            'machine_name_ar'=>$request->machine_name_ar,
            'machine_name_en'=>$request->machine_name_ar,
            'machine_equipment_no' =>$request->machine_equipment_no,
            'machine_ami' =>$request->machine_ami,
            'machine_description'=>$request->machine_description,
            'maintenance_storage_id'=>$request->maintenance_storage_id,
        ]);

        if ($request->hasFile('machine_photo')) {
            $filePath = $request->file('machine_photo')->store('maintenance/uploads/images');
            if ($filePath) {
                $machines->machine_photo = $filePath;
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
            }
        }
        if ($machines->save())
        {
            return back()->with('success_msg','تمت عملية الاضافه بنجاح');
        }
        else
        {
            return back()->withErrors('error_msg','فشلت عملية الاضافه')->withInput($request->input());
        }
    }//end of store function

    public function show($id)
    {
        return view('maintenance::show');
    }
    public function edit(MaintenanceMachine $machine )
    {
        $pageTitle = 'تعديل الماكينات';
        $storages =  MaintenanceStorage::all();
        return view('maintenance::machines.edit',compact(['pageTitle','machine','storages']));
    }//end of edit function

    public function update(Request $request, MaintenanceMachine $machine)
    {
        $request->validate([
            'machine_name_ar'=>[
                'required',
                Rule::unique('maintenance_machines')->ignore($machine->id)
            ],
            'machine_name_en'=>[
                'required',
                Rule::unique('maintenance_machines')->ignore($machine->id)
            ],
            'machine_equipment_no' =>[
                'required',
                Rule::unique('maintenance_machines')->ignore($machine->id)
            ],
            'machine_photo' => [
                'sometimes|required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:1024',
                Rule::unique('maintenance_machines')->ignore($machine->id),
            ],
            'machine_ami' =>[
                'required',
                Rule::unique('maintenance_machines')->ignore($machine->id)
            ],
            'machine_description'=>[
                'required',
                Rule::unique('maintenance_machines')->ignore($machine->id)
            ],
            'maintenance_storage_id'=>'required|integer|exists:maintenance_storages,id',
        ]);
        $machine->machine_name_ar = $request->machine_name_ar;
        $machine->machine_name_en = $request->machine_name_en;
        $machine->machine_equipment_no = $request->machine_equipment_no;
        $machine->machine_photo = $request->machine_photo;
        $machine->machine_ami = $request->machine_ami;
        $machine->machine_description = $request->machine_description;
        $machine->maintenance_storage_id = $request->maintenance_storage_id;

        if ($machine->save())
        {
            return redirect('maintenance/machines')->with('success_msg','تمت عملية التعديل بنجاح');
        }
        else
        {
            return back()->withErrors('error_msg','فشلت عملية التعديل');
        }


    }//end of update function

    public function destroy(MaintenanceMachine $machine)
    {
        if ($machine->delete())
        {
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }
        else
        {
            return back()->withErrors('error_msg','فشلت عملية الحذف');
        }
    }//end of destroy function

}
