<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\StoreItemType;
use Modules\Vms\Entities\StoreItemClassification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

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
        $itemTypes          = StoreItemType::with(['itemClassification','user'])->get();
        $itemClassifications= StoreItemClassification::all();
        $pageTitle          = 'تصنيفات المواد';
        return view('vms::itemTypes.index',compact(['pageTitle','itemTypes','itemClassifications']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Items Types','Create')){
            abort(403);
        }
        $request->validate([
            'item_classification_id'        =>'required|integer|exists:store_item_classifications,id',
            'item_type_ar'                  =>'required|unique:store_item_types|max:190',
            'item_type_en'                  =>'required|unique:store_item_types|max:190'
        ]);

        $itemType = new StoreItemType([
            'item_classification_id'=>$request->item_classification_id,
            'item_type_ar'          =>$request->item_type_ar,
            'item_type_en'          =>$request->item_type_en,
            'added_by'              =>Auth::user()->id
        ]);

        if($itemType->save()){
            return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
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
        $pageTitle          = 'تعديل تصنيف مواد';
        $itemClassifications= StoreItemClassification::all();
        return view('vms::itemTypes.edit',compact(['pageTitle','storeItemType','itemClassifications']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, StoreItemType $storeItemType)
    {
        if(!Auth::user()->hasPermission('Items Types','Update')){
            abort(403);
        }
        $request->validate([
            'item_classification_id'=>'required|integer|exists:store_item_classifications,id',
            'item_type_ar'          => [
                'required',
                'max:190',
                Rule::unique('store_item_types')->ignore($storeItemType->id),
            ],
            'item_type_en'          => [
                'required',
                'max:190',
                Rule::unique('store_item_types')->ignore($storeItemType->id),
            ]
        ]);
        $storeItemType->item_classification_id  = $request->item_classification_id;
        $storeItemType->item_type_ar            = $request->item_type_ar;
        $storeItemType->item_type_en            = $request->item_type_en;


        if($storeItemType->save()){
            return redirect(config('app.url').'/vms/StoreItemTypes')->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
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
        if($storeItemType->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
