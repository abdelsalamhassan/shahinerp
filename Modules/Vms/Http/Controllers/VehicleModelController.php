<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\VehicleModel;
use Modules\Vms\Entities\VehicleTrademark;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
class VehicleModelController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Vehicles Models','Read') && !Auth::user()->hasPermission('Vehicles Models','Create')){
            abort(403);
        }
        $vModels        = VehicleModel::all();
        $pageTitle      = 'طراز المركبات';
        $vTrademarks    = VehicleTrademark::all();
        return view('vms::vModels.index',compact(['pageTitle','vModels','vTrademarks']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Models','Create')){
            abort(403);
        }
        $request->validate([
            'vehicle_trademark_id'  =>'required|integer|exists:vehicle_trademarks,id',
            'vehicle_model_ar'      =>'required|max:190',//unique:vehicle_models|
            'vehicle_model_en'      =>'required|max:190'//unique:vehicle_models|
        ]);
        $item_exists = VehicleModel::where([
            ['vehicle_trademark_id','=',$request->vehicle_trademark_id],
            ['vehicle_model_ar','=',$request->vehicle_model_ar]
        ])->get();


        if(count($item_exists)){
            return back()->withErrors(['error_msg'=>'بيانات طراز المركبة تم إدخالها سابقا'])->withInput($request->input());
        }

        $vModel = new VehicleModel([
            'vehicle_trademark_id'  =>$request->vehicle_trademark_id,
            'vehicle_model_ar'      =>$request->vehicle_model_ar,
            'vehicle_model_en'      =>$request->vehicle_model_en,
            'added_by'              =>Auth::user()->id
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
    public function edit(VehicleModel $vehicleModel)
    {
        if(!Auth::user()->hasPermission('Vehicles Models','Update')){
            abort(403);
        }
        $pageTitle   = 'تعديل طراز مركبة';
        $vTrademarks = VehicleTrademark::all();
        return view('vms::vModels.edit',compact(['pageTitle','vehicleModel','vTrademarks']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, VehicleModel $vehicleModel)
    {
        if(!Auth::user()->hasPermission('Vehicles Models','Update')){
            abort(403);
        }
        $request->validate([
            'vehicle_trademark_id'  =>'required|integer|exists:vehicle_trademarks,id',
            'vehicle_model_ar'      => [
                'required',
                'max:190',
//                Rule::unique('vehicle_models')->ignore($vehicleModel->id),
            ],
            'vehicle_model_en'      => [
                'required',
                'max:190',
//                Rule::unique('vehicle_models')->ignore($vehicleModel->id),
            ]
        ]);


        $item_exists = VehicleModel::where([
            ['id','!=',$vehicleModel->id],
            ['vehicle_trademark_id','=',$request->vehicle_trademark_id],
            ['vehicle_model_ar','=',$request->vehicle_model_ar]
        ])->get();
        if(count($item_exists)){
            return back()->withErrors(['error_msg'=>'بيانات طراز المركبة تم إدخالها سابقا'])->withInput($request->input());
        }


        $vehicleModel->vehicle_trademark_id = $request->vehicle_trademark_id;
        $vehicleModel->vehicle_model_ar     = $request->vehicle_model_ar;
        $vehicleModel->vehicle_model_en     = $request->vehicle_model_en;


        if($vehicleModel->save()){
            return redirect(config('app.url').'/vms/VehicleModels')->with('success_msg','تمت عملية التعديل بنجاح');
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
        if(!Auth::user()->hasPermission('Vehicles Models','Delete')){
            abort(403);
        }
        if($vModel->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
