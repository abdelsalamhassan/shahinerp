<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\StoreItemClassification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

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
        $itemClassifications    = StoreItemClassification::with('user')->get();
        $pageTitle              = 'تصنيفات المواد';
        $lang      = app()->getLocale();
        return view('vms::itemClassifications.index',compact(['pageTitle','itemClassifications' , 'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Items Classifications','Create')){
            abort(403);
        }
        $request->validate([
            'item_classification_ar'      =>'required|unique:store_item_classifications|max:190',
            'item_classification_en'      =>'required|unique:store_item_classifications|max:190'
        ]);

        $itemClassification = new StoreItemClassification([
            'item_classification_ar'      =>$request->item_classification_ar,
            'item_classification_en'      =>$request->item_classification_en,
            'added_by'                       =>Auth::user()->id
        ]);

        if($itemClassification->save()){
            return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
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
        $pageTitle = 'تعديل تصنيف مواد';
        return view('vms::itemClassifications.edit',compact(['pageTitle','storeItemClassification']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, StoreItemClassification $storeItemClassification)
    {
        if(!Auth::user()->hasPermission('Items Classifications','Update')){
            abort(403);
        }
        $request->validate([
            'item_classification_ar' => [
                'required',
                'max:190',
                Rule::unique('store_item_classifications')->ignore($storeItemClassification->id),
            ],
            'item_classification_en' => [
                'required',
                'max:190',
                Rule::unique('store_item_classifications')->ignore($storeItemClassification->id),
            ]
        ]);
        $storeItemClassification->item_classification_ar = $request->item_classification_ar;
        $storeItemClassification->item_classification_en = $request->item_classification_en;


        if($storeItemClassification->save()){
            return redirect(url('/vms/StoreItemClassifications'))->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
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
        if($storeItemClassification->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}