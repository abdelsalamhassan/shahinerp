<?php

namespace Modules\Maintenance\Http\Controllers;

//use function GuzzleHttp\Promise\all;
use foo\bar;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
//use Illuminate\Support\Facades\Validator;
use Modules\Maintenance\Entities\MaintenanceItem;
use Modules\Maintenance\Entities\MaintenanceStorage;
//use Sabberworm\CSS\Rule\Rule;
use Illuminate\Validation\Rule;
use function Sodium\compare;

class StorageController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {

        $pageTitle="Maintenance";
        $storages=MaintenanceStorage::all();

        return view('maintenance::storages.index',compact(['pageTitle','storages']));


    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
//        $pageTitle = "اضافة مخزن جديد";
//
//        return view('maintenance::storages.create',compact('pageTitle'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request , MaintenanceStorage $storage)
    {



        $request->validate([
                'storage_name_ar'=>'required|string|min:2|unique:maintenance_storages,storage_name_ar'.$storage->id,
                'storage_name_en'=>'required|string|min:2|unique:maintenance_storages,storage_name_en'.$storage->id,
                'location'=>'required'
            ]);

//           $storages= new  MaintenanceStorage([
//               'storage_name_ar' => $request->storage_name_ar,
//               'storage_name_en' => $request->storage_name_en,
//               'location' => $request->location,
//           ]);
        $storages = new  MaintenanceStorage($request->all());
        //dd($storages);
        if($storages->save()){
//            return redirect()->route('storages.index')->with('success_msg','تمت عملية الإضافة بنجاح');
          return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
        }


    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('maintenance::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(MaintenanceStorage $storage)
    {
        $pageTitle = 'تعديل مادة';

//
        return view('maintenance::storages.edit',compact(['pageTitle','storage']));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, MaintenanceStorage $storage)
    {

        $request->validate([
            'storage_name_ar'=>[
                'required',
                'string',
                'min:2',
                Rule::unique('maintenance_storages')->ignore($storage->id),
            ],
            'storage_name_en' => [
                'required',
                'string',
                'min:2',
                Rule::unique('maintenance_storages')->ignore($storage->id),
            ],
            'location'=>'required|string|min:2',
        ]);

              //MaintenanceStorage::update($storage);
        $storage->storage_name_ar = $request->storage_name_ar;
        $storage->storage_name_en = $request->storage_name_en;
        $storage->location = $request->location;

        if($storage->save())
        {
            return redirect('maintenance/storages')->with('success_msg','تمت عملية التعديل بنجاح');
        }
        else
        {
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(MaintenanceStorage $storage)
    {
        if($storage->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
