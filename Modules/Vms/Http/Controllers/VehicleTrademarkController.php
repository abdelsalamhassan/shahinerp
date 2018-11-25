<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Modules\Vms\Entities\VehicleTradeMark;

class VehicleTrademarkController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $vTrademarks     = VehicleTradeMark::all();
        $pageTitle  = 'طراز المركبات';
        return view('vms::vTradeMarks.index',compact(['pageTitle','vTrademarks']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'vehicle_trademark_ar'=>'required|unique:vehicle_trademarks|max:255',
            'vehicle_trademark_en'=>'required|unique:vehicle_trademarks|max:255'
        ]);

        $vTrademark = new VehicleTradeMark([
            'vehicle_trademark_ar'  =>$request->vehicle_trademark_ar,
            'vehicle_trademark_en'  =>$request->vehicle_trademark_en,
            'added_by'          =>Auth::user()->id
        ]);

        if($vTrademark->save()){
            return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(VehicleTradeMark $vehicleTrademark)
    {
        $pageTitle = 'تعديل نوع مركبة';
        return view('vms::vTradeMarks.edit',compact(['pageTitle','vehicleTrademark']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, VehicleTradeMark $vehicleTrademark)
    {
        $request->validate([
            'vehicle_trademark_ar' => [
                'required',
                'max:255',
                Rule::unique('vehicle_trademarks')->ignore($vehicleTrademark->id),
            ],
            'vehicle_trademark_en' => [
                'required',
                'max:255',
                Rule::unique('vehicle_trademarks')->ignore($vehicleTrademark->id),
            ]
        ]);
        $vehicleTrademark->vehicle_trademark_ar = $request->vehicle_trademark_ar;
        $vehicleTrademark->vehicle_trademark_en = $request->vehicle_trademark_en;


        if($vehicleTrademark->save()){
            return redirect('vms/VehicleTrademarks')->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(VehicleTradeMark $vehicleTrademark)
    {
        if($vehicleTrademark->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
