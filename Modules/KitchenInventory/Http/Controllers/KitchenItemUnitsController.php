<?php

namespace Modules\KitchenInventory\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Modules\KitchenInventory\Entities\KitchenItemUnit;

class KitchenItemUnitsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
//        if(!Auth::user()->hasPermission('Kitchen Items Units','Read') && !Auth::user()->hasPermission('Kitchen Items Units','Create')){
//            abort(403);
//        }
        $itemUnits  = KitchenItemUnit::with('user')->get();
        $pageTitle  = 'وحدات المواد';
        return view('kitcheninventory::units.index',compact(['pageTitle','itemUnits']));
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
//        if(!Auth::user()->hasPermission('Kitchen Items Units','Create')){
//            abort(403);
//        }
        $request->validate([
            'item_unit_ar'      =>'required|unique:kitchen_item_units|max:190',
            'item_unit_en'      =>'required|unique:kitchen_item_units|max:190'
        ]);

        $itemUnit = new KitchenItemUnit([
            'item_unit_ar'      =>$request->item_unit_ar,
            'item_unit_en'      =>$request->item_unit_en,
            'added_by'                       =>Auth::user()->id
        ]);

        if($itemUnit->save()){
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
    public function edit(KitchenItemUnit $unit)
    {
//        if(!Auth::user()->hasPermission('Kitchen Items Units','Update')){
//            abort(403);
//        }
        $pageTitle = 'تعديل وحدة مادة';
        return view('kitcheninventory::units.edit',compact(['pageTitle','unit']));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, KitchenItemUnit $unit)
    {
//        if(!Auth::user()->hasPermission('Kitchen Items Units','Update')){
//            abort(403);
//        }
        $request->validate([
            'item_unit_ar' => [
                'required',
                'max:190',
                Rule::unique('kitchen_item_units')->ignore($unit->id),
            ],
            'item_unit_en' => [
                'required',
                'max:190',
                Rule::unique('kitchen_item_units')->ignore($unit->id),
            ]
        ]);
        $unit->item_unit_ar = $request->item_unit_ar;
        $unit->item_unit_en = $request->item_unit_en;


        if($unit->save()){
            return redirect('kitcheninventory/Units')->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(KitchenItemUnit $unit)
    {
//        if(!Auth::user()->hasPermission('Kitchen Items Units','Delete')){
//            abort(403);
//        }
        if($unit->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
