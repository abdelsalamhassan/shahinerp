<?php

namespace Modules\KitchenInventory\Http\Controllers;

use function dd;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Modules\KitchenInventory\Entities\KitchenSupplier;

class KitchenSupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {

//        if(!Auth::user()->hasPermission('Kitchen Suppliers','Read') && !Auth::user()->hasPermission('Kitchen Suppliers','Create'))
//        {
//            abort(403);
//        }
        $kitchenSuppliers    = KitchenSupplier::with('user')->get();
        $pageTitle              = 'موردى المواد';
        return view('kitcheninventory::suppliers.index',compact(['pageTitle','kitchenSuppliers']));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    /*public function create()
    {
        return view('kitcheninventory::create');
    }*/

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
//        if(!Auth::user()->hasPermission('Kitchen Suppliers','Create')){
//            abort(403);
//        }
        $request->validate([
            'supplier_name_ar'      =>'required|unique:store_suppliers|max:190',
            'supplier_name_en'      =>'required|unique:store_suppliers|max:190',
            'supplier_address'      =>'nullable|string|max:190',
            'supplier_phone'        =>'nullable|string|max:190'
        ]);

        $kitchenSupplier = new KitchenSupplier([
            'supplier_name_ar'      =>$request->supplier_name_ar,
            'supplier_name_en'      =>$request->supplier_name_en,
            'supplier_address'      =>$request->supplier_address,
            'supplier_phone'        =>$request->supplier_phone,
            'added_by'              =>Auth::user()->id
        ]);

        if($kitchenSupplier->save()){
            return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    /*public function show($id)
    {
        return view('kitcheninventory::show');
    }*/

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(KitchenSupplier $kitchenSupplier)
    {
//        if(!Auth::user()->hasPermission('Kitchen Suppliers','Update')){
//            abort(403);
//        }
        $pageTitle = 'تعديل مورد مواد';
        return view('kitcheninventory::suppliers.edit',compact(['pageTitle','kitchenSupplier']));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, KitchenSupplier $kitchenSupplier)
    {
//        if(!Auth::user()->hasPermission('Kitchen Suppliers','Update')){
//            abort(403);
//        }
        $request->validate([
            'supplier_name_ar' => [
                'required',
                'max:190',
                Rule::unique('store_suppliers')->ignore($kitchenSupplier->id),
            ],
            'supplier_name_en' => [
                'required',
                'max:190',
                Rule::unique('store_suppliers')->ignore($kitchenSupplier->id),
            ],
            'supplier_address'      =>'nullable|string|max:190',
            'supplier_phone'        =>'nullable|string|max:190'
        ]);
        $kitchenSupplier->supplier_name_ar = $request->supplier_name_ar;
        $kitchenSupplier->supplier_name_en = $request->supplier_name_en;
        $kitchenSupplier->supplier_address = $request->supplier_address;
        $kitchenSupplier->supplier_phone = $request->supplier_phone;


        if($kitchenSupplier->save()){
            return redirect('kitcheninventory/KitchenSuppliers')->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(KitchenSupplier $kitchenSupplier)
    {
//        if(!Auth::user()->hasPermission('Kitchen Suppliers','Delete')){
//            abort(403);
//        }
        if($kitchenSupplier->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
