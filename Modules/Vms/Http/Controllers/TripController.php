<?php

namespace Modules\Vms\Http\Controllers;

use App\InventoryProject;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Modules\Vms\Entities\Trip;
use Modules\Vms\Entities\Route;
use Modules\Vms\Entities\Vehicle;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\TripItem;
use Illuminate\Support\Facades\Auth;
use Modules\Vms\Entities\VehicleDriver;
use Modules\Vms\Http\Requests\TripItemRequest;
use Modules\Vms\Http\Requests\TripRequest;
use Modules\Vms\Http\Requests\UpdateTripRequest;
use Modules\Vms\Http\Requests\UploadTripAttachmentRequest;
use Yajra\DataTables\Facades\DataTables;
use DateTimeInterface;

class TripController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return JsonResponse Response
     */
    public function index(Request $request)
    {
        if (!Auth::user()->hasPermission('Vehicle Trips', 'Read') && !Auth::user()->hasPermission('Vehicle Trips', 'Create')) {
            abort(403);
        }
        //$pageTitle = 'الرحلات';
        $pageTitle= __('vms::vehicle.trips');
        $vehicles = Vehicle::all();
        $vehicleDrivers = VehicleDriver::all();
        $tripRoutes = Route::with('startLocation', 'endLocation')->get();
        $trips = Trip::with(['route.startLocation', 'route.endLocation', 'vehicleDriver', 'vehicle', 'user', 'tripSavedBy']);
        $lang      = app()->getLocale();
        if($request->ajax()){
            return DataTables::of($trips)
                ->addColumn('options',function ($trip){
                    $options='
                        <a href="'.url('vms/trips/'.$trip->id).'"
                            target="_blank">
                             <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                 <i class="fa fa-folder-open"></i>
                             </button>
                         </a>';
                    if($trip->saved_by):
                        $options.='
                                 <a href="'.url('vms/trips/print/'.$trip->id).'">
                                    <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" onclick="printTrip('.$trip->id.')">
                                      <i class="fa icon-printer"></i>
                                    </button>
                                 </a>';
                            if(Auth::user()->groups()->where('group_name','System Administrator')->count() || !$trip->attachment):
                               $options.='
                                     <button class="btn btn-default btn-icon-anim btn-square btn-xsm" onclick="uploadTripAttachment('.$trip->id.')">
                                           <i class="fa fa-upload"></i>
                                     </button>';
                            endif;
                            if($trip->attachment):
                                $options.='
                                     <a href="'.url('vms/trips/'.$trip->id.'/download').'">
                                         <button class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                              <i class="fa fa-download"></i>
                                        </button>
                                     </a>';
                            endif;
                   endif;
                   if (!$trip->saved_by):
                       $options.='
                                   <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_trip_btn">
                                      <i class="fa fa-pencil"></i>
                                   </button>
                                      ' . '
                                    <form class="inline-block frm_del_vClassification"   method="post"
                                          action="' . route('trip.delete', ['trip' => $trip->id]) . '" >'
                                    . csrf_field()
                                    . method_field('delete') . '
                                    <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                     <i class="fa fa-trash"></i>
                                    </button>
                                    </form>';
                            endif;
                    return $options;
                })
//                ->editColumn('vehicleDriver.employee_name_ar', function($row)use($lang){
//                    return $lang == 'en' ? $row->vehicleDriver->employee_name_en : $row->vehicleDriver->employee_name_ar;
//                })
                ->editColumn('vehicle.vehicle_plate_char_ar', function($row)use($lang){
                    return $lang == 'en' ? $row->vehicle->vehicle_plate_char_en : $row->vehicle->vehicle_plate_char_ar;
                })
                ->editColumn('route.startLocation.location_name_ar', function($row)use($lang){
                    return $lang == 'en' ? $row->route->startLocation->location_name_en : $row->route->startLocation->location_name_ar;
                })
                ->editColumn('route.endLocation.location_name_ar', function($row)use($lang){
                    return $lang == 'en' ? $row->route->endLocation->location_name_en : $row->route->endLocation->location_name_ar;
                })
                ->rawColumns(['options','vehicleDriver.employee_name_ar','vehicle.vehicle_plate_char_ar',
                                'route.startLocation.location_name_ar','route.endLocation.location_name_ar'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('vms::trips.index', compact('vehicles', 'tripRoutes', 'trips', 'vehicleDrivers', 'pageTitle'));
    }

    public function create()
    {
        return view('vms::create');
    }

    public function store(TripRequest $request)
    {
        if (!Auth::user()->hasPermission('Vehicle Trips', 'Create')) {
            abort(403);
        }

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

        try {
            if($trip->save()){
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('vms::vehicle.added_successfully'),
                ],200);
            } else {
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => __('vms::vehicle.add_failed'),
                ],500);
            }
        }catch (\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
            ],500);
        }

    }

    public function show(Request $request,Trip $trip)
    {
        if (!Auth::user()->hasPermission('Vehicle Trips', 'Read')) {
            abort(403);
        }
        if($request->ajax()){
            $itemsqb = $trip->tripItems()->with('project','user');
            //$itemsqb->tripItem();
            return DataTables::of($itemsqb)
                ->addColumn('options',function ($item)use($trip){
                    if(!$trip->saved_by):
                    return $options='
                                  <form class="inline-block frm_del_vClassification" method="post"
                                   action="'.route('trip.deleteItem',$item->id).'">'
                                               . csrf_field()
                                               . method_field('delete') . '
                                               <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                 <i class="fa fa-trash"></i>
                                               </button>
                                   </form>';
                    endif;
                })->with('total_cost', function() use ($itemsqb) {
                    return $itemsqb->sum('cargo_cost');
                })->with('total_weight', function() use ($itemsqb) {
                    return $itemsqb->sum('cargo_weight');
                })
                ->rawColumns(['options'])
                ->addIndexColumn()
                ->make(true);
        }

        $pageTitle = 'Show Trip';

        return view('vms::trips.show', compact('pageTitle', 'trip'));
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

    public function edit($id)
    {
        if (!Auth::user()->hasPermission('Vehicle Trips', 'Read')) {
            abort(403);
        }
        $trip= Trip::with('vehicle','vehicleDriver','route')->find($id);
        return response()->json($trip);
    }

    public function update(UpdateTripRequest $request,$trip_id)
    {
        if (!Auth::user()->hasPermission('Vehicle Trips', 'Update')) {
            abort(403);
        }

        //$trip= Trip::find($trip_id);
        $trip= Trip::find($trip_id);
        if(!$trip){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   => __('Trip Not Found'),
            ],404);
        }
        if ($trip->saved_by) {
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => [],
                    'message'   => __('Can not Update Saved Trip'),
                ],500);
        }

        $trip->trip_date = $request->trip_date;
        $trip->vehicle_driver_id = $request->vehicle_driver_id;
        $trip->vehicle_id = $request->vehicle_id;
        $trip->total_weight = $request->total_weight;
        $trip->route_id = $request->route_id;
        $trip->notes = $request->notes;
        $trip->updated_at = Auth::id();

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

        try {
            if ($trip->save()) {
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('vms::vehicle.updated_successfully'),
                ],200);
            }else {
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية التعديل'],
                    'message'   =>  __('vms::vehicle.update_failed'),
                ],500);
            }
        }catch (\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
            ],500);
        }
    }

    public function destroy($id)
    {
        $trip = Trip::find($id);
        if (!$trip) {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => __('Trip not Found'),
            ],500);
        }
        try {
            if ($trip->delete()) {
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>  __('vms::vehicle.deleted_successfully'),
                ],200);
            }else {
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الحذف'],
                    'message'   => __('vms::vehicle.delete_failed'),
                ],500);
            }
        }catch (\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
            ],500);
        }
    }

    public function tripItem(TripItemRequest $request,Trip $trip)
    {
        if (!Auth::user()->hasPermission('Vehicle Trips', 'Create')) {
            abort(403);
        }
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
        )
        {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => __('Cargo Weight Project Larger Total Weight'),
            ],500);
           // return back()->withErrors(['error_msg' => 'وزن الحمولة للمشروع أكبر من الوزن الكلى للحمولة']);

        }else if (round($totalCostProject + $tripItem->cargo_cost, 2) > $trip->total_cost) {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => __('Total Cost Project and Cargo Cost Larger Than Total Cost'),
            ],500);

           // return back()->withErrors(['error_msg' => ' قيمة الأوزان أو التكلفة غير صحيحة ']);
        }

//        if ($tripItem->save()) {
//            return back()->with('success_msg', 'تمت عملية الإضافة بنجاح');
//        } else {
//            return back()->withErrors(['error_msg' => 'فشلت عملية الإضافة ']);
//        }
        try {
            if($tripItem->save()){
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('vms::vehicle.added_successfully'),
                ],200);
            } else {
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => __('vms::vehicle.add_failed'),
                ],500);
            }
        }catch (\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
            ],500);
        }

    }

    public function saveTrip(Trip $trip)
    {
        if (!Auth::user()->hasPermission('Vehicle Trips', 'Create')) {
            abort(403);
        }
        //$trip = Trip::find($request->id);
        // How to make it in same query
        $totalCostProject = TripItem::where('trip_id', $trip->id)->sum('cargo_cost');
        $totalWeightProject = TripItem::where('trip_id', $trip->id)->select('cargo_weight')->sum('cargo_weight');

        if ($trip->total_cost != $totalCostProject || ($totalWeightProject != $trip->total_weight)) {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => __('Total Cost Project and Cargo Cost Not Equal(Not Same as) Total Cost for Trip'),
            ],500);
           // return back()->withErrors(['error_msg' => 'التكلفة الكلية للمشاريع غير مساوية للتكلفة الكلية للرحلة']);
        } else {
            $trip->saved_by = Auth::user()->id;
            $trip->saved_at = date('Y-m-d H:i:s');
        }

//        if ($trip->save()) {
//            return redirect(url('vms/trips'))->with('success_msg', 'تمت عملية الحفظ بنجاح');
//        } else {
//            return back()->withErrors(['error_msg' => 'فشلت عملية الحفظ ']);
//        }
        try {
            if($trip->save()){
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('vms::vehicle.saved_successfully'),
                ],200);
            } else {
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الحفظ'],
                    'message'   => __('vms::vehicle.save_failed'),
                ],500);
            }
        }catch (\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
            ],500);
        }

    }

    public function deleteItem(TripItem $tripItem)
    {
        if (!Auth::user()->hasPermission('Vehicle Trips', 'Delete')) {
            abort(403);
        }
        if ($tripItem->trip->saved_by) {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => __('TripItem not Found'),
            ],500);
        } else {
            try {
                if ($tripItem->delete()) {
                    return response()->json([
                        'success'   => true,
                        'status'    => 200,
                        'errors'    => [],
                        'message'   =>  __('vms::vehicle.deleted_successfully'),
                    ],200);
                }else {
                    return response()->json([
                        'success'   => false,
                        'status'    => 500,
                        'errors'    => ['فشلت عملية الحذف'],
                        'message'   => __('vms::vehicle.delete_failed'),
                    ],500);
                }
            }catch (\Throwable $e){
                Log::error($e->getMessage());
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['Unexpected error occured, kindly contact system admin'],
                ],500);
            }
        }
    }

    public function printTrip(Trip $trip)
    {
        $pageTitle = '';
        $trip->load('route.endLocation', 'vehicleDriver', 'vehicle', 'tripItems.project');
       return view('vms::trips.printTrip', compact('pageTitle', 'trip'));
    }

    public function uploadTripAttachment(UploadTripAttachmentRequest $request,Trip $trip)
    {
        if (!Auth::user()->hasPermission('Vehicle Trips', 'Update')) {
            abort(403);
        }
         if($trip->attachment && !Auth::user()->groups()->where('group_name','System Administrator')->count()){
             return response()->json([
            'success'   => false,
            'status'    => 500,
            'errors'    => [],
            'message'   => __('تم رفع المرفق سابقا'),
        ],500);
         }
        $filePath = $request->file('attachment')->store('public/trip_attachments');
        if (!$filePath) {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => __('Failed To Upload File'),
            ],500);
        }
        $oldFile = $trip->attachment;
        $trip->attachment = $filePath;
        if (Storage::fileExists($oldFile)) {
            Storage::delete($oldFile);
        }
        try {
            if($trip->save()){
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('vms::vehicle.file_uploaded_successfully'),
                ],200);
            } else {
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => __('vms::vehicle.file_upload_failed'),
                ],500);
            }
        }catch (\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
            ],500);
        }

    }

    public function downloadTripAttachment(Trip $trip)
    {
        if (!Auth::user()->hasPermission('Vehicle Trips', 'Read')) {
            abort(403);
        }
        return Storage::download($trip->attachment);
    }
}
