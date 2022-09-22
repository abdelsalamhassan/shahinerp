<?php

namespace Modules\Production\Http\Controllers;

use App\Models\Store4\MetalAllocation;
use App\Models\Store4\MetalContent;
use App\Models\Store4\MetalOut;
use App\Models\Store4\NonMetalAllocation;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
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
//        dd($request->all());

        $request->validate([
            'item_id'        => Rule::forEach(function ($value, $attribute) use($request) {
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
            'delivery_id'    => 'required|exists:deliveries,id',
            'driver_id'      => 'required|exists:vehicle_drivers,id',
            'quantity'       => 'required|min:1',
//            'attachment_out' =>'nullable|required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:4064',
        ]);

        $delivery = Delivery::where('id' , $request->delivery_id)->get();

        if ($request->content_type == 'metal') {
            $metal = MetalAllocation::findOrFail($request->item_metal_id);
//dd($metal);
            if ($request->quantity >  $metal->count_of_pro )
            {
                return back()->withErrors(['error_msg' => 'Can Not Issue This Quanity']);
            }
            $out = new MetalOut();
            $metalContent = MetalContent::where('pro_id' ,$request->item_metal_id )->get();
//            dd($metalContent);
            try {
                DB::beginTransaction();
                $metal->count_of_pro -= $request->quantity;
                $out->pro_id          = $metal->pro_id;
                $out->blk_id          = $metal->id;
                $out->project_number  = $metal->project_number;
                $out->driver_id       = $request->driver_id;
                $out->machine_id       = 1;                  // For Now After That Must Add Machines Select;
//                $out->barcode         =  $metalContent->barcode;
                $out->count_of_pro    = $request->quantity;
                $out->entry_date      = Carbon::now()->toDateTimeString();
                $out->create_date     = Carbon::now()->toDateTimeString();
                $out->created_by      = Auth::id();
                $out->notes           = $request->issue_notes;
                if ($request->hasFile('attachment_out')){
                    $filePath = $request->file('attachment_out')->store('public/AccessoryOut/MetalOut');
                    $out->attachment_out =  $filePath;
                }
                $out->save();
                $delivery->metalItems()->sync($out->id);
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

            if ($request->quantity >  $metal->count_of_pro )
            {
                return back()->withErrors(['error_msg' => 'Can Not Issue This Quanity']);
            }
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
