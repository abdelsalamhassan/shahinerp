<?php

namespace Modules\Production\Http\Controllers;

use App\Models\Store4\MetalOut;
use App\Models\Store4\NonMetalOut;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Modules\Production\Entities\Retrieve;

class RetieveAccessoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('production::index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('production::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */

        public function store(Request $request, Retrieve $retrieve)
    {

        $request->validate([
            'item_metal_id' => Rule::exists(MetalOut::class, 'id'),
            'item_non_metal_id' => Rule::exists(NonMetalOut::class, 'id'),
        ]);

        if ($retrieve->saved_at) {
            return back()->withErrors(['error_msg' => 'Can Not Add Item To Saved Delivery']);
        }

        if ($request->content_type == 'metal') {

            $accessory_exist = DB::table('delivery_accessories')->where('accessory_id', $request->item_metal_id)->first();
            if ($accessory_exist) {
                return back()->withErrors(['error_msg' => 'Item Already Exist']);
            }
            $metalOut = MetalOut::where('id', $request->item_metal_id)->first();
            $retrieve->metalItems()->attach($request->item_metal_id, [
                    'issue_quantity' => $metalOut->count_of_pro,
                    'item_type' => 'Metal'
                ]
            );
            return back()->with(['success_msg' => 'Item Added Sucessfully']);

        } elseif ($request->content_type == 'nonMetal') {

            $accessory_exist = DB::table('delivery_accessories')->where('accessory_id', $request->item_non_metal_id)->first();

            if ($accessory_exist) {
                return back()->withErrors(['error_msg' => 'Item Already Exist']);
            }

            $nonMetalOut = NonMetalOut::where('id', $request->item_non_metal_id)->first();
            $retrieve->metalItems()->attach($request->item_non_metal_id, [
                    'issue_quantity' => $nonMetalOut->count_of_pro,
                    'item_type' => 'Non Metal'
                ]
            );
            return back()->with(['success_msg' => 'Item Added Sucessfully']);
        }

    }


    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('production::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('production::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}
