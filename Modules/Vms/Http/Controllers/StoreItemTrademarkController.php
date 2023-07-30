<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\StoreItemTrademark;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreItemTrademarkController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Items Trademarks','Read') && !Auth::user()->hasPermission('Items Trademarks','Create')){
            abort(403);
        }
        $itemTrademarks    = StoreItemTrademark::with('user')->get();
        $pageTitle              = __('vms::vehicle.material_units');
        $lang      = app()->getLocale();

        return view('vms::itemTrademarks.index',compact(['pageTitle','itemTrademarks' ,'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Items Trademarks','Create')){
            abort(403);
        }
        $request->validate([
            'item_trademark_ar'      =>'required|unique:store_item_trademarks|max:190',
            'item_trademark_en'      =>'required|unique:store_item_trademarks|max:190'
        ]);

        $itemTrademark = new StoreItemTrademark([
            'item_trademark_ar'      =>$request->item_trademark_ar,
            'item_trademark_en'      =>$request->item_trademark_en,
            'added_by'                       =>Auth::user()->id
        ]);

        if($itemTrademark->save()){
            return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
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
        $pageTitle = 'تعديل تصنيف مواد';
        return view('vms::itemTrademarks.edit',compact(['pageTitle','storeItemTrademark']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, StoreItemTrademark $storeItemTrademark)
    {
        if(!Auth::user()->hasPermission('Items Trademarks','Update')){
            abort(403);
        }
        $request->validate([
            'item_trademark_ar' => [
                'required',
                'max:190',
                Rule::unique('store_item_trademarks')->ignore($storeItemTrademark->id),
            ],
            'item_trademark_en' => [
                'required',
                'max:190',
                Rule::unique('store_item_trademarks')->ignore($storeItemTrademark->id),
            ]
        ]);
        $storeItemTrademark->item_trademark_ar = $request->item_trademark_ar;
        $storeItemTrademark->item_trademark_en = $request->item_trademark_en;


        if($storeItemTrademark->save()){
            return redirect(url('/vms/StoreItemTrademarks'))->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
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
        if($storeItemTrademark->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}