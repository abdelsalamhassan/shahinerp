<?php

namespace Modules\Maintenance\Http\Controllers;

use FontLib\EOT\File;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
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
        if(!Auth::user()->hasPermission('Maintenance Machines','Read') && !Auth::user()->hasPermission('Maintenance Machines','Create')){
            abort(403);
        }
        $pageTitle = 'الماكينات';
        $machines = MaintenanceMachine::all();
        $storages = MaintenanceStorage::all();
        return view('maintenance::machines.index',compact(['pageTitle','machines','storages']));
    }//end of index function

    /*public function create()
    {
        return view('maintenance::create');
    }
//end of create function*/

    public function store(Request $request , MaintenanceMachine $machine)
    {
        if(!Auth::user()->hasPermission('Maintenance Machines','Create')){
            abort(403);
        }
        $request->validate([
           'machine_name_ar'=>'required|string|min:2|unique:maintenance_machines,machine_name_ar'.$machine->id,
           'machine_name_en'=>'required|string|min:2unique:maintenance_machines,machine_name_en'.$machine->id,
//           'machine_equipment_no' =>'required|unique:maintenance_machines,machine_equipment_no'.$machine->id,
            'machine_photo' => 'required|file|mimes:jpeg,jpg,png,bmp|max:1024',
            'machine_ami' =>'required|string|min:2|unique:maintenance_machines,machine_ami'.$machine->id,
            'machine_description'=>'required|string|unique:maintenance_machines,machine_description'.$machine->id,
            'maintenance_storage_id'=>'required|integer|exists:maintenance_storages,id',
        ]);

        $machines = new MaintenanceMachine([
            'machine_name_ar'=>$request->machine_name_ar,
            'machine_name_en'=>$request->machine_name_en,
//            'machine_equipment_no' =>$request->machine_equipment_no,
            'machine_ami' =>$request->machine_ami,
           // 'machine_description'=>$request->machine_description,
            'machine_description' => trim($request->input('machine_description')),
            'maintenance_storage_id'=>$request->maintenance_storage_id,
        ]);


        if ($request->hasFile('machine_photo')) {
        $filePath = $request->file('machine_photo')->store('public/maintenance_machines');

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

    /*public function show($id)
    {
        return view('maintenance::show');
    }*/


    public function edit(MaintenanceMachine $machine )
    {
        if(!Auth::user()->hasPermission('Maintenance Machines','Update')){
            abort(403);
        }
        $pageTitle = 'تعديل الماكينات';
        $storages =  MaintenanceStorage::all();
        return view('maintenance::machines.edit',compact(['pageTitle','machine','storages']));
    }//end of edit function


    public function update(Request $request, MaintenanceMachine $machine)
    {
        if(!Auth::user()->hasPermission('Maintenance Machines','Update')){
            abort(403);
        }
        $request->validate([
            'machine_name_ar'=>[
                'required',
                'string',
                'min:2',
                Rule::unique('maintenance_machines')->ignore($machine->id)
            ],
            'machine_name_en'=>[
                'required',
                'string',
                'min:2',
                Rule::unique('maintenance_machines')->ignore($machine->id)
            ],
            //'machine_equipment_no' =>['required', Rule::unique('maintenance_machines')->ignore($machine->id)],
            'machine_photo' => [
                'required',
                //Rule::unique('maintenance_machines')->ignore($machine->id),
            ],
            'machine_ami' =>[
                'required',
                //Rule::unique('maintenance_machines')->ignore($machine->id)
            ],
            'machine_description'=>[
                'required',
                Rule::unique('maintenance_machines')->ignore($machine->id)
            ],
            'maintenance_storage_id'=>'required|integer|exists:maintenance_storages,id',
        ]);
        if ($request->hasFile('machine_photo')) {
            Storage::delete($machine->machine_photo);
            $filePath = $request->file('machine_photo')->store('public/maintenance_machines');

            if ($filePath) {
                $machine->machine_photo = $filePath;
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
            }
        }

        $machine->machine_name_ar = $request->machine_name_ar;
        $machine->machine_name_en = $request->machine_name_en;
       // $machine->machine_equipment_no = $request->machine_equipment_no;
       // $machine->machine_photo = $request->machine_photo;
        $machine->machine_ami = $request->machine_ami;
        $machine->machine_description = $request->machine_description;
        $machine->maintenance_storage_id = $request->maintenance_storage_id;

        if ($machine->save())
        {
            return redirect(config('app.url').'/maintenance/machines')->with('success_msg','تمت عملية التعديل بنجاح');
        }
        else
        {
            return back()->withErrors('error_msg','فشلت عملية التعديل');
        }


    }//end of update function

    /**
     * @param MaintenanceMachine $machine
     * @param Request $request
     * @return $this|\Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy(MaintenanceMachine $machine , Request $request)
    {
        if(!Auth::user()->hasPermission('Maintenance Machines','Delete')){
            abort(403);
        }
        //Storage::delete( public_path('/public/maintenance_machines/' .$machine->machine_photo));

        //Storage::disk('public')->delete('/maintenance_machines/'.$machine->machine_photo);


        if ($machine->delete())
        {
            Storage::delete($machine->machine_photo);
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }
        else
        {
            return back()->withErrors('error_msg','فشلت عملية الحذف');
        }
    }//end of destroy function

}
