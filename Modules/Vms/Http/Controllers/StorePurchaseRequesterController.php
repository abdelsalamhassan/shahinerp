<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\StorePurchaseRequester;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StorePurchaseRequesterController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Purchase Requesters','Read') && !Auth::user()->hasPermission('Purchase Requesters','Create')){
            abort(403);
        }
        $storePurchaseRequesters    = StorePurchaseRequester::with('user')->get();
        $pageTitle              = 'تصنيفات المواد';
        return view('vms::purchaseRequesters.index',compact(['pageTitle','storePurchaseRequesters']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Purchase Requesters','Create')){
            abort(403);
        }
        $request->validate([
            'purchase_requester_ar'      =>'required|unique:store_purchase_requesters|max:190',
            'purchase_requester_en'      =>'required|unique:store_purchase_requesters|max:190'
        ]);

        $purchaseRequester = new StorePurchaseRequester([
            'purchase_requester_ar'      =>$request->purchase_requester_ar,
            'purchase_requester_en'      =>$request->purchase_requester_en,
            'added_by'                       =>Auth::user()->id
        ]);

        if($purchaseRequester->save()){
            return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
        }
    }
    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(StorePurchaseRequester $storePurchaseRequester)
    {
        if(!Auth::user()->hasPermission('Purchase Requesters','Update')){
            abort(403);
        }
        $pageTitle = 'تعديل تصنيف مواد';
        return view('vms::purchaseRequesters.edit',compact(['pageTitle','storePurchaseRequester']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, StorePurchaseRequester $storePurchaseRequester)
    {
        if(!Auth::user()->hasPermission('Purchase Requesters','Update')){
            abort(403);
        }
        $request->validate([
            'purchase_requester_ar' => [
                'required',
                'max:190',
                Rule::unique('store_purchase_requesters')->ignore($storePurchaseRequester->id),
            ],
            'purchase_requester_en' => [
                'required',
                'max:190',
                Rule::unique('store_purchase_requesters')->ignore($storePurchaseRequester->id),
            ]
        ]);
        $storePurchaseRequester->purchase_requester_ar = $request->purchase_requester_ar;
        $storePurchaseRequester->purchase_requester_en = $request->purchase_requester_en;


        if($storePurchaseRequester->save()){
            return redirect(config('app.url').'/vms/StorePurchaseRequesters')->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(StorePurchaseRequester $storePurchaseRequester)
    {
        if(!Auth::user()->hasPermission('Purchase Requesters','Delete')){
            abort(403);
        }
        if($storePurchaseRequester->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
