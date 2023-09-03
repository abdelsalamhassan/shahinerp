<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\StoreItemType;
use Modules\Vms\Entities\StoreItemClassification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Modules\Vms\Http\Requests\StoreItemTypeRequest;
use NumberToWords\Legacy\Numbers\Words\Locale\Tr;
use Yajra\DataTables\Facades\DataTables;

class StoreItemTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Items Types','Read') && !Auth::user()->hasPermission('Items Types','Create')){
            abort(403);
        }
        $itemTypes          = StoreItemType::with(['itemClassification','user']);
        $itemClassifications= StoreItemClassification::all();
        $pageTitle          = __('vms::vehicle.ItemTypes');
        $lang      = app()->getLocale();
        if(request()->ajax()){
            return DataTables::of($itemTypes)
                ->filterColumn('itemClassification.item_class_name', function($query, $keyword){
                    $query->whereHas('itemClassification',function($q)use($keyword){
                        $q->where('item_classification_ar','like',"%$keyword%")
                        ->orWhere('item_classification_en','like',"%$keyword%");
                    });
                })
                ->orderColumn('itemClassification.item_class_name', function ($query, $order) {
                    $query->orderBy('store_item_classifications.id',$order);
                  })
                ->addColumn('tbl_options' , function ($itemType){
                    return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_itemType_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.'
                            <form class="inline-block frm_del_vClassification "   method="post"
                                  action="'.route('StoreItemTypes.delete',['storeItemType' =>  $itemType->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteItemtype">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>'
                        ;
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('vms::itemTypes.index',compact(['pageTitle','itemTypes','itemClassifications' , 'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(StoreItemTypeRequest $request)
    {
        if(!Auth::user()->hasPermission('Items Types','Create')){
            abort(403);
        }
        // $request->validate([
        //     'item_classification_id'        =>'required|integer|exists:store_item_classifications,id',
        //     'item_type_ar'                  =>'required|unique:store_item_types|max:190',
        //     'item_type_en'                  =>'required|unique:store_item_types|max:190'
        // ]);
        try{
            $itemType = new StoreItemType([
                'item_classification_id'=>$request->item_classification_id,
                'item_type_ar'          =>$request->item_type_ar,
                'item_type_en'          =>$request->item_type_en,
                'added_by'              =>Auth::user()->id
            ]);
    
            if($itemType->save()){
              //  return back()->with('success_msg','تمت عملية الإضافة بنجاح');
                 return response()->json([
                        'success'   => true,
                        'status'    => 200,
                        'errors'    => [],
                        'message'   => __('vms::vehicle.Record has been added successfully'),
        
                    ],200);
            }else{
                //return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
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
    public function edit(StoreItemType $storeItemType)
    {
        if(!Auth::user()->hasPermission('Items Types','Update')){
            abort(403);
        }
       // $pageTitle          = 'تعديل تصنيف مواد';
        return response()->json($storeItemType);
       // return view('vms::itemTypes.edit',compact(['pageTitle','storeItemType','itemClassifications']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(StoreItemTypeRequest $request, StoreItemType $storeItemType)
    {
        if(!Auth::user()->hasPermission('Items Types','Update')){
            abort(403);
        }
        // $request->validate([
        //     'item_classification_id'=>'required|integer|exists:store_item_classifications,id',
        //     'item_type_ar'          => [
        //         'required',
        //         'max:190',
        //         Rule::unique('store_item_types')->ignore($storeItemType->id),
        //     ],
        //     'item_type_en'          => [
        //         'required',
        //         'max:190',
        //         Rule::unique('store_item_types')->ignore($storeItemType->id),
        //     ]
        // ]);
            $storeItemType->item_classification_id  = $request->item_classification_id;
            $storeItemType->item_type_ar            = $request->item_type_ar;
            $storeItemType->item_type_en            = $request->item_type_en;
            $storeItemType->updated_by              = Auth::id();

            if($storeItemType->storeItem->count())
            {
                return response()->json([
                    'success'   => true,
                    'status'    => 500,
                    'message'   => "You Can not update This Record",                
                ],500);
            }
            else{
                try
                {
                    if($storeItemType->save()){
                    // return redirect(url('/vms/StoreItemTypes'))->with('success_msg','تمت عملية التعديل بنجاح');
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
    public function destroy(StoreItemType $storeItemType)
    {
        if(!Auth::user()->hasPermission('Items Types','Delete')){
            abort(403);
        }
         
        if($storeItemType->storeItem->count())
        {
            return response()->json([
                'success'   => true,
                'status'    => 500,
                'message'   => "You Can not Delete This Record",                
            ],500);
        }
        else{
            try{
                if($storeItemType->delete()){
                    // return back()->with('success_msg','تمت عملية الحذف بنجاح');
                    return response()->json([
                        'success'   => true,
                        'status'    => 200,
                        'message'   => __('vms::vehicle.Record has been deleted successfully'),
                    ],200);
                }else{
                    //return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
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