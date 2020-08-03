<?php

namespace Modules\Maintenance\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Maintenance\Entities\MaintenanceType;
use Illuminate\Validation\Rule;

class TypeController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Maintenance Store Item Types','Read') && !Auth::user()->hasPermission('Maintenance Store Item Types','Create')){
            abort(403);
        }
        $pageTitle = 'الأنواع';
        $types = MaintenanceType::all();
        return view('maintenance::types.index',compact(['pageTitle','types']));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    /*public function create()
    {
        return view('maintenance::types.create');
    }*/

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request , MaintenanceType $type)
    {
        if(!Auth::user()->hasPermission('Maintenance Store Item Types','Create')){
            abort(403);
        }
        $request->validate([
            'type_name_ar'=>'required|string|min:2|unique:maintenance_types,type_name_ar'.$type->id,
            'type_name_en'=>'required|string|min:2|unique:maintenance_types,type_name_en'.$type->id,
        ]);

        $type = MaintenanceType::create($request->all());

        if ($type->save())
        {
            return back()->with('success_msg','تمت عملية الأضافه بنجاح');
        }
        else
        {
            return back()->withErrors('error_msg','فشلت عملية الأضافه')->withInput($request->input());
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    /*public function show($id)
    {
        return view('maintenance::show');
    }*/

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(MaintenanceType $type)
    {
        if(!Auth::user()->hasPermission('Maintenance Store Item Types','Update')){
            abort(403);
        }
        $pageTitle = 'تعديل ';

        return view('maintenance::types.edit',compact(['pageTitle','type']));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, MaintenanceType $type)
    {
        if(!Auth::user()->hasPermission('Maintenance Store Item Types','Update')){
            abort(403);
        }
        $request->validate([
          // 'type_name_ar'=>'required|string|min:2|unique:maintenance_types,type_name_ar'.$type->id,
            'type_name_ar' => [
                'required',
                'string',
                'min:2',
                Rule::unique('maintenance_types')->ignore($type->id)
            ],
            
           // 'type_name_en'=>'required|string|min:2|unique:maintenance_types,type_name_en'.$type->id,
            'type_name_en' => [
                'required',
                'string',
                'min:2',
                Rule::unique('maintenance_types')->ignore($type->id)
            ],
        ]);
        $type->type_name_ar = $request->type_name_ar;
        $type->type_name_en = $request->type_name_en;
        if ($type->save())
        {
            return redirect(config('app.url').'/maintenance/types')->with('success_msg','تمت عملية التعديل بنجاح');
        }
        else
        {
            return back()->withErrors('error_msg','فشلت عملية التعديل')->withErrors($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(MaintenanceType $type)
    {
        if(!Auth::user()->hasPermission('Maintenance Store Item Types','Delete')){
            abort(403);
        }

        if($type->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
