<?php

namespace Modules\SCS\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\SCS\Entities\ScsCategoryMaterial;
use Yajra\DataTables\Facades\DataTables;

class ScsCategoryMaterialController extends Controller
{
    public function index()
    {
        if (!Auth::user()->hasPermission('CategoryMaterials', 'Read')) {
            abort(403);
        }
        $pageTitle = "Category Materials";
        $lang = app()->getLocale();

        $categories = ScsCategoryMaterial::with('addedBy')->select('scs_category_materials.*');

        if (request()->ajax()) {
            return DataTables::of($categories)
                ->addColumn('added_by', function ($category) {
                    return $category->addedBy->name ?? 'N/A';
                })
                ->addColumn('tbl_options', function ($category) {
                    $buttons = '
                        <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_category_btn" data-id="' . $category->id . '">
                            <i class="fa fa-pencil"></i>
                        </button>
                        <button class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteCategory" data-id="' . $category->id . '">
                            <i class="fa fa-trash"></i>
                        </button>
                    ';
                    return $buttons;
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }

        return view('scs::category_materials.index', compact('pageTitle', 'lang'));
    }

    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('CategoryMaterials', 'Create')) {
            abort(403);
        }
        $request->validate([
            'parent_category' => ['required', 'in:steel,accessories,buyouts,insulation'],
            'name' => 'required|unique:scs_category_materials,name',
            'description' => 'required',
        ]);

        $category = new ScsCategoryMaterial();
        $category->parent_category = $request->parent_category;
        $category->name = $request->name;
        $category->description = $request->description;
        $category->added_by = Auth::id();
        $category->save();

        return response()->json(['success' => true, 'message' => 'Category created successfully']);
    }

    public function edit(ScsCategoryMaterial $category)
    {
        if (!Auth::user()->hasPermission('CategoryMaterials', 'Update')) {
            abort(403);
        }
        return response()->json($category);
    }

    public function update(Request $request, ScsCategoryMaterial $category)
    {
        if (!Auth::user()->hasPermission('CategoryMaterials', 'Update')) {
            abort(403);
        }
        $request->validate([
            'parent_category' => ['required', 'in:Steel,BO,CO,AA'],
            'name' => 'required|unique:scs_category_materials,name,' . $category->id,
            'description' => 'required',
        ]);

        $category->parent_category = $request->parent_category;
        $category->name = $request->name;
        $category->description = $request->description;
        $category->updated_by = Auth::id();
        $category->save();

        return response()->json(['success' => true, 'message' => 'Category updated successfully']);
    }

    public function destroy(ScsCategoryMaterial $category)
    {
        // Check if the user has the required permission
        if (!Auth::user()->hasPermission('CategoryMaterials', 'Delete')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: You do not have permission to delete categories.'
            ], 403);
        }

        // Check if the category has related materials
        if ($category->materials()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete category because it has associated materials.'
            ], 422);
        }

        // Delete the category
        $category->delete();

        // Return success response
        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully.'
        ], 200);
    }
}
