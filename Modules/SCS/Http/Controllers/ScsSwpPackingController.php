<?php

namespace Modules\SCS\Http\Controllers;

use App\Models\Store3\ProductContent;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\SCS\Entities\ScsSwpPacking;
use Modules\SCS\Entities\ScsSwpPackingItem;
use Modules\SCS\Entities\Material;

class ScsSwpPackingController extends Controller
{
    public function index()
    {
        $pageTitle = 'Sandwich Panel Packings';
        $lang = app()->getLocale();
//        $products = ProductContent::select('id', 'title_ar')->get();
//        $materials = Material::select('id', 'name')->get(); // Load materials for dropdowns

        $top_layers =  Material::select('id', 'name')->whereHas('category',function ($q){
            $q->where('name','Single skin sheeting galv');
        })->get();

        $bottom_layers =  Material::select('id', 'name')->whereHas('category',function ($q){
            $q->where('name','Single skin sheeting Clr');
        })->get();

        $swp_type =  Material::select('id', 'name')->whereHas('category',function ($q){
            $q->where('name','Single skin sheeting Clr');
        })->get();

        $swp_thk=  Material::select('id', 'name')->whereHas('category',function ($q){
            $q->where('name','Single skin sheeting Clr');
        })->get();

        $packings = ScsSwpPacking::withCount('items')
            ->with(['topLayer', 'bottomLayer', 'swpType', 'swpThk', 'addedBy', 'updatedBy'])
            ->orderByDesc('id')
            ->get();

        return view('scs::swp_packing.index', compact('pageTitle', 'lang', 'packings','top_layers', 'bottom_layers', 'swp_type', 'swp_thk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:scs_swp_packings,name',
            'code' => 'nullable|string|max:255',
            'finance_code' => 'nullable|string|max:255',
            'top_layer' => 'required|integer|exists:materials,id',
            'bottom_layer' => 'required|integer|exists:materials,id',
            'swp_type' => 'required|integer|exists:materials,id',
            'swp_thk' => 'required|integer|exists:materials,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            $packing = ScsSwpPacking::create([
                'name' => $request->input('name'),
                'code' => $request->input('code'),
                'finance_code' => $request->input('finance_code'),
                'top_layer' => $request->input('top_layer'),
                'bottom_layer' => $request->input('bottom_layer'),
                'swp_type' => $request->input('swp_type'),
                'swp_thk' => $request->input('swp_thk'),
                'notes' => $request->input('notes'),
                'added_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Packing created successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        $packing = ScsSwpPacking::with(['items', 'topLayer', 'bottomLayer', 'swpType', 'swpThk', 'addedBy', 'updatedBy'])
            ->findOrFail($id);

        $data = [
            'id' => $packing->id,
            'name' => $packing->name,
            'code' => $packing->code,
            'finance_code' => $packing->finance_code,
            'top_layer' => $packing->topLayer ? ['id' => $packing->topLayer->id, 'name' => $packing->topLayer->name] : null,
            'bottom_layer' => $packing->bottomLayer ? ['id' => $packing->bottomLayer->id, 'name' => $packing->bottomLayer->name] : null,
            'swp_type' => $packing->swpType ? ['id' => $packing->swpType->id, 'name' => $packing->swpType->name] : null,
            'swp_thk' => $packing->swpThk ? ['id' => $packing->swpThk->id, 'name' => $packing->swpThk->name] : null,
            'notes' => $packing->notes,
            'added_by' => $packing->addedBy ? $packing->addedBy->name : null,
            'updated_by' => $packing->updatedBy ? $packing->updatedBy->name : null,
            'items' => $packing->items->map(function ($item) {
                return [
                    'product_id' => $item->product_content_id,
                    'product_name' => $item->product_title ?: optional($item->product)->title_ar,
                    'quantity' => $item->quantity,
                ];
            })->values(),
        ];

        return response()->json($data);
    }

    public function update(Request $request, $id)
    {
        $packing = ScsSwpPacking::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:scs_swp_packings,name,' . $id,
            'code' => 'nullable|string|max:255',
            'finance_code' => 'nullable|string|max:255',
            'top_layer' => 'required|integer|exists:materials,id',
            'bottom_layer' => 'required|integer|exists:materials,id',
            'swp_type' => 'required|integer|exists:materials,id',
            'swp_thk' => 'required|integer|exists:materials,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            $packing->update([
                'name' => $request->input('name'),
                'code' => $request->input('code'),
                'finance_code' => $request->input('finance_code'),
                'top_layer' => $request->input('top_layer'),
                'bottom_layer' => $request->input('bottom_layer'),
                'swp_type' => $request->input('swp_type'),
                'swp_thk' => $request->input('swp_thk'),
                'notes' => $request->input('notes'),
                'updated_by' => Auth::id(),
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Packing updated successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        $packing = ScsSwpPacking::findOrFail($id);
        $packing->items()->delete();
        $packing->delete();

        return response()->json(['success' => true, 'message' => 'Packing deleted successfully']);
    }
}
