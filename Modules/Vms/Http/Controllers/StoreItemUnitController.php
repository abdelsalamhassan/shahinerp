<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\StoreItemUnit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Modules\Vms\Http\Requests\StoreItemUnitRequest;
use Yajra\DataTables\Facades\DataTables;

class StoreItemUnitController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Items Units','Read') && !Auth::user()->hasPermission('Items Units','Create')){
            abort(403);
        }
        $itemUnits  = StoreItemUnit::with('user')->latest();
        $pageTitle  = __('vms::vehicle.material_units');
        $lang      = app()->getLocale();
        if(request()->ajax()){
            return DataTables::of($itemUnits)
                ->addColumn('tbl_options' , function ($itemUnit){
                    return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_itemUnit_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.'
                            <form class="inline-block frm_del_vClassification "   method="post"
                                  action="'.route('StoreItemUnits.delete',['storeItemUnit' =>  $itemUnit->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteItemUnit">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>'
                        ;
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }

        return view('vms::itemUnits.index',compact(['pageTitle','itemUnits' , 'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(StoreItemUnitRequest $request)
    {
        if(!Auth::user()->hasPermission('Items Units','Create')){
            abort(403);
        }
        // $request->validate([
        //     'item_unit_ar'      =>'required|unique:store_item_units|max:190',
        //     'item_unit_en'      =>'required|unique:store_item_units|max:190'
        // ]);
        try{
            $itemUnit = new StoreItemUnit([
                'item_unit_ar'      =>$request->item_unit_ar,
                'item_unit_en'      =>$request->item_unit_en,
                'added_by'          =>Auth::user()->id
            ]);
    
            if($itemUnit->save()){
                //return back()->with('success_msg','تمت عملية الإضافة بنجاح');
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('vms::vehicle.Record has been added successfully'),
    
                ],200);
            }else{
               // return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
               return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => __('vms::vehicle.Adding has been failed'),
                ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   => __('vms::vehicle.Adding has been failed'),
            ],500);
        }
       
    }
    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(StoreItemUnit $storeItemUnit)
    {
        if(!Auth::user()->hasPermission('Items Units','Update')){
            abort(403);
        }
       // $pageTitle = 'تعديل وحدة مادة';
        return response()->json($storeItemUnit);
       // return view('vms::itemUnits.edit',compact(['pageTitle','storeItemUnit']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(StoreItemUnitRequest $request, StoreItemUnit $storeItemUnit)
    {
        if(!Auth::user()->hasPermission('Items Units','Update')){
            abort(403);
        }
        // $request->validate([
        //     'item_unit_ar' => [
        //         'required',
        //         'max:190',
        //         Rule::unique('store_item_units')->ignore($storeItemUnit->id),
        //     ],
        //     'item_unit_en' => [
        //         'required',
        //         'max:190',
        //         Rule::unique('store_item_units')->ignore($storeItemUnit->id),
        //     ]
        // ]);
        $storeItemUnit->item_unit_ar = $request->item_unit_ar;
        $storeItemUnit->item_unit_en = $request->item_unit_en;
        $storeItemUnit->updated_by   = Auth::id();
     
        if($storeItemUnit->storeItem->count())
        {
            return response()->json([
                'success'   => true,
                'status'    => 500,
                'message'   => "You Can not Update This Record",                
            ],500);
        }
        else{
            try{
                if($storeItemUnit->save()){
                    //return redirect(url('/vms/StoreItemUnits'))->with('success_msg','تمت عملية التعديل بنجاح');
                    return response()->json([
                        'success'   => true,
                        'status'    => 200,
                        'errors'    => [],
                        'message'   =>__('vms::vehicle.Record has been updated successfully'),
                    ],200);
                }else{
                    //return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
                    return response()->json([
                        'success'   => false,
                        'status'    => 500,
                        'errors'    => ['فشلت عملية التعديل'],
                        'message'   => __('vms::vehicle.Updating has been failed'),
                    ],500);
                }
            }catch(\Throwable $e){
                Log::error($e->getMessage());
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['Unexpected error occured, kindly contact system admin'],
                    'message'   => __('vms::vehicle.Updating has been failed'),
                ],500);
            }
        }
       
        
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(StoreItemUnit $storeItemUnit)
    {
        if(!Auth::user()->hasPermission('Items Units','Delete')){
            abort(403);
        }
        if($storeItemUnit->storeItem->count())
        {
            return response()->json([
                'success'   => true,
                'status'    => 500,
                'message'   => "You Can not Delete This Record",                
            ],500);
        }
        else{
            try{
                if($storeItemUnit->delete()){
                   // return back()->with('success_msg','تمت عملية الحذف بنجاح');
                    return response()->json([
                        'success'   => true,
                        'status'    => 200,
                        'message'   => __('vms::vehicle.Record has been deleted successfully'),
                    ],200);
                }else{
                   // return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
                    return response()->json([
                        'success'   => false,
                        'status'    => 500,
                        'message'   =>  __('vms::vehicle.The deletion has been failed'),
                    ],500);
                }
            }catch(\Throwable $e){
                Log::error($e->getMessage());
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'message'   =>  __('vms::vehicle.The deletion has been failed'),
                ],500);
            }
        }
        
        
    }
}