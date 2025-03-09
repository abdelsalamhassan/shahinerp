<?php

namespace Modules\SCS\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\SCS\Entities\Material;
use Modules\SCS\Entities\ScsCategoryMaterial;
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
                ->addColumn('category_name', function ($material) {
                    return $material->category->name ?? 'N/A';
                })
                ->addColumn('added_by', function ($material) {
                    return $material->addedBy->name ?? 'N/A';
                })
                ->addColumn('tbl_options', function ($material) {
                    return '
                        <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_material_btn" data-id="' . $material->id . '">
                            <i class="fa fa-pencil"></i>
                        </button>
                        <button class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteMaterial" data-id="' . $material->id . '">
                            <i class="fa fa-trash"></i>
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
        if (!Auth::user()->hasPermission('Materials', 'Create')) {
            abort(403, 'Unauthorized action.');
        }
        $request->validate([
            'category_id' => 'required|exists:scs_category_materials,id',
            'name' => 'required|string|max:255',
            'specs' => 'required|string|max:255',
            'code' => 'required|string|max:255',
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
            'category_id' => 'required|exists:scs_category_materials,id',
            'name' => 'required|string|max:255',
            'specs' => 'required|string|max:255',
            'code' => 'required|string|max:255',
            'grade' => 'required|string|max:255',
            'unit' => 'required|string|max:255',
            'unit_weight' => 'required|numeric',
            'unit_book_price' => 'required|numeric',
        ]);

        $material->category_id = $request->category_id ;
        $material->name = $request->name ;
        $material-> specs= $request-> specs;
        $material->code = $request->code ;
        $material->grade = $request->grade ;
        $material->unit = $request->unit ;
        $material->unit_weight = $request->unit_weight ;
        $material->unit_book_price = $request-> unit_book_price;
        $material->updated_by = Auth::id();


        if ($material->save()) {
            return response()->json(['success' => true, 'message' => 'Material updated successfully']);
        }else
        {
            return response()->json(['success' => false, 'message' => 'Something went wrong']);
        }

    }

    public function destroy(Material $material)
    {
        if (!Auth::user()->hasPermission('Materials', 'Delete')) {
            abort(403, 'Unauthorized action.');
        }
        $material->delete();
        return response()->json(['success' => true, 'message' => 'Material deleted successfully']);
    }
}
