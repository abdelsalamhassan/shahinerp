<?php

namespace Modules\SCS\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Modules\SCS\Entities\Material;
use Modules\SCS\Entities\MaterialPriceHistory;
use Modules\SCS\Entities\ScsCategoryMaterial;
use Modules\SCS\Imports\MaterialPriceImport;
use Yajra\DataTables\Facades\DataTables;

class MaterialController extends Controller
{
    public function index(Request $request)
    {
        if (!Auth::user()->hasPermission('Materials', 'Read')) {
            abort(403, 'Unauthorized action.');
        }

        $pageTitle = "Materials";
        $lang = app()->getLocale();
        $categories = ScsCategoryMaterial::all();

        if ($request->ajax()) {
            $materials = Material::with(['category', 'addedBy'])->select('materials.*');

            if ($request->filled('category_id')) {
                $materials->where('category_id', $request->input('category_id'));
            }

            return DataTables::of($materials)
                ->addColumn('parent_category', fn($material) => $material->category->parent_category ?? 'N/A')
                ->addColumn('category_name', fn($material) => $material->category->name ?? 'N/A')
                ->filterColumn('category_name', function ($query, $keyword) {
                    $query->whereHas('category', fn($q) => $q->where('name', 'like', "%{$keyword}%"));
                })
                ->addColumn('added_by', fn($material) => $material->addedBy->name ?? 'N/A')
                ->addColumn('tbl_options', function ($material) {
                    $options = '<div class="tbl_options_wrapper">';
                    // Popover trigger button
                    $options .= '<button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_options_popover">';
                    $options .= '<i class="ti-more"></i>';
                    $options .= '</button>';
                    // Popover content div
                    $options .= '<div class="tbl_options_div hidden">';

                    if (Auth::user()->hasPermission('Materials', 'Update')) {
                        $options .= '<button type="button" class="btn btn-primary btn-icon-anim btn-square btn-xsm updatePriceBtn" data-id="' . $material->id . '" data-price="' . $material->unit_book_price . '" data-name="' . $material->name . '" title="Update Price">';
                        $options .= '<i class="fa fa-dollar"></i> ';
                        $options .= '</button>';
                    }

                    if (Auth::user()->hasPermission('Materials Update Price', 'Update')) {
                        $options .= '<button type="button" class="btn btn-success btn-icon-anim btn-square btn-xsm edit_material_btn" data-id="' . $material->id . '" title="Edit Material">';
                        $options .= '<i class="fa fa-pencil"></i> ';
                        $options .= '</button>';
                    }

                    if (Auth::user()->hasPermission('Materials', 'Read')) {
                        $options .= '<button type="button" class="btn btn-default btn-icon-anim btn-square btn-xsm priceHistoryBtn" data-id="' . $material->id . '" data-name="' . $material->name . '" title="Price History">';
                        $options .= '<i class="fa fa-history"></i> ';
                        $options .= '</button>';
                    }

                    if (Auth::user()->hasPermission('Materials', 'Delete')) {
                        $options .= '<button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteMaterial" data-id="' . $material->id . '" title="Delete Material">';
                        $options .= '<i class="fa fa-trash"></i> ';
                        $options .= '</button>';
                    }

                    $options .= '</div>';
                    $options .= '</div>';

                    return $options;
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
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('materials', 'code')->ignore($request->materialId ?? null),
            ],
            'finance_code' => 'nullable|string|max:255',
            'scrap' => 'nullable|string|max:255',
            'grade' => 'required|string|max:255',
            'unit' => 'required|string|max:255',
            'unit_weight' => 'required|numeric',
            'raw_material_price' => 'required|numeric|min:0',
            'std_welding_price' => 'required|numeric|min:0',
            'std_mhr_price_for_mfg' => 'required|numeric|min:0',
            'over_head' => 'required|numeric|min:0',
            'machine_depreciation' => 'required|numeric|min:0',
            'unit_book_price' => 'required|numeric|min:0',
        ]);

        $material = new Material();
        $material->category_id = $request->category_id;
        $material->name = $request->name;
        $material->specs = $request->specs;
        $material->code = $request->code;
        $material->finance_code = $request->finance_code;
        $material->grade = $request->grade;
        $material->unit = $request->unit;
        $material->unit_weight = $request->unit_weight;
        $material->scrap = $request->scrap;
        $material->raw_material_price = $request->raw_material_price;
        $material->std_welding_price = $request->std_welding_price;
        $material->std_mhr_price_for_mfg = $request->std_mhr_price_for_mfg;
        $material->over_head = $request->over_head;
        $material->machine_depreciation = $request->machine_depreciation;
        $material->unit_book_price = $request->unit_book_price;
        $material->added_by = Auth::id();

        try {
            if ($material->save()) {
                return response()->json(['success' => true, 'message' => 'Content created successfully']);
            } else {
                return response()->json(['success' => false, 'message' => 'Failed to create content']);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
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
            'category_id' => 'sometimes|exists:scs_category_materials,id',
            'name' => 'sometimes|string|max:255',
            'specs' => 'sometimes|string|max:255',
            'code' => [
                'sometimes',
                'string',
                'max:255',
//                Rule::unique('materials', 'code')->ignore($material->id),
            ],
            'finance_code' => 'nullable|string|max:255',
            'scrap' => 'nullable|string|max:255',
            'grade' => 'sometimes|string|max:255',
            'unit' => 'sometimes|string|max:255',
            'unit_weight' => 'sometimes|numeric|min:0',
            'raw_material_price' => 'sometimes|numeric|min:0',
            'std_welding_price' => 'sometimes|numeric|min:0',
            'std_mhr_price_for_mfg' => 'sometimes|numeric|min:0',
            'over_head' => 'sometimes|numeric|min:0',
            'machine_depreciation' => 'sometimes|numeric|min:0',
            'unit_book_price' => 'sometimes|numeric|min:0',
        ]);

        // Log price change if any price-related field is updated
        $priceFields = [
            'unit_book_price',
            'raw_material_price',
            'std_welding_price',
            'std_mhr_price_for_mfg',
            'over_head',
            'machine_depreciation',
        ];

        $priceChanged = false;
        foreach ($priceFields as $field) {
            if ($request->has($field) && $material->$field != $request->$field) {
                $priceChanged = true;
                break;
            }
        }
        try {
            DB::beginTransaction();

            if ($priceChanged) {
                MaterialPriceHistory::create([
                    'material_id' => $material->id,
                    'old_price' => $material->unit_book_price,
                    'new_price' => $request->unit_book_price ?? $material->unit_book_price,
                    'updated_by' => Auth::id(),
                    'changed_at' => now(),
                    'update_method' => 'manual',
                ]);
            }

            // Update only provided fields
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
            if ($request->has('finance_code')) {
                $material->finance_code = $request->finance_code;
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
            if ($request->has('scrap')) {
                $material->scrap = $request->scrap;
            }
            if ($request->has('raw_material_price')) {
                $material->raw_material_price = $request->raw_material_price;
            }
            if ($request->has('std_welding_price')) {
                $material->std_welding_price = $request->std_welding_price;
            }
            if ($request->has('std_mhr_price_for_mfg')) {
                $material->std_mhr_price_for_mfg = $request->std_mhr_price_for_mfg;
            }
            if ($request->has('over_head')) {
                $material->over_head = $request->over_head;
            }
            if ($request->has('machine_depreciation')) {
                $material->machine_depreciation = $request->machine_depreciation;
            }
            if ($request->has('unit_book_price')) {
                $material->unit_book_price = $request->unit_book_price;
            }

            $material->updated_by = Auth::id();
            $material->save();

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Material updated successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function destroy(Material $material)
    {
        // Check if the user has the required permission
        if (!Auth::user()->hasPermission('Materials', 'Delete')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: You do not have permission to delete materials.'
            ], 403);
        }

        // Check if the material is associated with any jobs
        if ($material->jobs()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete material because it is associated with one or more jobs.'
            ], 422);
        }

        // Delete the material
        $material->delete();

        // Return success response
        return response()->json([
            'success' => true,
            'message' => 'Material deleted successfully.'
        ], 200);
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
        if (!Auth::user()->hasPermission('Materials', 'Read')) {
            abort(403, 'Unauthorized action.');
        }
        $pageTitle = "Web Plates Materials";
        $categories = ScsCategoryMaterial::where('name', 'Web Plates')->get(); // For the category dropdown
        $lang = app()->getLocale();
        if (request()->ajax()) {
            $materials = Material::with(['category', 'addedBy'])->whereHas('category', function ($query) {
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
                    $query->whereHas('category', function ($q) use ($keyword) {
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
        return view('scs::materials.webPlates', compact('pageTitle', 'lang', 'categories'));
    }

    public function flanges()
    {
        if (!Auth::user()->hasPermission('Materials', 'Read')) {
            abort(403, 'Unauthorized action.');
        }
        $pageTitle = "Flanges Materials";
        $categories = ScsCategoryMaterial::where('name', 'flanges')->get(); // For the category dropdown
        $lang = app()->getLocale();
        if (request()->ajax()) {
            $materials = Material::with(['category', 'addedBy'])->whereHas('category', function ($query) {
                return $query->where('name', 'flanges');
            })->select('materials.*');
            return DataTables::of($materials)
                ->addColumn('parent_category', function ($material) {
                    return $material->category->parent_category ?? 'N/A';
                })
                ->addColumn('category_name', function ($material) {
                    return $material->category->name ?? 'N/A';
                })
                ->filterColumn('category_name', function ($query, $keyword) {
                    $query->whereHas('category', function ($q) use ($keyword) {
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
        return view('scs::materials.flanges', compact('pageTitle', 'lang', 'categories'));
    }
    public function heavyPlates()
    {
        if (!Auth::user()->hasPermission('Materials', 'Read')) {
            abort(403, 'Unauthorized action.');
        }
        $pageTitle = "Heavy Plates Materials";
        $categories = ScsCategoryMaterial::where('name', 'Heavy Plates')->get(); // For the category dropdown
        $lang = app()->getLocale();
        if (request()->ajax()) {
            $materials = Material::with(['category', 'addedBy'])->whereHas('category', function ($query) {
                return $query->where('name', 'Heavy Plates');
            })->select('materials.*');
            return DataTables::of($materials)
                ->addColumn('parent_category', function ($material) {
                    return $material->category->parent_category ?? 'N/A';
                })
                ->addColumn('category_name', function ($material) {
                    return $material->category->name ?? 'N/A';
                })
                ->filterColumn('category_name', function ($query, $keyword) {
                    $query->whereHas('category', function ($q) use ($keyword) {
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
        return view('scs::materials.heavyPlates', compact('pageTitle', 'lang', 'categories'));
    }
}
