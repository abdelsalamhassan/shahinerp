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
use Illuminate\Validation\Rule;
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
        $storeItems             = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit','user'])->latest();
        $pageTitle              = 'مواد المستودع';
        $lang                   = app()->getLocale();
        if(request()->ajax()){
            return DataTables::of($storeItems)
                // ->filterColumn('itemClassification.item_class_name', function($query, $keyword){
                //     $query->whereHas('itemClassification',function($q)use($keyword){
                //         $q->where('item_classification_ar','like',"%$keyword%")
                //         ->orWhere('item_classification_en','like',"%$keyword%");
                //     });
                // })
                // ->orderColumn('itemClassification.item_class_name', function ($query, $order) {
                //     $query->orderBy('store_item_classifications.id',$order);
                //   })
                ->editColumn('item_trademark.trademark_name' , function($storeItem){
                    if($storeItem->itemTrademark){
                        return $storeItem->itemTrademark->trademark_name;
                    }
                    return '';
                })
                ->editColumn('itemTotalQuantity' , function($storeItem){
                    return $storeItem->itemTotalQuantity();
                })
                ->editColumn('itemFreeQuantity' , function($storeItem){
                    return $storeItem->itemFreeQuantity();
                })
                ->editColumn('itemReservedQuantity' , function($storeItem){
                    return $storeItem->itemReservedQuantity();
                })
                ->addColumn('tbl_options' , function ($storeItem){
                    return 
                           '<a href="'.url('/vms/StoreItemQuantities').'/'.$storeItem->id.'newEntry" target="_blank" title="'.__('vms::vehicle.add_quantity').'">
                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                    <i class="fa fa-plus"></i>
                                </button>
                             </a>'
                            .
                            '<button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_itemType_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.'
                            <form class="inline-block frm_del_vClassification "   method="post"
                                  action="'.route('StoreItemTypes.delete',['storeItemType' =>  $storeItem->id]).'" >'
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
        return view('vms::storeItems.index',compact(['pageTitle','itemTypes','itemTrademarks','units','storeItems','itemClassifications' , 'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Store Items','Create')){
            abort(403);
        }
        $request->validate([
            'item_type_id'          =>'required|integer|exists:store_item_types,id',
            'item_code'             =>'required|string|max:190|unique:store_items',
            'item_trademark_id'     =>'nullable|integer|exists:store_item_trademarks,id',
            'item_specifications'   =>'nullable|string|max:190',
            'item_unit_id'          =>'required|integer|exists:store_item_units,id',
            'maximum_quantity'      =>'integer|nullable|min:1'
        ]);

        $item_exists = StoreItem::where([
            ['item_type_id','=',$request->item_type_id],
            ['item_trademark_id','=',$request->item_trademark_id],
            ['item_specifications','=',$request->item_specifications]
        ])->get();

        if(count($item_exists)){
            return back()->withErrors(['error_msg'=>'بيانات الصنف تم إدخالها سابقا'])->withInput($request->input());
        }
        $item_type      = StoreItemType::findOrFail($request->item_type_id);
        $item_trademark = StoreItemTrademark::find($request->item_trademark_id);
        $desc_ar = trim($item_type->item_type_ar.' '.(($item_trademark)?$item_trademark->item_trademark_ar:'').' '.$request->item_specifications);
        $desc_en = trim($item_type->item_type_en.' '.(($item_trademark)?$item_trademark->item_trademark_en:'').' '.$request->item_specifications);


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
            return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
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
        $pageTitle = 'تعديل مادة';
        $itemTypes              = StoreItemType::all();
        $itemTrademarks         = StoreItemTrademark::all();
        $itemUnits              = StoreItemUnit::all();
        return view('vms::storeItems.edit',compact(['pageTitle','storeItem','itemTypes','itemTrademarks','itemUnits']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, StoreItem $storeItem)
    {
        if(!Auth::user()->hasPermission('Store Items','Update')){
            abort(403);
        }
        $request->validate([
            'item_type_id'          =>'required|integer|exists:store_item_types,id',
            'item_code'             =>'required|string|max:190|unique:store_items,item_code,'.$storeItem->id,
            'item_trademark_id'     =>'nullable|integer|exists:store_item_trademarks,id',
            'item_specifications'   =>'nullable|string|max:190',
            'item_unit_id'          =>'required|integer|exists:store_item_units,id',
            'maximum_quantity'      =>'integer|nullable|min:1'
        ]);

        $item_exists = StoreItem::where([
            ['item_type_id','=',$request->item_type_id],
            ['item_code','=',$request->item_code],
            ['item_trademark_id','=',$request->item_trademark_id],
            ['item_specifications','=',$request->item_specifications],
//            ['item_unit_id','=',$request->item_unit_id],
            ['id','!=',$storeItem->id]
        ])->get();

        if(count($item_exists)){
            return back()->withErrors(['error_msg'=>'بيانات الصنف تم إدخالها سابقا'])->withInput($request->input());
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


        if($storeItem->save()){
            return redirect(url('/vms/StoreItems'))->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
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
        if($storeItem->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}