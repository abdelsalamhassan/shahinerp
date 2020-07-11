<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\StoreSupplier;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreSupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Store Suppliers','Read') && !Auth::user()->hasPermission('Store Suppliers','Create')){
            abort(403);
        }
        $storeSuppliers    = StoreSupplier::with('user')->get();
        $pageTitle              = 'تصنيفات المواد';
        return view('vms::storeSuppliers.index',compact(['pageTitle','storeSuppliers']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Store Suppliers','Create')){
            abort(403);
        }
        $request->validate([
            'supplier_name_ar'      =>'required|unique:store_suppliers|max:190',
            'supplier_name_en'      =>'required|unique:store_suppliers|max:190',
            'supplier_address'      =>'nullable|string|max:190',
            'supplier_phone'        =>'nullable|string|max:190'
        ]);

        $storeSupplier = new StoreSupplier([
            'supplier_name_ar'      =>$request->supplier_name_ar,
            'supplier_name_en'      =>$request->supplier_name_en,
            'supplier_address'      =>$request->supplier_address,
            'supplier_phone'        =>$request->supplier_phone,
            'added_by'              =>Auth::user()->id
        ]);

        if($storeSupplier->save()){
            return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
        }
    }
    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(StoreSupplier $storeSupplier)
    {
        if(!Auth::user()->hasPermission('Store Suppliers','Update')){
            abort(403);
        }
        $pageTitle = 'تعديل تصنيف مواد';
        return view('vms::storeSuppliers.edit',compact(['pageTitle','storeSupplier']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, StoreSupplier $storeSupplier)
    {
        if(!Auth::user()->hasPermission('Store Suppliers','Update')){
            abort(403);
        }
        $request->validate([
            'supplier_name_ar' => [
                'required',
                'max:190',
                Rule::unique('store_suppliers')->ignore($storeSupplier->id),
            ],
            'supplier_name_en' => [
                'required',
                'max:190',
                Rule::unique('store_suppliers')->ignore($storeSupplier->id),
            ],
            'supplier_address'      =>'nullable|string|max:190',
            'supplier_phone'        =>'nullable|string|max:190'
        ]);
        $storeSupplier->supplier_name_ar = $request->supplier_name_ar;
        $storeSupplier->supplier_name_en = $request->supplier_name_en;
        $storeSupplier->supplier_address = $request->supplier_address;
        $storeSupplier->supplier_phone = $request->supplier_phone;


        if($storeSupplier->save()){
            return redirect(config('app.url').'/vms/StoreSuppliers')->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(StoreSupplier $storeSupplier)
    {
        if(!Auth::user()->hasPermission('Store Suppliers','Delete')){
            abort(403);
        }
        if($storeSupplier->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
