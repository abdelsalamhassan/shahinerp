<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\VehicleModel;

class VehicleModelController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $vModels     = VehicleModel::all();
        $pageTitle  = 'طراز المركبات';
        return view('vms::vModels.index',compact(['pageTitle','vModels']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'vehicle_model_ar'=>'required|unique:vehicle_models|max:255',
            'vehicle_model_en'=>'required|unique:vehicle_models|max:255'
        ]);

        $vModel = new VehicleModel([
            'vehicle_model_ar'  =>$request->vehicle_model_ar,
            'vehicle_model_en'  =>$request->vehicle_model_en,
            'added_by'          =>Auth::user()->id
        ]);

        if($vModel->save()){
            return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(VehicleModel $vModel)
    {
        $pageTitle = 'تعديل نوع مركبة';
        return view('vms::vTypes.edit',compact(['pageTitle','vModel']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, VehicleModel $vModel)
    {
        $request->validate([
            'vehicle_model_ar' => [
                'required',
                'max:255',
                Rule::unique('vehicle_models')->ignore($vModel->id),
            ],
            'vehicle_model_en' => [
                'required',
                'max:255',
                Rule::unique('vehicle_models')->ignore($vModel->id),
            ]
        ]);
        $vModel->vehicle_model_ar = $request->vehicle_model_ar;
        $vModel->vehicle_model_en = $request->vehicle_model_en;


        if($vModel->save()){
            return redirect('vms/VehicleModels')->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(VehicleModel $vModel)
    {
        if($vModel->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
