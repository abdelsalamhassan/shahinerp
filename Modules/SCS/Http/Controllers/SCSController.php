<?php

namespace Modules\SCS\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\SCS\Entities\JobDesignFile;
use Modules\SCS\Entities\Material;
use Modules\SCS\Entities\ScsCategoryMaterial;
use Modules\SCS\Entities\ScsJob;

class SCSController extends Controller
{
    public function index()
    {
        $pageTitle = "SHIMCO COSTING SYSTEM";
        $jobsCount = ScsJob::withoutTrashed()->count();

        $materialsCount = Material::with(['category', 'addedBy'])->whereHas('category',function ($query){
            return $query->where('name', 'Web Plates');
        })->count();

        return view('scs::index',compact('pageTitle','jobsCount','materialsCount'));
    }
    public function dashboard()
    {
        if (!Auth::user()->hasPermission('SCS Jobs', 'Read')) {
            abort(403);
        }

        $pageTitle = "Dashboard";
        $lang = app()->getLocale();

        // Key Metrics
        $totalJobs = ScsJob::count();
        $openJobs = ScsJob::where('is_closed', false)->count();
        $closedJobs = ScsJob::where('is_closed', true)->count();
        $totalMaterialCost = ScsJob::with('materials')->get()->sum(function ($job) {
            return $job->materials->sum('pivot.total_cost');
        });
        $totalDesignFiles = JobDesignFile::count();
        $averageMaterialCostPerJob = $totalJobs > 0 ? $totalMaterialCost / $totalJobs : 0;

        // Material Costs by Category (for chart)
        $materialCostsByCategory = ScsCategoryMaterial::with(['materials' => function ($query) {
            $query->whereHas('jobs');
        }])->get()->mapWithKeys(function ($category) {
            $cost = $category->materials->sum(function ($material) {
                return $material->pivot->total_cost ?? 0;
            });
            return [$category->name => $cost];
        })->filter();

        // Jobs by Building Type (for chart)
        $jobsByBuildingType = ScsJob::select('building_type')
            ->groupBy('building_type')
            ->pluck('building_type')
            ->mapWithKeys(function ($buildingType) {
                return [$buildingType => ScsJob::where('building_type', $buildingType)->count()];
            });

        // Recent Jobs
        $recentJobs = ScsJob::with('addedBy')->orderBy('created_at', 'desc')->take(5)->get();

        // Recent Design Files
        $recentDesignFiles = JobDesignFile::with('job')->orderBy('created_at', 'desc')->take(5)->get();

        // Top 5 Jobs by Material Cost
        $topJobsByMaterialCost = ScsJob::with('materials')
            ->get()
            ->sortByDesc(function ($job) {
                return $job->materials->sum('pivot.total_cost');
            })
            ->take(5);

        return view('scs::dashboard.index', compact(
            'pageTitle',
            'lang',
            'totalJobs',
            'openJobs',
            'closedJobs',
            'totalMaterialCost',
            'totalDesignFiles',
            'averageMaterialCostPerJob',
            'materialCostsByCategory',
            'jobsByBuildingType',
            'recentJobs',
            'recentDesignFiles',
            'topJobsByMaterialCost'
        ));
    }

    public function create()
    {
        return view('scs::create');
    }

    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        return view('scs::show');
    }

    public function edit($id)
    {
        return view('scs::edit');
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
