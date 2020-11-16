<?php

namespace Modules\Maintenance\Http\Controllers;

use foo\bar;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Maintenance\Entities\MaintenanceItem;
use Modules\Maintenance\Entities\MaintenanceStorage;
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
        if(!Auth::user()->hasPermission('Maintenance Stores','Read') && !Auth::user()->hasPermission('Maintenance Stores','Create')){
            abort(403);
        }
        $pageTitle="Storage";
        $storages=MaintenanceStorage::all();

        return view('maintenance::storages.index',compact(['pageTitle','storages']));


    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
  /*  public function create()
    {

//        return view('maintenance::storages.create',compact('pageTitle'));
    }*/

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request , MaintenanceStorage $storage)
    {

        if(!Auth::user()->hasPermission('Maintenance Stores','Create')){
            abort(403);
        }
        $request->validate([
                'storage_name_ar'=>'required|string|min:1|unique:maintenance_storages,storage_name_ar'.$storage->id,
                'storage_name_en'=>'required|string|min:1|unique:maintenance_storages,storage_name_en'.$storage->id,
                'location'=>'required'
            ]);

        $storages = new  MaintenanceStorage($request->all());
        if($storages->save()){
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
   /* public function show($id)
    {
        return view('maintenance::show');
    }*/

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(MaintenanceStorage $storage)
    {
        if(!Auth::user()->hasPermission('Maintenance Stores','Update')){
            abort(403);
        }
        $pageTitle = 'Storage Edit';

//
        return view('maintenance::storages.edit',compact(['pageTitle','storage']));
    }

    public function update(Request $request, MaintenanceStorage $storage)
    {

        if(!Auth::user()->hasPermission('Maintenance Stores','Update')){
            abort(403);
        }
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
            return redirect(url('/maintenance/storages'))->with('success_msg','تمت عملية التعديل بنجاح');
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
        if(!Auth::user()->hasPermission('Maintenance Stores','Delete')){
            abort(403);
        }


        $storage = $storage->load([ 'entries']);

        if ( count($storage->entries) > 0  ) {
            return back()->withErrors(['error_msg' => ' Can Not Delete This Storage , It Used In Another Table']);
        }

        if($storage->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
