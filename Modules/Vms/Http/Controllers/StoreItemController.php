<?php

namespace Modules\Vms\Http\Controllers;

use function count;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\StoreItem;
use Modules\Vms\Entities\StoreItemType;
use Modules\Vms\Entities\StoreItemTrademark;
use Modules\Vms\Entities\StoreItemUnit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreItemController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
//        $itemClassifications    = StoreItem::all();
        $itemTypes              = StoreItemType::all();
        $itemTrademarks         = StoreItemTrademark::all();
        $itemUnits              = StoreItemUnit::all();
        $storeItems             = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit','user'])->get();
        $pageTitle              = 'مواد المستودع';
        return view('vms::storeItems.index',compact(['pageTitle','itemTypes','itemTrademarks','itemUnits','storeItems']));//,'itemClassifications'
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'item_type_id'          =>'required|integer|exists:store_item_types,id',
            'item_trademark_id'     =>'required|integer|exists:store_item_trademarks,id',
            'item_specifications'   =>'required|string|max:190',
            'item_unit_id'          =>'required|integer|exists:store_item_units,id'
        ]);

        $item_exists = StoreItem::where([
            ['item_type_id','=',$request->item_type_id],
            ['item_trademark_id','=',$request->item_trademark_id],
            ['item_specifications','=',$request->item_specifications],
            ['item_unit_id','=',$request->item_unit_id]
        ])->get();

        if(count($item_exists)){
            return back()->withErrors(['error_msg'=>'بيانات الصنف تم إدخالها سابقا'])->withInput($request->input());
        }

        $storeItem = new StoreItem([
            'item_type_id'          =>$request->item_type_id,
            'item_trademark_id'     =>$request->item_trademark_id,
            'item_specifications'   =>$request->item_specifications,
            'item_unit_id'          =>$request->item_unit_id,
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
        $pageTitle = 'تعديل تصنيف مواد';
        return view('vms::storeItems.edit',compact(['pageTitle','storeItemClassification']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, StoreItem $storeItem)
    {
        $request->validate([
            'item_classification_ar' => [
                'required',
                'max:190',
                Rule::unique('store_items')->ignore($storeItem->id),
            ],
            'item_classification_en' => [
                'required',
                'max:190',
                Rule::unique('store_items')->ignore($storeItem->id),
            ]
        ]);
        $storeItem->item_classification_ar = $request->item_classification_ar;
        $storeItem->item_classification_en = $request->item_classification_en;


        if($storeItem->save()){
            return redirect('vms/StoreItems')->with('success_msg','تمت عملية التعديل بنجاح');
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
        if($storeItem->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
