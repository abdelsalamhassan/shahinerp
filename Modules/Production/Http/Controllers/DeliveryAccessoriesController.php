<?php

namespace Modules\Production\Http\Controllers;

use App\InventoryProject;
use App\Models\Store4\MetalAllocation;
use App\Models\Store4\MetalContent;
use App\Models\Store4\MetalOut;
use App\Models\Store4\NonMetalAllocation;
use App\Models\Store4\NonMetalOut;
use App\Models\Store4\ProductsContent;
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

    public function store(Request $request, Delivery $delivery)
    {
        dd('Delivery Accessory Nothing Here');
        if ( !Auth::user()->hasPermission('Delivery Accessory', 'Create')) {
            abort(403);
        }
        $request->validate([
            'item_metal_id' => Rule::exists(MetalOut::class, 'id'),
            'item_non_metal_id' => Rule::exists(NonMetalOut::class, 'id'),
        ]);

        if ($delivery->saved_at) {
            return back()->withErrors(['error_msg' => 'Can Not Add Item To Saved Delivery']);
        }

        if ($request->content_type == 'metal') {

            $accessory_exist = DB::table('delivery_accessories')->where('accessory_id', $request->item_metal_id)->first();
            if ($accessory_exist) {
                return back()->withErrors(['error_msg' => 'Item Already Exist']);
            }
            $metalOut = MetalOut::where('id', $request->item_metal_id)->first();
            $delivery->metalItems()->attach($request->item_metal_id, [
                    'issue_quantity' => $metalOut->count_of_pro,
                    'item_type' => 'Metal'
                ]
            );
            return back()->with(['success_msg' => 'Item Added Successfully']);

        } elseif ($request->content_type == 'nonMetal') {

            $accessory_exist = DB::table('delivery_accessories')->where('accessory_id', $request->item_non_metal_id)->first();

            if ($accessory_exist) {
                return back()->withErrors(['error_msg' => 'Item Already Exist']);
            }

            $nonMetalOut = NonMetalOut::where('id', $request->item_non_metal_id)->first();
            $delivery->metalItems()->attach($request->item_non_metal_id, [
                    'issue_quantity' => $nonMetalOut->count_of_pro,
                    'item_type' => 'Non Metal'
                ]
            );
            return back()->with(['success_msg' => 'Item Added Successfully']);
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


    public function destroy(Delivery $delivery, $id, $type)
    {
        dd('Delivery Accessory Delete, Nothing Here');

        if ( !Auth::user()->hasPermission('Delivery Accessory', 'Delete')) {
            abort(403);
        }
        if ($delivery->created_by != Auth()->id()) {
            return back()->withErrors(['error' => ' you Cannot delete this item in this delivery']);
        } else if ($delivery->saved_at) {
            return back()->withErrors(['error' => 'you Cannot remove items from saved delivery']);
        }

        if ($delivery->metalItems()->detach($id) && ($type == 'Metal')) {
            return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
        } elseif ($delivery->nonMetalItems()->detach($id) && ($type == 'Non Metal')) {
            return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
        } else {
            return back()->withErrors('error_msg', 'فشلت عملية الحذف');
        }


    }


}
