<?php

namespace Modules\KitchenInventory\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Modules\KitchenInventory\Entities\KitchenItem;
use Modules\KitchenInventory\Entities\KitchenItemUnit;

class KitchenItemsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Kitchen Items','Read') && !Auth::user()->hasPermission('Kitchen Items','Create')){
            abort(403);
        }
        $itemUnits              = KitchenItemUnit::all();
        $storeItems             = KitchenItem::with(['itemPrimaryUnit','itemSecondaryUnit','user'])->get();
        $pageTitle              = 'أصناف المطبخ';
        return view('kitcheninventory::items.index',compact(['pageTitle','itemUnits','storeItems']));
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
        if(!Auth::user()->hasPermission('Kitchen Items','Create')){
            abort(403);
        }
        $request->validate([
            'item_primary_unit_id'      =>'required|integer|exists:kitchen_item_units,id',
            'item_secondary_unit_id'    =>'required|integer|exists:kitchen_item_units,id',
            'item_description_ar'       =>'required|string|max:190|unique:kitchen_items',
            'item_description_en'       =>'required|string|max:190|unique:kitchen_items',
            'minimum_quantity'          =>'integer|nullable|min:1',
            'maximum_quantity'          =>'integer|nullable|min:1'
        ]);

        $storeItem = new KitchenItem([
            'item_primary_unit_id'      =>$request->item_primary_unit_id,
            'item_secondary_unit_id'    =>$request->item_secondary_unit_id,
            'item_description_ar'       =>$request->item_description_ar,
            'item_description_en'       =>$request->item_description_en,
            'minimum_quantity'          =>$request->minimum_quantity,
            'maximum_quantity'          =>$request->maximum_quantity,
            'alpha_code'                =>$request->alpha_code,

            'added_by'                  =>Auth::user()->id
        ]);

        if($storeItem->save()){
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
    public function edit(KitchenItem $storeItem)
    {
        if(!Auth::user()->hasPermission('Kitchen Items','Update')){
            abort(403);
        }
        $pageTitle = 'تعديل مادة';
        $itemUnits              = KitchenItemUnit::all();
        return view('kitcheninventory::items.edit',compact(['pageTitle','storeItem','itemUnits']));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, KitchenItem $storeItem)
    {
        if(!Auth::user()->hasPermission('Kitchen Items','Update')){
            abort(403);
        }
        $request->validate([
            'item_primary_unit_id'      =>'required|integer|exists:kitchen_item_units,id',
            'item_secondary_unit_id'    =>'required|integer|exists:kitchen_item_units,id',
            'item_description_ar'       =>[
                'required',
                'string',
                'max:190',
                Rule::unique('kitchen_items')->ignore($storeItem->id),
            ],
            'item_description_en'       =>[
                'required',
                'string',
                'max:190',
                Rule::unique('kitchen_items')->ignore($storeItem->id),
            ],
            'minimum_quantity'          =>'integer|nullable|min:1',
            'maximum_quantity'          =>'integer|nullable|min:1'
        ]);


        $storeItem->item_primary_unit_id    = $request->item_primary_unit_id;
        $storeItem->item_secondary_unit_id  = $request->item_secondary_unit_id;
        $storeItem->item_description_ar     = $request->item_description_ar;
        $storeItem->item_description_en     = $request->item_description_en;
        $storeItem->minimum_quantity        = $request->minimum_quantity;
        $storeItem->maximum_quantity        = $request->maximum_quantity;
        $storeItem->alpha_code              = $request->alpha_code;


        if($storeItem->save()){
            return redirect(config('app.url').'/kitcheninventory/Items')->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(KitchenItem $storeItem)
    {
        if(!Auth::user()->hasPermission('Kitchen Items','Delete')){
            abort(403);
        }
        if($storeItem->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
