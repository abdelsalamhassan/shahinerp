<?php

namespace Modules\Vms\Http\Controllers;

use function count;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use function implode;
use Modules\Vms\Entities\StoreItem;
use Modules\Vms\Entities\StoreItemClassification;
use Modules\Vms\Entities\StoreItemType;
use Modules\Vms\Entities\StoreItemTrademark;
use Modules\Vms\Entities\StoreItemUnit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Modules\Vms\Http\Requests\StoreItemRequest;
use Yajra\DataTables\Facades\DataTables;

use function trim;

class StoreItemController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Store Items','Read') && !Auth::user()->hasPermission('Store Items','Create')){
            abort(403);
        }
        $itemClassifications    = StoreItemClassification::all();
        $itemTypes              = StoreItemType::all();
        $itemTrademarks         = StoreItemTrademark::all();
        $units                  = StoreItemUnit::all();
        $storeItems             = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit','user'])->latest()->select('store_items.*');
        $pageTitle              = 'مواد المستودع';
        $lang                   = app()->getLocale();
        if(request()->ajax()){
            return DataTables::of($storeItems)
                ->filterColumn('itemType.itemClassification.item_class_name', function($query, $keyword){
                    $query->whereHas('itemType.itemClassification',function($q)use($keyword){
                        $q->where('item_classification_ar','like',"%$keyword%")
                        ->orWhere('item_classification_en','like',"%$keyword%");
                    });
                })
                ->orderColumn('itemType.itemClassification.item_class_name', function ($query, $order) {
                    $query->orderBy('store_item_classifications.item_classification_en',$order);
                  })
                ->editColumn('item_trademark.trademark_name' , function($storeItem){
                    if($storeItem->itemTrademark){
                        return $storeItem->itemTrademark->trademark_name;
                    }
                    return '';
                })
                ->filterColumn('itemTrademark.trademark_name', function($query, $keyword){
                    $query->whereHas('itemTrademark',function($q)use($keyword){
                        $q->where('item_trademark_ar','like',"%$keyword%")
                        ->orWhere('item_trademark_en','like',"%$keyword%");
                    });
                })
                ->orderColumn('itemTrademark.trademark_name', function ($query, $order) {
                    $query->orderBy('store_item_trademarks.item_trademark_en',$order);
                })
                ->filterColumn('itemType.item_type_name' , function($query , $keyword){
                    $query->whereHas('itemType' , function($q) use($keyword){
                        $q->where('item_type_ar','like',"%$keyword%")
                        ->orWhere('item_type_en','like',"%$keyword%");
                    });
                })
                ->orderColumn('itemType.item_type_name', function ($query, $order) {
                    $query->orderBy('store_item_types.item_type_en',$order);
                })
                ->filterColumn('itemUnit.item_unit_name' , function($query , $keyword){
                    $query->whereHas('itemUnit' , function($q)use($keyword){
                        $q->where('item_unit_ar' , 'like' , "%$keyword%")
                        ->orWhere('item_unit_en' , 'like' , "%$keyword%");
                    });
                })
                ->orderColumn('itemUnit.item_unit_name', function ($query, $order) {
                    $query->orderBy('store_item_units.item_unit_en',$order);
                })
                ->editColumn('itemTotalQuantity' , function($storeItem){
                    return $storeItem->itemTotalQuantity();
                })
                ->filterColumn('itemTotalQuantity' ,function($query , $keyword){
                    $query->whereHas('itemQuantities' , function($q)use($keyword){
                        $q->where('available_quantity' , 'like' , "%$keyword%");
                    });
                })
                ->editColumn('itemFreeQuantity' , function($storeItem){
                    return $storeItem->itemFreeQuantity();
                })
                ->filterColumn('itemFreeQuantity' ,function($query , $keyword){
                    $query->whereHas('itemFreeQuantities' , function($q)use($keyword){
                        $q->where('available_quantity' , 'like' , "%$keyword%");
                    });
                })
                ->editColumn('itemReservedQuantity' , function($storeItem){
                    return $storeItem->itemReservedQuantity();
                })
                ->filterColumn('itemReservedQuantity' ,function($query , $keyword){
                    $query->whereHas('itemReservedQuantities' , function($q)use($keyword){
                        $q->where('available_quantity' , 'like' , "%$keyword%");
                    });
                })
                ->addColumn('tbl_options' , function ($storeItem){
                    $options = ''; 
                    if(!(empty($storeItem->item_code) || empty($storeItem->item_description))){
                    $options.= '<button type="button" class="btn btn-primary btn-icon-anim btn-square btn-xsm" title="Print Item Barcode" onclick="print_vms_item_barcode(\''.$storeItem->item_code.'\',\''.$storeItem->item_description.'\')">
                                   <i class="fa fa-barcode"></i>
                                </button>' ;
                    }
                    
                    $options.= '<button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_storeItem_btn" >
                        <i class="fa fa-pencil"></i> </button>
                        '.'
                        <form class="inline-block frm_del_vClassification " method="post"
                            action="'.route('StoreItems.delete',['storeItem' =>  $storeItem->id]).'" >'
                            .csrf_field()
                            .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteStoreItem">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>';
                    return $options;
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('vms::storeItems.index',compact(['pageTitle','itemTypes','itemTrademarks','units','storeItems','itemClassifications' , 'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(StoreItemRequest $request)
    {
        if(!Auth::user()->hasPermission('Store Items','Create')){
            abort(403);
        }
        // $request->validate([
        //     'item_type_id'          =>'required|integer|exists:store_item_types,id',
        //     'item_code'             =>'required|string|max:190|unique:store_items',
        //     'item_trademark_id'     =>'nullable|integer|exists:store_item_trademarks,id',
        //     'item_specifications'   =>'nullable|string|max:190',
        //     'item_unit_id'          =>'required|integer|exists:store_item_units,id',
        //     'maximum_quantity'      =>'integer|nullable|min:1'
        // ]);

        $item_exists = StoreItem::where([
            ['item_type_id','=',$request->item_type_id],
            ['item_trademark_id','=',$request->item_trademark_id],
            ['item_specifications','=',$request->item_specifications]
        ])->get();

        if(count($item_exists)){
          //  return back()->withErrors(['error_msg'=>'بيانات الصنف تم إدخالها سابقا'])->withInput($request->input());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'بيانات الصنف تم إدخالها سابقا',
                ],500);
        }
        $item_type      = StoreItemType::findOrFail($request->item_type_id);
        $item_trademark = StoreItemTrademark::find($request->item_trademark_id);
        $desc_ar = trim($item_type->item_type_ar.' '.(($item_trademark)?$item_trademark->item_trademark_ar:'').' '.$request->item_specifications);
        $desc_en = trim($item_type->item_type_en.' '.(($item_trademark)?$item_trademark->item_trademark_en:'').' '.$request->item_specifications);

        try{
            $storeItem = new StoreItem([
                'item_type_id'          =>$request->item_type_id,
                'item_code'             =>$request->item_code,
                'item_trademark_id'     =>$request->item_trademark_id,
                'item_specifications'   =>$request->item_specifications,
                'item_description_ar'   =>$desc_ar,
                'item_description_en'   =>$desc_en,
                'item_unit_id'          =>$request->item_unit_id,
                'maximum_quantity'      =>$request->maximum_quantity,
                'added_by'               =>Auth::user()->id
            ]);
    
            if($storeItem->save()){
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
    public function edit(StoreItem $storeItem)
    {
        if(!Auth::user()->hasPermission('Store Items','Update')){
            abort(403);
        }
        //$pageTitle = 'تعديل مادة';
        $itemTypes              = StoreItemType::all();
        $itemTrademarks         = StoreItemTrademark::all();
        $itemUnits              = StoreItemUnit::all();
        return response()->json($storeItem);
       // return view('vms::storeItems.edit',compact(['pageTitle','storeItem','itemTypes','itemTrademarks','itemUnits']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(StoreItemRequest $request, StoreItem $storeItem)
    {
        if(!Auth::user()->hasPermission('Store Items','Update')){
            abort(403);
        }
        // $request->validate([
        //     'item_type_id'          =>'required|integer|exists:store_item_types,id',
        //     'item_code'             =>'required|string|max:190|unique:store_items,item_code,'.$storeItem->id,
        //     'item_trademark_id'     =>'nullable|integer|exists:store_item_trademarks,id',
        //     'item_specifications'   =>'nullable|string|max:190',
        //     'item_unit_id'          =>'required|integer|exists:store_item_units,id',
        //     'maximum_quantity'      =>'integer|nullable|min:1'
        // ]);

        $item_exists = StoreItem::where([
            ['item_type_id','=',$request->item_type_id],
            ['item_code','=',$request->item_code],
            ['item_trademark_id','=',$request->item_trademark_id],
            ['item_specifications','=',$request->item_specifications],
//            ['item_unit_id','=',$request->item_unit_id],
            ['id','!=',$storeItem->id]
        ])->get();

        if(count($item_exists)){
            //return back()->withErrors(['error_msg'=>'بيانات الصنف تم إدخالها سابقا'])->withInput($request->input());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'بيانات الصنف تم إدخالها سابقا',
                ],500);
        }

        $item_type      = StoreItemType::findOrFail($request->item_type_id);
        $item_trademark = StoreItemTrademark::find($request->item_trademark_id);
        $desc_ar = $item_type->item_type_ar.' '.(($item_trademark)?$item_trademark->item_trademark_ar:'').' '.$request->item_specifications;
        $desc_en = $item_type->item_type_en.' '.(($item_trademark)?$item_trademark->item_trademark_en:'').' '.$request->item_specifications;


        $storeItem->item_type_id        = $request->item_type_id;
        $storeItem->item_code           = $request->item_code;
        $storeItem->item_trademark_id   = $request->item_trademark_id;
        $storeItem->item_specifications = $request->item_specifications;
        $storeItem->item_description_ar = $desc_ar;
        $storeItem->item_description_en = $desc_en;
        $storeItem->item_unit_id        = $request->item_unit_id;
        $storeItem->maximum_quantity    = $request->maximum_quantity;
        $storeItem->updated_by          = Auth::id();


        try{
            if($storeItem->save()){
                //return redirect(url('/vms/StoreItems'))->with('success_msg','تمت عملية التعديل بنجاح');
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>__('vms::vehicle.Record has been updated successfully'),
                ],200);
            }else{
               // return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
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
    public function destroy(StoreItem $storeItem)
    {
        if(!Auth::user()->hasPermission('Store Items','Delete')){
            abort(403);
        }
        try{
            if($storeItem->delete()){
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