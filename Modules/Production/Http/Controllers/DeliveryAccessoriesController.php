<?php

namespace Modules\Production\Http\Controllers;

use App\Models\Store4\MetalAllocation;
use App\Models\Store4\NonMetalAllocation;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Modules\Production\Entities\Delivery;

class DeliveryAccessoriesController extends Controller
{

    public function index()
    {
        return view('production::index');
    }


    public function create()
    {
        return view('production::create');
    }

    public function store(Request $request )
    {


        $request->validate([
            'item_id'     => Rule::forEach(function ($value, $attribute) use($request) {
                if ($request->content_type == 'metal'){
                    return [
                        Rule::exists(MetalAllocation::class, 'id')
                    ];
                }
                else if ($request->content_type == 'nonMetal')
                {
                    return [
                        Rule::exists(NonMetalAllocation::class, 'id')
                    ];
                }

            }),
            'delivery_id' => 'required|exists:deliveries,id',
            'quantity'    => 'required|min:1',
        ]);

        $delivery = Delivery::where('id' , $request->delivery_id)->get();

        if ($request->content_type == 'metal') {
            $metal = MetalAllocation::findOrFail($request->item_metal_id);

            dd($metal);
            try {
                DB::beginTransaction();
                $metal->count_of_pro -= $request->quantity;
                $delivery->metalItems()->attach($request->item_metal_id);
                $metal->save();
                DB::commit();
                return back()->with('success_msg', 'Item Added Successfully');
            } catch (Exception $e) {
                DB::rollBack();
                return back()->withErrors(['error_msg' => 'Failed To Add Item '])->withInput($request->input());
            }

        }

        else if ($request->content_type == 'nonMetal'){
            $metal = NonMetalAllocation::findOrFail($request->item_non_metal_id);
           //   dd($metal);
            try {
                DB::beginTransaction();
                $metal->count_of_pro -= $request->quantity;
                $delivery->nonMetalItems()->attach( $request->item_non_metal_id);
                $metal->save();
                DB::commit();
                return back()->with('success_msg', 'Item Added Successfully');
            } catch (Exception $e) {
                DB::rollBack();
                return back()->withErrors(['error_msg' => 'Failed To Add Item '])->withInput($request->input());
            }
        }

    }


    public function show($id)
    {
        return view('production::show');
    }


    public function edit($id)
    {
        return view('production::edit');
    }


    public function update(Request $request, $id)
    {
        //
    }


    public function destroy($id)
    {
        //
    }

    public function getQuantityByItem(Request $request)
    {
        dd($request->item_id);
//        $request->validate([
//            'item_id'        => 'required|integer|exists:metal_allocation,id',
//        ]);

//        $quantity = MetalAllocation::with('products')->where('pro_id', $request->item_id)->get();
//        return response()->json( $quantity );
    }
}
