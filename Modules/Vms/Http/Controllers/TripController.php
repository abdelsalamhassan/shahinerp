<?php

namespace Modules\Vms\Http\Controllers;

use App\InventoryProject;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\Vms\Entities\Trip;
use Modules\Vms\Entities\Route;
use Modules\Vms\Entities\Vehicle;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\TripItem;
use Illuminate\Support\Facades\Auth;
use Modules\Vms\Entities\VehicleDriver;

class TripController extends Controller
{
    public function index()
    {
        if (!Auth::user()->hasPermission('Vehicle Trips', 'Read') && !Auth::user()->hasPermission('Vehicle Trips', 'Create')) {
            abort(403);
        }
        $pageTitle = 'الرحلات';
        $vehicles = Vehicle::all();
        $vehicleDrivers = VehicleDriver::all();
        $tripRoutes = Route::with('startLocation', 'endLocation')->get();
        $trips = Trip::with(['route.startLocation', 'route.endLocation', 'vehicleDriver', 'vehicle', 'user', 'tripSavedBy'])->get();
        // dd($trips);
        return view('vms::trips.index', compact('vehicles', 'tripRoutes', 'trips', 'vehicleDrivers', 'pageTitle'));
    }

    public function create()
    {
        return view('vms::create');
    }

    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Vehicle Trips', 'Create')) {
            abort(403);
        }
        $request->validate([
            'trip_date' => 'required',
            'vehicle_driver_id' => 'required|integer|exists:vehicle_drivers,id',
            'vehicle_id' => 'required|integer|exists:vehicles,id',
            'total_weight' => 'required|numeric|min:0.001',
            'route_id' => 'required|integer|exists:routes,id',
            // 'attachment' => 'nullable|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:5000',
        ]);

        $trip = new Trip();
        $trip->trip_date = $request->trip_date;
        $trip->vehicle_driver_id = $request->vehicle_driver_id;
        $trip->vehicle_id = $request->vehicle_id;
        $trip->total_weight = $request->total_weight;
        $trip->route_id = $request->route_id;
        $trip->notes = $request->notes;
        $trip->added_by = Auth::id();

        $route = Route::where('id', $request->route_id)->get();
        $total_weight = $request->total_weight;

        if ($total_weight >= 16 && $total_weight <= 20) {
            $total_cost = $trip->route->total_cost + $trip->route->normal_trip_cost;
        } elseif ($total_weight < 16) {
            $total_cost = ($request->total_weight * $trip->route->extra_trip_cost) + $trip->route->total_cost;
        } elseif ($total_weight > 20) {
            $costBigTwenty = $total_weight - 20;
            $total_cost = ($costBigTwenty * $trip->route->extra_trip_cost) + $trip->route->normal_trip_cost + $trip->route->total_cost;
        }
        $trip->total_cost = $total_cost;
//        if ($request->hasFile('attachment')) {
//            $filePath = $request->file('attachment')->store('public/trip_attachments');
//
//            if ($filePath) {
//                $trip->attachment = $filePath;
//            } else {
//                return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
//            }
//        }
        // dd($request->all);
        if ($trip->save()) {
            return redirect(url('vms/trips/' . $trip->id))->with('success_msg', 'تمت عملية إضافة رحلة بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية الإضافة ']);
        }

    }

    public function show(Trip $trip)
    {
        if (!Auth::user()->hasPermission('Vehicle Trips', 'Read')) {
            abort(403);
        }
        $pageTitle = '';
        // $projects = InventoryProject::limit(50)->get();
        $totalCostProject = TripItem::where('trip_id', $trip->id)->sum('cargo_cost');
        return view('vms::trips.show', compact('pageTitle', 'trip', 'totalCostProject'));
    }

    public function getProjects(Request $request)
    {
        if (!Auth::user()->hasPermission('Vehicle Trips', 'Read')) {
            abort(403);
        }
        $search = $request->search;
        $projects = InventoryProject::orderby('project_number', 'asc')->select('id', 'project_number')->where('project_number', 'like', '%' . $search . '%')->get();

        $response = array();
        foreach ($projects as $project) {
            $response[] = array(
                "id" => $project->id,
                "text" => $project->project_number
            );
        }
        return response()->json($response);
    }

    public function edit(Trip $trip)
    {
        if (!Auth::user()->hasPermission('Vehicle Trips', 'Read')) {
            abort(403);
        }
        $pageTitle = '';
        $vehicles = Vehicle::all();
        $vehicleDrivers = VehicleDriver::all();
        $tripRoutes = Route::with('startLocation', 'endLocation')->get();

        return view('vms::trips.edit', compact('vehicles', 'tripRoutes', 'vehicleDrivers', 'pageTitle', 'trip'));;
    }

    public function update(Request $request, Trip $trip)
    {
        if (!Auth::user()->hasPermission('Vehicle Trips', 'Update')) {
            abort(403);
        }
        if ($trip->saved_by) {
            return back()->withErrors(['error_msg' => 'لا يمكن تعديل رحلة تم حفظها']);
        }
        $request->validate([
            'trip_date' => 'required',
            'vehicle_driver_id' => 'required|integer|exists:vehicle_drivers,id',
            'vehicle_id' => 'required|integer|exists:vehicles,id',
            'total_weight' => 'required|numeric|min:0.001',
            'route_id' => 'required|integer|exists:routes,id'
        ]);

        $trip->trip_date = $request->trip_date;
        $trip->vehicle_driver_id = $request->vehicle_driver_id;
        $trip->vehicle_id = $request->vehicle_id;
        $trip->total_weight = $request->total_weight;
        $trip->route_id = $request->route_id;
        $trip->notes = $request->notes;
        $trip->updated_at = Auth::id();

        $route = Route::where('id', $request->route_id)->get();
        $total_weight = $request->total_weight;

        if ($total_weight >= 16 && $total_weight <= 20) {
            $total_cost = $trip->route->total_cost + $trip->route->normal_trip_cost;
        } elseif ($total_weight < 16) {
            $total_cost = ($request->total_weight * $trip->route->extra_trip_cost) + $trip->route->total_cost;
        } elseif ($total_weight > 20) {
            $costBigTwenty = $total_weight - 20;
            $total_cost = ($costBigTwenty * $trip->route->extra_trip_cost) + $trip->route->normal_trip_cost + $trip->route->total_cost;
        }
        $trip->total_cost = $total_cost;
        // if ($request->hasFile('attachment')) {
        //     $filePath = $request->file('attachment')->store('public/trip_attachments');

        //     if ($filePath) {
        //         $trip->attachment = $filePath;
        //     } else {
        //         return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
        //     }
        // }
        if ($trip->save()) {
            return redirect(url('vms/trips'))->with('success_msg', 'تمت عملية التعديل بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية التعديل ']);
        }
    }

    public function destroy($id)
    {
        //
    }

    public function tripItem(Request $request, Trip $trip)
    {
        if (!Auth::user()->hasPermission('Vehicle Trips', 'Create')) {
            abort(403);
        }
        $request->validate([
            'project_id' => "required|integer|unique:trip_items,project_id,NULL,id,trip_id,{$trip->id}",
            'cargo_weight' => 'required|min:0.001',
        ]);
        // $totalCostProject = 0 ;
        $tripItem = new TripItem();
        $tripItem->trip_id = $trip->id;
        $tripItem->project_id = $request->project_id;
        $tripItem->cargo_weight = $request->cargo_weight;
        $tripItem->added_by = Auth::id();

        $totalTripCost = $trip->total_cost;
        $totalTripCargo = $trip->total_weight;
        $tripItem->cargo_cost = ($totalTripCost * $tripItem->cargo_weight) / $totalTripCargo;

        // How to make it in same query
        $totalWeightProject = TripItem::where('trip_id', $trip->id)->sum('cargo_weight');
        $totalCostProject = TripItem::where('trip_id', $trip->id)->sum('cargo_cost');
        /*$total1 = TripItem::where('trip_id', $trip->id)->selectRaw('sum(cargo_weight) as tot_cargo_weight,sum(cargo_cost) as tot_cargo_cost')->get();
        $total = DB::table('trip_items')->where('trip_id', $trip->id)->selectRaw('trip_id,sum(cargo_weight) as tot_cargo_weight,sum(cargo_cost) as tot_cargo_cost')->get();
        dd($totalWeightProject,$totalCostProject,$total1, $total);*/
        if (
            $totalWeightProject > $trip->total_weight ||
            $request->cargo_weight > $trip->total_weight ||
            $tripItem->cargo_cost > $trip->total_cost
        ) {
            return back()->withErrors(['error_msg' => 'وزن الحمولة للمشروع أكبر من الوزن الكلى للحمولة']);
        } else if (round($totalCostProject + $tripItem->cargo_cost, 2) > $trip->total_cost) {
            return back()->withErrors(['error_msg' => ' قيمة الأوزان أو التكلفة غير صحيحة ']);

        }

        if ($tripItem->save()) {
            return back()->with('success_msg', 'تمت عملية الإضافة بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية الإضافة ']);
        }

    }

    public function saveTrip(Trip $trip)
    {
        if (!Auth::user()->hasPermission('Vehicle Trips', 'Create')) {
            abort(403);
        }
        // How to make it in same query
        $totalCostProject = TripItem::where('trip_id', $trip->id)->sum('cargo_cost');
        $totalWeightProject = TripItem::where('trip_id', $trip->id)->select('cargo_weight')->sum('cargo_weight');

        if ($trip->total_cost != $totalCostProject || ($totalWeightProject != $trip->total_weight)) {
            return back()->withErrors(['error_msg' => 'التكلفة الكلية للمشاريع غير مساوية للتكلفة الكلية للرحلة']);
        } else {
            $trip->saved_by = Auth::user()->id;
            $trip->saved_at = date('Y-m-d H:i:s');
        }
        if ($trip->save()) {
            return redirect(url('vms/trips'))->with('success_msg', 'تمت عملية الحفظ بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية الحفظ ']);
        }

    }

    public function deleteItem(TripItem $tripItem)
    {
        if (!Auth::user()->hasPermission('Vehicle Trips', 'Delete')) {
            abort(403);
        }
        if ($tripItem->trip->saved_by) {
            return back()->withErrors(['error_msg' => 'لا يمكن حذف العنصر لرحلة تم حفظها']);
        } else {
            if ($tripItem->delete()) {
                return back()->with('success_msg', 'تمت عملية الحذف بنجاح');
            } else {
                return back()->withErrors(['error_msg' => 'فشلت عملية حذف العنصر']);
            }
        }
    }

    public function printTrip(Trip $trip)
    {
        $pageTitle = '';
        // dd($trip);
        $tripIssue = Trip::where('id', $trip->id)->with('route.endLocation', 'vehicleDriver', 'vehicle', 'tripItems.project')->get();
        //    dd(  $tripIssue);
        return view('vms::trips.printTrip', compact('pageTitle', 'tripIssue'));

    }

    public function uploadTripAttachment(Request $request, Trip $trip)
    {
        if (!Auth::user()->hasPermission('Vehicle Trips', 'Update')) {
            abort(403);
        }
        $request->validate([
            'attachment' => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:2048'
        ]);

        // if($trip->attachment){
        //     return back()->withErrors(['error_msg'=>'تم رفع المرفق سابقا']);
        // }

        $filePath = $request->file('attachment')->store('public/trip_attachments');
        if (!$filePath) {
            return back()->withErrors(['error_msg' => 'فشلت عملية رفع الملف المرفق']);
        }

        $trip->attachment = $filePath;
        if ($trip->save()) {
            return back()->with('success_msg', 'تمت عملية إرفاق الملف بنجاح');
        } else {
            return back()->withErrors(['error_msg' => 'فشلت عملية إضافة المرفق']);
        }
    }

    public function downloadTripAttachment(Trip $trip)
    {
        if (!Auth::user()->hasPermission('Vehicle Trips', 'Read')) {
            abort(403);
        }
        return Storage::response($trip->attachment);
    }
}
