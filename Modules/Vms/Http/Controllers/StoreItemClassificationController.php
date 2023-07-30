<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\StoreItemClassification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Modules\Vms\Http\Requests\StoreItemClassificationRequest;
use Yajra\DataTables\Facades\DataTables;

class StoreItemClassificationController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Items Classifications','Read') && !Auth::user()->hasPermission('Items Classifications','Create')){
            abort(403);
        }
        $itemClassifications    = StoreItemClassification::with('user');
        $pageTitle              = __('vms::vehicle.ItemsClassification');
        $lang      = app()->getLocale();
        if(request()->ajax()){
            return DataTables::of($itemClassifications)
                ->addColumn('tbl_options' , function ($itemClassification){
                    return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_itemClassification_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.'
                            <form class="inline-block frm_del_vClassification "   method="post"
                                  action="'.route('StoreItemClassifications.delete',['storeItemClassification' =>  $itemClassification->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteItemClassification">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>'
                        ;
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('vms::itemClassifications.index',compact(['pageTitle','itemClassifications' , 'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(StoreItemClassificationRequest $request)
    {
        if(!Auth::user()->hasPermission('Items Classifications','Create')){
            abort(403);
        }
        // $request->validate([
        //     'item_classification_ar'      =>'required|unique:store_item_classifications|max:190',
        //     'item_classification_en'      =>'required|unique:store_item_classifications|max:190'
        // ]);
        try{
            $itemClassification = new StoreItemClassification([
                'item_classification_ar'      =>$request->item_classification_ar,
                'item_classification_en'      =>$request->item_classification_en,
                'added_by'                    =>Auth::user()->id
            ]);
    
            if($itemClassification->save()){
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
    public function edit(StoreItemClassification $storeItemClassification)
    {
        if(!Auth::user()->hasPermission('Items Classifications','Update')){
            abort(403);
        }
       // $pageTitle = 'تعديل تصنيف مواد';
       return response()->json($storeItemClassification);
       // return view('vms::itemClassifications.edit',compact(['pageTitle','storeItemClassification']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(StoreItemClassificationRequest $request, StoreItemClassification $storeItemClassification)
    {
        if(!Auth::user()->hasPermission('Items Classifications','Update')){
            abort(403);
        }
        // $request->validate([
        //     'item_classification_ar' => [
        //         'required',
        //         'max:190',
        //         Rule::unique('store_item_classifications')->ignore($storeItemClassification->id),
        //     ],
        //     'item_classification_en' => [
        //         'required',
        //         'max:190',
        //         Rule::unique('store_item_classifications')->ignore($storeItemClassification->id),
        //     ]
        // ]);
        $storeItemClassification->item_classification_ar = $request->item_classification_ar;
        $storeItemClassification->item_classification_en = $request->item_classification_en;
        $storeItemClassification->updated_by             = Auth::id();

        if($storeItemClassification->itemType->count()){
            return response()->json([
                'success'   => true,
                'status'    => 500,
                'message'   => "You Can not update This Record",                
            ],500);
        }else{
            try{
                if($storeItemClassification->save()){
                    // return redirect(url('/vms/StoreItemClassifications'))->with('success_msg','تمت عملية التعديل بنجاح');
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
    public function destroy(StoreItemClassification $storeItemClassification)
    {
        if(!Auth::user()->hasPermission('Items Classifications','Delete')){
            abort(403);
        }
        if($storeItemClassification->itemType->count()){
            return response()->json([
                'success'   => true,
                'status'    => 500,
                'message'   => "You Can not delete This Record",                
            ],500);
        }else{
            try{
                if($storeItemClassification->delete()){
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
}