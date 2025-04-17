<?php

namespace Modules\SCS\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Modules\SCS\Entities\Material;
use Modules\SCS\Entities\MaterialPriceHistory;
use Modules\SCS\Entities\ScsCategoryMaterial;
use Modules\SCS\Imports\MaterialPriceImport;
use Yajra\DataTables\Facades\DataTables;

class MaterialController extends Controller
{
    public function index()
    {
        if (!Auth::user()->hasPermission('Materials', 'Read')) {
            abort(403, 'Unauthorized action.');
        }
        $pageTitle = "Materials";
        $lang = app()->getLocale();
        $categories = ScsCategoryMaterial::all(); // For the category dropdown

        if (request()->ajax()) {
            $materials = Material::with(['category', 'addedBy'])->select('materials.*');
            return DataTables::of($materials)
                ->addColumn('parent_category', function ($material) {
                    return $material->category->parent_category ?? 'N/A';
                })
                ->addColumn('category_name', function ($material) {
                    return $material->category->name ?? 'N/A';
                })
                ->filterColumn('category_name', function ($query, $keyword) {
                    $query->whereHas('category', function($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%");
                    });
                })
                ->addColumn('added_by', function ($material) {
                    return $material->addedBy->name ?? 'N/A';
                })
                ->addColumn('tbl_options', function ($material) {
                    return '
                    <button class="btn btn-primary btn-icon-anim btn-square btn-xsm updatePriceBtn"
                      data-id="' . $material->id . '"
                      data-price="' . $material->unit_book_price . '"
                      data-name="' . $material->name . '">
                        <i class="fa fa-dollar"></i>
                    </button>
                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_material_btn" data-id="' . $material->id . '">
                        <i class="fa fa-pencil"></i>
                    </button>
                    <button class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteMaterial" data-id="' . $material->id . '">
                        <i class="fa fa-trash"></i>
                    </button>
                    <button class="btn btn-info btn-icon-anim btn-square btn-xsm priceHistoryBtn" data-id="' . $material->id . '" data-name="' . $material->name . '">
                        <i class="fa fa-history"></i>
                    </button>
                ';
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }

        return view('scs::materials.index', compact('pageTitle', 'lang', 'categories'));
    }

    public function store(Request $request)
    {
//        dd($request->all());
        if (!Auth::user()->hasPermission('Materials', 'Create')) {
            abort(403, 'Unauthorized action.');
        }
        $request->validate([
            'category_id' => 'required|exists:scs_category_materials,id',
            'name' => 'required|string|max:255',
            'specs' => 'required|string|max:255',
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('materials', 'code')->ignore($request->materialId ?? null),
            ],
            'grade' => 'required|string|max:255',

            'unit' => 'required|string|max:255',
            'unit_weight' => 'required|numeric',
            'unit_book_price' => 'required|numeric',

        ]);

        $material = new Material();
        $material->category_id = $request->category_id ;
        $material->name = $request->name ;
        $material-> specs= $request-> specs;
        $material->code = $request->code ;
        $material->grade = $request->grade ;
        $material->unit = $request->unit ;
        $material->unit_weight = $request->unit_weight ;
        $material->unit_book_price = $request-> unit_book_price;
        $material->added_by = Auth::id();

        if ($material->save()) {
            return response()->json(['success' => true, 'message' => 'Material created successfully']);
        }else
        {
            return response()->json(['success' => false, 'message' => 'Something went wrong']);
        }



    }

    public function edit(Material $material)
    {
        if (!Auth::user()->hasPermission('Materials', 'Update')) {
            abort(403, 'Unauthorized action.');
        }
        return response()->json($material);
    }

    public function update(Request $request, Material $material)
    {
        if (!Auth::user()->hasPermission('Materials', 'Update')) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'unit_book_price' => 'sometimes|numeric|min:0',
            'category_id' => 'sometimes|exists:scs_category_materials,id',
            'name' => 'sometimes|string|max:255',
            'specs' => 'sometimes|string|max:255',
            'code' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('materials', 'code')->ignore($material->id),
            ],
            'grade' => 'sometimes|string|max:255',
            'unit' => 'sometimes|string|max:255',
            'unit_weight' => 'sometimes|numeric',
        ]);

        // Log price change if unit_book_price is updated
        if ($request->has('unit_book_price') && $material->unit_book_price != $request->unit_book_price) {
            MaterialPriceHistory::create([
                'material_id' => $material->id,
                'old_price' => $material->unit_book_price,
                'new_price' => $request->unit_book_price,
                'updated_by' => Auth::id(),
                'changed_at' => now(),
                'update_method' => 'manual',
            ]);
        }

        // Update only provided fields
        if ($request->has('unit_book_price')) {
            $material->unit_book_price = $request->unit_book_price;
        }
        if ($request->has('category_id')) {
            $material->category_id = $request->category_id;
        }
        if ($request->has('name')) {
            $material->name = $request->name;
        }
        if ($request->has('specs')) {
            $material->specs = $request->specs;
        }
        if ($request->has('code')) {
            $material->code = $request->code;
        }
        if ($request->has('grade')) {
            $material->grade = $request->grade;
        }
        if ($request->has('unit')) {
            $material->unit = $request->unit;
        }
        if ($request->has('unit_weight')) {
            $material->unit_weight = $request->unit_weight;
        }

        $material->updated_by = Auth::id();
        $material->save();

        return response()->json(['success' => true, 'message' => 'Material updated successfully']);
    }

    public function destroy(Material $material)
    {
        if (!Auth::user()->hasPermission('Materials', 'Delete')) {
            abort(403, 'Unauthorized action.');
        }
        $material->delete();
        return response()->json(['success' => true, 'message' => 'Material deleted successfully']);
    }

    public function importPrice(Request $request)
    {
        if (!Auth::user()->hasPermission('Materials', 'Update')) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'excel_file' => 'required|mimes:xlsx,xls|max:2048',
        ]);

        try {
            Excel::import(new MaterialPriceImport, $request->file('excel_file'));
            return response()->json(['success' => true, 'message' => 'Material prices updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to process the file: ' . $e->getMessage()], 500);
        }
    }

    public function getPriceHistory($materialId)
    {
        if (!Auth::user()->hasPermission('Materials', 'Read')) {
            abort(403, 'Unauthorized action.');
        }

        $history = MaterialPriceHistory::where('material_id', $materialId)
            ->with('user')
            ->orderBy('changed_at', 'desc')
            ->get();

        return response()->json($history);
    }

    public function webPlates()
    {
        $pageTitle = "Web Plates Materials";
        $categories = ScsCategoryMaterial::where('name', 'Web Plates')->get(); // For the category dropdown

        $lang = app()->getLocale();

        if (request()->ajax()) {
            $materials = Material::with(['category', 'addedBy'])->whereHas('category',function ($query){
                return $query->where('name', 'Web Plates');
            })->select('materials.*');

            return DataTables::of($materials)
                ->addColumn('parent_category', function ($material) {
                    return $material->category->parent_category ?? 'N/A';
                })
                ->addColumn('category_name', function ($material) {
                    return $material->category->name ?? 'N/A';
                })
                ->filterColumn('category_name', function ($query, $keyword) {
                    $query->whereHas('category', function($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%");
                    });
                })
                ->addColumn('added_by', function ($material) {
                    return $material->addedBy->name ?? 'N/A';
                })
                ->addColumn('tbl_options', function ($material) {
                    return '
                    <button class="btn btn-primary btn-icon-anim btn-square btn-xsm updatePriceBtn"
                      data-id="' . $material->id . '"
                      data-price="' . $material->unit_book_price . '"
                      data-name="' . $material->name . '">
                        <i class="fa fa-dollar"></i>
                    </button>
                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_material_btn" data-id="' . $material->id . '">
                        <i class="fa fa-pencil"></i>
                    </button>
                    <button class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteMaterial" data-id="' . $material->id . '">
                        <i class="fa fa-trash"></i>
                    </button>
                    <button class="btn btn-info btn-icon-anim btn-square btn-xsm priceHistoryBtn" data-id="' . $material->id . '" data-name="' . $material->name . '">
                        <i class="fa fa-history"></i>
                    </button>
                ';
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }

        return view('scs::materials.webPlates', compact('pageTitle', 'lang','categories'));

    }
}
