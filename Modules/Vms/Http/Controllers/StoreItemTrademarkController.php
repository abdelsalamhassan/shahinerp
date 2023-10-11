<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\StoreItemTrademark;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Modules\Vms\Http\Requests\StoreItemTrademarkRequest;
use Yajra\DataTables\Facades\DataTables;

class StoreItemTrademarkController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Items Trademarks','Read') && !Auth::user()->hasPermission('Items Trademarks','Create')){
            abort(403);
        }
        $itemTrademarks    = StoreItemTrademark::with('user')->select('store_item_trademarks.*');
        $pageTitle         = __('vms::vehicle.material_units');
        $lang              = app()->getLocale();
        if(request()->ajax()){
            return DataTables::of($itemTrademarks)
                ->addColumn('tbl_options' , function ($itemTrademark){
                    return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_itemTreadMark_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.'
                            <form class="inline-block frm_del_vClassification "   method="post"
                                  action="'.route('StoreItemTrademarks.delete',['storeItemTrademark' =>  $itemTrademark->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteItemTrademark">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>'
                        ;
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('vms::itemTrademarks.index',compact(['pageTitle','itemTrademarks' ,'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(StoreItemTrademarkRequest $request)
    {
        if(!Auth::user()->hasPermission('Items Trademarks','Create')){
            abort(403);
        }
        // $request->validate([
        //     'item_trademark_ar'      =>'required|unique:store_item_trademarks|max:190',
        //     'item_trademark_en'      =>'required|unique:store_item_trademarks|max:190'
        // ]);
        try{
            $itemTrademark = new StoreItemTrademark([
                'item_trademark_ar'      =>$request->item_trademark_ar,
                'item_trademark_en'      =>$request->item_trademark_en,
                'added_by'               =>Auth::user()->id
            ]);

            if($itemTrademark->save()){
      ///////// return back()->with('success_msg','تمت عملية الإضافة بنجاح');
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
    public function edit(StoreItemTrademark $storeItemTrademark)
    {
        if(!Auth::user()->hasPermission('Items Trademarks','Update')){
            abort(403);
        }
       // $pageTitle = 'تعديل تصنيف مواد';
        return response()->json($storeItemTrademark);
       // return view('vms::itemTrademarks.edit',compact(['pageTitle','storeItemTrademark']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(StoreItemTrademarkRequest $request, StoreItemTrademark $storeItemTrademark)
    {
        if(!Auth::user()->hasPermission('Items Trademarks','Update')){
            abort(403);
        }
        // $request->validate([
        //     'item_trademark_ar' => [
        //         'required',
        //         'max:190',
        //         Rule::unique('store_item_trademarks')->ignore($storeItemTrademark->id),
        //     ],
        //     'item_trademark_en' => [
        //         'required',
        //         'max:190',
        //         Rule::unique('store_item_trademarks')->ignore($storeItemTrademark->id),
        //     ]
        // ]);
        $storeItemTrademark->item_trademark_ar = $request->item_trademark_ar;
        $storeItemTrademark->item_trademark_en = $request->item_trademark_en;
        $storeItemTrademark->updated_by        = Auth::id();


        try{
            if($storeItemTrademark->save()){
                //return redirect(url('/vms/StoreItemTrademarks'))->with('success_msg','تمت عملية التعديل بنجاح');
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

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(StoreItemTrademark $storeItemTrademark)
    {
        if(!Auth::user()->hasPermission('Items Trademarks','Delete')){
            abort(403);
        }
        try{
            if($storeItemTrademark->delete()){
                //return back()->with('success_msg','تمت عملية الحذف بنجاح');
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
