<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Modules\Vms\Entities\VehicleTrademark;
use Yajra\DataTables\Facades\DataTables;

class VehicleTrademarkController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Vehicles Trademarks','Read') && !Auth::user()->hasPermission('Vehicles Trademarks','Create')){
            abort(403);
        }
        $vTrademarks     = VehicleTrademark::with('user');
        $pageTitle  = 'طراز المركبات';
        if(request()->ajax()){
            return DataTables::of($vTrademarks)
                ->addColumn('tbl_options' , function ($vTrademark){
                    return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_vehicleClassifications_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="'.route('VehicleClassifications.delete',['id' =>  $vTrademark->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteVehicleClassifications">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>'
                        ;
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('vms::vTradeMarks.index',compact(['pageTitle','vTrademarks']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Trademarks','Create')){
            abort(403);
        }
        $request->validate([
            'vehicle_trademark_ar'=>'required|unique:vehicle_trademarks|max:190',
            'vehicle_trademark_en'=>'required|unique:vehicle_trademarks|max:190'
        ]);

        $vTrademark = new VehicleTrademark([
            'vehicle_trademark_ar'  =>$request->vehicle_trademark_ar,
            'vehicle_trademark_en'  =>$request->vehicle_trademark_en,
            'added_by'          =>Auth::user()->id
        ]);

        if($vTrademark->save()){
            //return back()->with('success_msg','تمت عملية الإضافة بنجاح');
            return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   => 'تمت عملية الإضافة بنجاح',
            ],200);
        }else{
           // return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => "فشلت عملية الإضافة"
            ],500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(VehicleTrademark $vehicleTrademark)
    {
        if(!Auth::user()->hasPermission('Vehicles Trademarks','Update')){
            abort(403);
        }
        $pageTitle = 'تعديل نوع مركبة';
        return view('vms::vTradeMarks.edit',compact(['pageTitle','vehicleTrademark']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, VehicleTrademark $vehicleTrademark)
    {
        if(!Auth::user()->hasPermission('Vehicles Trademarks','Update')){
            abort(403);
        }
        $request->validate([
            'vehicle_trademark_ar' => [
                'required',
                'max:190',
                Rule::unique('vehicle_trademarks')->ignore($vehicleTrademark->id),
            ],
            'vehicle_trademark_en' => [
                'required',
                'max:190',
                Rule::unique('vehicle_trademarks')->ignore($vehicleTrademark->id),
            ]
        ]);
        $vehicleTrademark->vehicle_trademark_ar = $request->vehicle_trademark_ar;
        $vehicleTrademark->vehicle_trademark_en = $request->vehicle_trademark_en;


        if($vehicleTrademark->save()){
            return redirect('/vms/VehicleTrademarks')->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(VehicleTrademark $vehicleTrademark)
    {
        if(!Auth::user()->hasPermission('Vehicles Trademarks','Delete')){
            abort(403);
        }
        if($vehicleTrademark->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}