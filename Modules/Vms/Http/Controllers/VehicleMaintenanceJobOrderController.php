<?php

namespace Modules\Vms\Http\Controllers;

use App\Employee;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Yajra\DataTables\Facades\DataTables;
use function date;
use function dd;
use function doubleval;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Modules\Vms\Entities\JobOrderWork;
use Modules\Vms\Entities\PurchaseInvoice;
use Modules\Vms\Entities\StoreItem;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleDriver;
use Modules\Vms\Entities\VehicleMaintenanceJobOrder;
use Modules\Vms\Http\Requests\VehicleMaintenanceJobOrderRequest;

class VehicleMaintenanceJobOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Job Orders','Read') && !Auth::user()->hasPermission('Job Orders','Create')){
            abort(403);
        }
        $cards      = VehicleMaintenanceJobOrder::with(['vehicle','driver','user'])->latest()->select('vehicle_maintenance_job_orders.*');//->get()
        $vehicles   = Vehicle::where('is_external_vehicle','=',false)->where('vehicle_ownership_status_id','!=',3)->latest()->get();
        $drivers    = VehicleDriver::all();
        $pageTitle  = 'أوامر العمل';
        $lang       = app()->getLocale();
        if(request()->ajax()){
            return DataTables::of($cards)
                ->filterColumn('vehicle.plate_number', function($query, $keyword){
                    $query->whereHas('vehicle',function($q)use($keyword){
                        $q->where('vehicle_plate_no_en','like',"%$keyword%")
                        ->orWhere('vehicle_plate_char_en','like',"%$keyword%")
                        ->orWhere('vehicle_plate_char_ar','like',"%$keyword%")
                        ->orWhere('vehicle_plate_no_ar','like',"%$keyword%");
                    });
                })
                ->orderColumn('vehicle.plate_number', function ($query, $order) {
                    $query->orderBy('vehicles.vehicle_plate_no_en',$order);
                })
                ->filterColumn('driver.employee_name', function($query, $keyword){
                    $query->whereHas('driver',function($q)use($keyword){
                        $q->where('employee_name_en','like',"%$keyword%")
                        ->orWhere('employee_name_ar','like',"%$keyword%");
                    });
                })
                ->orderColumn('driver.employee_name', function ($query, $order) {
                    $query->orderBy('vehicle_drivers.employee_id',$order);
                })
                ->editColumn('is_closed' , function($card){
                if($card->is_closed){
                    return '<span class="label label-danger font-15 bold">'.__('vms::vehicle.vjob_closed').'</span>';
                }else{
                    return'<span class="label label-success font-15 bold">'.__('vms::vehicle.vjob_open').'</span>';
                }
               })
                ->addColumn('tbl_options' , function ($card){
                    $option =  ' <a href="'.url('/vms/JobOrders/').'/'.$card->id.'" target="_blank">
                                        <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                            <i class="fa fa-folder-open"></i>
                                        </button>
                                </a>'
                                    .
                                ' <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_jobOrder_btn" >
                                      <i class="fa fa-pencil"></i>
                                 </button>   '
                                   .
                                '<form class="inline-block frm_del_vClassification"   method="post"
                                            action="'. url('/vms/JobOrders').'/'.$card->id.'" >'
                                    .csrf_field()
                                    .method_field('delete').'
                                        <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit deleteJobOrders">
                                        <i class="fa fa-trash"></i>
                                        </button>
                                    </form>  ' ;
                                if($card->job_order_attachment){
                                    return $option.= '<a href="'.url('/vms/JobOrders/').$card->id.'/download" target="_blank">
                                                        <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-download"></i>
                                                        </button>
                                                      </a>';
                                }else{
                                    return $option .= '<button class="btn btn-default btn-icon-anim btn-square btn-xsm" onclick="uploadJobOrderAttachment('.$card->id.')">
                                                          <i class="fa fa-upload"></i>
                                                       </button>';
                                }
                    return $option;
                })
                ->rawColumns(['tbl_options', 'is_closed'])
                ->addIndexColumn()
                ->make(true);
        }

        return view('vms::JobOrders.index', compact(['pageTitle', 'cards', 'vehicles', 'drivers' , 'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(VehicleMaintenanceJobOrderRequest $request)
    {
        if(!Auth::user()->hasPermission('Job Orders','Create')){
            abort(403);
        }
//         $request->validate([
//             'vehicle_id'            => 'required|integer|exists:vehicles,id',
//             'km_reading'            => 'required|integer|min:1',
//             'driver_id'             => 'required|integer|exists:vehicle_drivers,id',
//             'job_order_attachment'  => 'nullable|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480',
// //            'job_order_notes'       => 'string|nullable'
//         ]);
        $vehicleOpenCard = VehicleMaintenanceJobOrder::where([
            'is_closed' => false,
            'vehicle_id'=>$request->vehicle_id/*,
            'driver_id' =>$request->driver_id*/
        ])->get();
        if(count($vehicleOpenCard)){
           // return back()->withErrors(['error_msg'=>'المركبة لديها أمر عمل مفتوح']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'المركبة لديها أمر عمل مفتوح',
            ],500);
        }
        $cardCode = 'JO-'.str_pad(1+VehicleMaintenanceJobOrder::withTrashed()->where('job_order_date','like', date('Y-m').'-%')->count(),4,'0',STR_PAD_LEFT).'-'.date('m').'-'.date('y');
        $card = new VehicleMaintenanceJobOrder([
            'job_order_number'  => $cardCode,
            'job_order_date'    => date('Y-m-d'),
            'vehicle_id'        => $request->vehicle_id,
            'km_reading'        => $request->km_reading,
            'driver_id'         => $request->driver_id,
//            'job_order_notes'   => $request->card_notes,
            'added_by'          => Auth::user()->id
        ]);
        if($request->hasFile('job_order_attachment')){
            $filePath = $request->file('job_order_attachment')->store('public/vehicle_job_orders');
            if($filePath){
                $card->job_order_attachment = $filePath;
            }else{
               // return back()->withErrors(['error_msg'=>'فشلت عملية إضافة المرفق']);
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => 'فشلت عملية إضافة المرفق',
                ],500);
            }
        }
        if($card->save()){
          //  return redirect(url('/vms/JobOrders/'.$card->id))->with('success_msg','تم إنشاء أمر العمل بنجاح');
            return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   => __('vms::vehicle.Record has been added successfully'),

            ],200);
        }else{
           // return back()->withErrors(['error_msg'=>'فشلت عملية إنشاء أمر العمل']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => __('vms::vehicle.Adding has been failed'),
                ],500);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(VehicleMaintenanceJobOrder $card , Request $request)
    {
        if(!Auth::user()->hasPermission('Job Orders','Read')){
            abort(403);
        }
        $pageTitle = __('vms::vehicle.Job order details');
        $storeItems          = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit','user'])->latest()->get();
        $itemsFreeQuantities = StoreItem::with(['itemType.itemClassification','itemTrademark','itemUnit'])->get();
        $vehicles            = Collection::make([$card->vehicle]);
        $invoices            = PurchaseInvoice::whereHas('services',function($query) use ($card){
            $query->where('vehicle_id','=',$card->vehicle_id);
        })->with('supplier')->where('is_finance_approved','=',1)->latest()->get();
        $issued_for_type     = 'JobOrder';
        $storeIssues         = $card->issues()->with(['storeItem.itemType','storeItem.itemTrademark','storeItem.itemUnit','issued_for','user'])->latest();
        $works               = $card->works()->with(['employee','user'])->latest();
        $maintenanceServices = $card->externalMaintenanceServices()->with(['purchaseInvoiceService.invoice.supplier','purchaseInvoiceService.unit','is_for','purchaseRequest','user'])->latest()->select('vehicle_maintenance_services.*');
        $lang      = app()->getLocale();


        if(request()->ajax()){
            if($request->table && $request->table=="orderWork")
            {
                return DataTables::of($works)
                ->filterColumn('employee.employee_name', function($query, $keyword){
                    $query->whereHas('employee',function($q)use($keyword){
                        $q->where('emp_first_name','like',"%$keyword%")
                        ->orWhere('emp_middle_name','like',"%$keyword%")
                        ->orWhere('emp_last_name','like',"%$keyword%")
                        ->orWhere('emp_grand_name','like',"%$keyword%");

                    });
                  })
                ->orderColumn('employee.employee_name', function ($query, $order) {
                    $query->orderBy('hs_hr_employee.emp_first_name',$order);
                  })
                ->filterColumn('work_duration', function($query, $keyword){
                        $query->where('work_hours','like',"%$keyword%")
                        ->orWhere('work_minutes','like',"%$keyword%");
                  })
                ->orderColumn('work_duration', function ($query, $order) {
                    $query->orderBy('work_hours',$order);
                  })
                ->addColumn('tbl_options' , function ($work){
                    return  '<form class="inline-block frm_del_vClassification" method="post" action="'.url('/vms/JobWork').'/'.$work->id.'">'
                              .csrf_field()

                               .method_field('delete').

                               '<button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                 <i class="fa fa-trash"></i>
                               </button>
                            </form>';
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
            }elseif($request->table && $request->table=='maintenance'){
                return DataTables::of($maintenanceServices)
                ->filterColumn('is_for.plate_number', function($query, $keyword) {
                    $query->whereHasMorph(
                        'is_for',
                        [Vehicle::class, VehicleMaintenanceJobOrder::class],
                        function (Builder $q, string $type) use($keyword){
                            if($type===Vehicle::class){
                                $q->where('vehicle_plate_char_ar','Like',"%$keyword%")
                                ->orWhere('vehicle_plate_no_ar','Like',"%$keyword%")
                                ->orWhere('vehicle_plate_char_en','Like',"%$keyword%")
                                ->orWhere('vehicle_plate_no_en','Like',"%$keyword%");
                            }else if($type===VehicleMaintenanceJobOrder::class){
                                $q->whereHas('vehicle',function($qq)use($keyword){
                                    $qq->where('vehicle_plate_char_ar','Like',"%$keyword%")
                                    ->orWhere('vehicle_plate_no_ar','Like',"%$keyword%")
                                    ->orWhere('vehicle_plate_char_en','Like',"%$keyword%")
                                    ->orWhere('vehicle_plate_no_en','Like',"%$keyword%");
                                });
                            }
                        }
                    );
                })
                // ->orderColumn('purchaseRequest.request_number', function ($query, $order) {
                //     $query->orderBy('purchase_requests.request_number',$order);
                //   })
                ->addColumn('tbl_options' , function ($maintenanceService){
                    if($maintenanceService->service_attachment){
                        return
                            '<a href="'.url('/vms/ExternalMaintenance').'/'.$maintenanceService->id.'/download" target="_blank">
                                <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                <i class="fa fa-download"></i>
                                </button>
                            </a>';
                    }elseif($maintenanceService->purchaseInvoiceService->invoice){
                        return '<a href="'.url('/vms/PurchaseInvoices').'/'.$maintenanceService->purchaseInvoiceService->invoice->id.'/download" target="_blank">
                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                        <i class="fa fa-download"></i>
                                    </button>
                                </a>';
                    }else{
                        return  '<button class="btn btn-default btn-icon-anim btn-square btn-xsm" onclick="uploadAttachment('.$maintenanceService->id.')">
                                    <i class="fa fa-upload"></i>
                                </button>';
                    }

                })
                ->editColumn('purchase_request.request_number' , function($maintenanceService){
                        if($maintenanceService->purchaseRequester){

                            return $maintenanceService->purchaseRequest->request_number;
                        }else{
                            return '--' ;
                        }
                    })
                ->editColumn('is_for.plate_number' , function($maintenanceService){
                        if($maintenanceService->is_for){
                            if($maintenanceService->is_for->plate_number){
                                return $maintenanceService->is_for->plate_number;
                            }elseif($maintenanceService->is_for->job_order_number){
                                return $maintenanceService->is_for->vehicle->plate_number .'<br/>'. $maintenanceService->is_for->job_order_number ;
                            }

                        }else{
                            return __('vms::vehicle.workshop') ;
                        }
                    })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                    ->make(true);
            }
            elseif($request->table && $request->table=='storeItemIssues'){
                return DataTables::of($storeIssues)
                    ->editColumn('storeItem.item_code', function($storeIssue ){
                        if($storeIssue->storeItem){
                            return $storeIssue->storeItem->item_code;
                        }
                        return '';
                    })
                    ->editColumn('storeItem.itemType.item_type_en', function($storeIssue){
                        if($storeIssue->storeItem->itemType){
                            if(app()->getLocale() == 'en'){
                                return $storeIssue->storeItem->itemType->item_type_en;
                            }else{
                                return  $storeIssue->storeItem->itemType->item_type_ar;
                            }
                        }
                        return '';
                    })
                    ->editColumn('storeItem.itemUnit.item_unit_ar', function($storeIssue){
                        if($storeIssue->storeItem->itemUnit){
                            if(app()->getLocale() == 'en'){
                                return $storeIssue->storeItem->itemUnit->item_unit_en;
                            }else{
                                return $storeIssue->storeItem->itemUnit->item_unit_ar;
                            }
                        }
                        return '';
                    })
                    ->addColumn('issued_for', function($storeIssue){
                        if($storeIssue->issued_for){
                            if($storeIssue->issued_for->plate_number){
                                return $storeIssue->issued_for->plate_number;
                            }else if($storeIssue->issued_for->job_order_number){
                                return ($storeIssue->issued_for->vehicle->plate_number  ." : ". $storeIssue->issued_for->job_order_number);
                            }
                        }
                        else
                        {
                            return  __('vms::vehicle.workshop');
                        }
                    })
                    ->editColumn('user.name', function($storeIssue){
                        if($storeIssue->user){
                            return $storeIssue->user->name;
                        }
                        return '';
                    })
                    ->editColumn('created_at', function($storeIssue){
                        if($storeIssue->created_at){
                            return $storeIssue->created_at->format('Y-m-d H:i:s');
                        }
                        return '';
                    })
                    ->addColumn('tbl_options' , function ($storeIssue) use ($card) {
                        return '
                                '.($storeIssue->issue_attachment?'
                                <a href="'.route('StoreItemIssues.downloadIssueAttachment',$storeIssue->id).'" target="_blank">
                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm" title="Download Issue Attachment"><i class="fa fa-download" ></i></button>
                                </a>
                                ':'
                                <button class="btn btn-default btn-icon-anim btn-square btn-xsm"   onclick="uploadIssueAttachment('.$storeIssue->id.')">
                                    <i class="fa fa-upload"></i>
                                    </button>
                                '
                            ).'
                            '.(!$card->is_closed?'
                                <form class="inline-block frm_del_vClassification" method="post"
                                        action="'.route('StoreItemIssues.destroy',$storeIssue->id).'">'
                                        .csrf_field()
                                        .method_field('Delete').'
                                        <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit deleteItemIssues "> <i class="fa fa-trash"></i>
                                        </button>
                                </form>':'') ;
                    })
                    ->rawColumns(['tbl_options'])
                    ->addIndexColumn()
                    ->make(true);
            }
        }

        $itemsReservations   = StoreItem::whereHas('itemQuantities',function ($query) use ($card){
            // $query->where('vehicle_id', '=', $card->vehicle_id);
            $query->where('available_quantity', '>', 0);
        })->with(['itemType.itemClassification','itemTrademark','itemUnit','itemReservedQuantities'])->get();
        $card->load(['vehicle.vehicleType','vehicle.vehicleModel','vehicle.serviceLocation','driver','user','works.user','works.employee']);

        $employees = Employee::where([
            'current_state' => 1,
            'emp_on_job'    => true
        ])->orderBy('employee_number','ASC')->get();

        return view('vms::JobOrders.show', compact(['pageTitle','card','itemsFreeQuantities','itemsReservations','storeItems','vehicles','issued_for_type','storeIssues','invoices','employees','works' , 'lang',]));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(VehicleMaintenanceJobOrder $card)
    {
        if(!Auth::user()->hasPermission('Job Orders','Update')){
            abort(403);
        }
        $pageTitle = 'تعديل أمر العمل';
        $vehicles   = Vehicle::where('is_external_vehicle','=',false)->where('vehicle_ownership_status_id','!=',3)->latest()->get();
        $drivers    = VehicleDriver::all();
        $card->load(['vehicle.vehicleType','vehicle.vehicleModel','vehicle.serviceLocation','driver','user']);
        return response()->json($card);
       // return view('vms::JobOrders.edit', compact(['pageTitle', 'card', 'vehicles', 'drivers']));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(VehicleMaintenanceJobOrderRequest $request, VehicleMaintenanceJobOrder $card)
    {
        if(!Auth::user()->hasPermission('Job Orders','Update')){
            abort(403);
        }
//         $request->validate([
//             'vehicle_id'            => 'required|integer|exists:vehicles,id',
//             'km_reading'            => 'required|integer|min:1',
//             'driver_id'             => 'required|integer|exists:vehicle_drivers,id',
//             'job_order_attachment'  => 'nullable|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480',
// //            'job_order_notes'       => 'string|nullable'
//         ]);

        if($card->is_closed){
           // return back()->withErrors(['error_msg'=>'Cannot edit a closed Job Order']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'Cannot edit a closed Job Order',
                ],500);
        }

        $storeIssues         = $card->issues()->with(['storeItem','issued_for','user'])->latest()->get();
        $maintenanceServices = $card->externalMaintenanceServices()->with(['purchaseInvoiceService.invoice.supplier','purchaseInvoiceService.unit','is_for','user'])->latest()->get();
        if(count($storeIssues) || count($maintenanceServices)){
            return back()->withErrors(['error_msg'=>'Cannot edit Job Order with issues or services']);
        }


        $vehicleOpenCard = VehicleMaintenanceJobOrder::where([
            'is_closed' => false,
            'vehicle_id'=>$request->vehicle_id/*,
            'driver_id' =>$request->driver_id*/
        ])->where('id','!=',$card->id)->get();
        if(count($vehicleOpenCard)){
          //  return back()->withErrors(['error_msg'=>'المركبة لديها أمر عمل مفتوح']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'المركبة لديها أمر عمل مفتوح',
                ],500);
        }

        if($request->hasFile('job_order_attachment')){
            $filePath = $request->file('job_order_attachment')->store('public/vehicle_job_orders');
            if($filePath){
                $card->card_attachment = $filePath;
            }else{
                //return back()->withErrors(['error_msg'=>'فشلت عملية إضافة المرفق']);
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => 'فشلت عملية إضافة المرفق',
                    ],500);
            }
        }
        $card->vehicle_id        = $request->vehicle_id;
        $card->km_reading        = $request->km_reading;
        $card->driver_id         = $request->driver_id;
        $card->updated_by        = Auth::id();

//        $card->job_order_notes   = $request->card_notes;

        if($card->save()){
           // return back()->with('success_msg','تمت عملية تعديل أمر العمل بنجاح');
            return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   => __('vms::vehicle.Record has been updated successfully'),

            ],200);
        }else{
            //return back()->withErrors(['error_msg'=>'فشلت عملية تعديل أمر العمل']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => __('vms::vehicle.Adding has been failed'),
                ],500);
        }
    }

    public function saveJobOrder(Request $request, VehicleMaintenanceJobOrder $card)
    {
        if(!Auth::user()->hasPermission('Job Orders','Create')){
            abort(403);
        }
        $validator = Validator::make($request->all(),[
            'job_order_problem'         => 'string|nullable',
            'inspection_before_work'    => 'string|nullable',
            'work_performed'            => 'string|nullable',
            'inspection_after_work'     => 'string|nullable',
        ]);
        if($validator->fails()){
            return response()->json([
            'success'   => false,
            'status'    => 422,
            'errors'    => $validator->errors(),
            'message'   => 'validation error',
            ],422);
        }

        if($card->is_closed){
            //return back()->withErrors(['error_msg'=>'Cannot edit a closed Job Order']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'Cannot edit a closed Job Order',
                ],500);
        }
        if($request->job_order_problem){
            $card->job_order_problem   = $request->job_order_problem;
        }elseif($request->inspection_before_work){
            $card->inspection_before_work   = $request->inspection_before_work;
        }elseif($request->work_performed){
            $card->work_performed           = $request->work_performed;
        }elseif($request->inspection_after_work)
        {
            $card->inspection_after_work    =  $request->inspection_after_work ;

        }
         if($card->save()){
           // return back()->with('success_msg','تم حفظ بيانات أمر العمل بنجاح');
            return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   => __('vms::vehicle.Record has been added successfully'),

            ],200);
        }else{
           // return back()->withErrors(['error_msg'=>'فشلت عملية حفظ بيانات أمر العمل']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => __('vms::vehicle.Adding has been failed'),
                ],500);
        }
    }

    public function addJobOrderWork(Request $request, VehicleMaintenanceJobOrder $card)
    {
        if(!Auth::user()->hasPermission('Job Orders','Create')){
            abort(403);
        }
        $hrdb = DB::connection('mysql2')->getDatabaseName();
        $request->validate([
            'employee_id'       => 'required|integer',//|exists:'.$hrdb.'hs_hr_employee,id
            'work_hours'        => 'required_if:work_minutes,0|integer|min:0',
            'work_minutes'      => 'required_if:work_hours,0|integer|min:0|max:59',
            'work_description'  => 'string|required'
        ]);

        if($card->is_closed){
           // return back()->withErrors(['error_msg'=>'Cannot edit a closed Job Order']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'Cannot edit a closed Job Order',
                ],500);
        }
        if(0 >= ($request->work_hours+$request->work_minutes)){
           // return back()->withErrors(['error_msg'=>'Invalid work time']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'Invalid work time',
                ],500);
        }
        $employee   = Employee::with('workLocation')->findOrFail($request->employee_id);
        if(!$employee || !$employee->workLocation){
           // return back()->withErrors(['error_msg'=>'Employee is not assigned to a work location']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'Employee is not assigned to a work location',
                ],500);
        }
        $shift = $employee->workLocation->workShifts()->where('active', '=', '1')->first();
        if(!$shift || ! $shift->shift_time){
           // return back()->withErrors(['error_msg'=>'Employee is not assigned to an active shift or invalid shift time']);
             return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'Employee is not assigned to an active shift or invalid shift time',
                ],500);
        }
        $duty_hours = doubleval($shift->shift_time)+1.00;//add break time
        $tot_salary = $employee->total_salary;
        $hour_cost  = doubleval($tot_salary / 30 / $duty_hours);
        $tot_hours  = doubleval($request->work_hours + doubleval($request->work_minutes / 60));
        $total_cost = $tot_hours * $hour_cost;

        $job_work = new JobOrderWork([
            'type_id'           => $card->id,
            'type'              => 'vehicleJO',
            'employee_id'       => $request->employee_id,
            'work_description'  => $request->work_description,
            'work_hours'        => $request->work_hours,
            'work_minutes'      => $request->work_minutes,
            'total_salary'      => $tot_salary,
            'shift_hours'       => $duty_hours,
            'hour_salary'       => $hour_cost,
            'total_work_cost'   => $total_cost,
            'added_by'          => Auth::user()->id
        ]);

        if($job_work->save()){
           // return back()->with('success_msg','تمت إضافة العمل بنجاح');
            return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   => __('vms::vehicle.Record has been added successfully'),

            ],200);
        }else{
           // return back()->withErrors(['error_msg'=>'فشلت عملية إضافة العمل']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => __('vms::vehicle.Adding has been failed'),
                ],500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(VehicleMaintenanceJobOrder $card)
    {
        if(!Auth::user()->hasPermission('Job Orders','Delete')){
            abort(403);
        }
        if($card->is_closed){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  'Cannot delete a closed Job Order',
            ],500);
        }else{
            $storeIssues         = $card->issues()->with(['storeItem','issued_for','user'])->latest()->get();
            $maintenanceServices = $card->externalMaintenanceServices()->with(['purchaseInvoiceService.invoice.supplier','purchaseInvoiceService.unit','is_for','user'])->latest()->get();
            if(count($storeIssues) || count($maintenanceServices)){
                //return back()->withErrors(['error_msg'=>'Cannot delete Job Order with issues or services']);
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'message'   =>  'Cannot delete Job Order with issues or services',
                ],500);
            }else{
                if($card->delete()){
                    //return back()->with('success_msg','تمت عملية حذف أمر العمل بنجاح');
                     return response()->json([
                     'success'   => true,
                     'status'    => 200,
                     'message'   => __('vms::vehicle.Record has been deleted successfully'),
                 ],200);
                }else{
                    //return back()->withErrors(['error_msg'=>'فشلت عملية حذف أمر العمل']);
                    return response()->json([
                        'success'   => false,
                        'status'    => 500,
                        'message'   =>  __('vms::vehicle.The deletion has been failed'),
                    ],500);
                }
            }
        }
    }

    public function deleteJobWork(JobOrderWork $work)
    {
        if(!Auth::user()->hasPermission('Job Orders','Update')){
            abort(403);
        }
        if($work->type == "vehicleJO"){
            $jobOrder = VehicleMaintenanceJobOrder::findOrFail($work->type_id);
            if($jobOrder->is_closed){
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'message'   =>  'Cannot delete work item from a closed Job Order',
                ],500);
            }else{
                if($work->delete()){
                    return response()->json([
                        'success'   => true,
                        'status'    => 200,
                        'message'   =>  'Work item has been deleted successfully',
                    ],200);
                }else{
                    return response()->json([
                        'success'   => false,
                        'status'    => 500,
                        'message'   =>  'Failed to delete work item',
                    ],500);
                }
            }
        }
    }

    public function closeJobOrder(Request $request, VehicleMaintenanceJobOrder $card)
    {
        if(!Auth::user()->hasPermission('Job Orders','Create')){
            abort(403);
        }
        $request->validate([
            'job_order_problem'         => 'string|nullable',
            'inspection_before_work'    => 'string|nullable',
            'work_performed'            => 'string|nullable',
            'inspection_after_work'     => 'string|nullable',
        ]);

        if(!$card->job_order_problem || !$card->inspection_before_work || !$card->work_performed || !$card->inspection_after_work || $card->is_closed){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  __('Please fill all job information and make sure job order is not closed'),
            ],500);
        }

        $total_cost = doubleval($card->issues()->sum('total_price'))+doubleval($card->works()->sum('total_work_cost')) + doubleval($card->externalMaintenanceServices()->sum('total_price'));
        if ($total_cost <= 0){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  __('Please enter all issued material, maintenance services and human work performed'),
            ],500);
        }
        $card->total_amount = $total_cost;
        $card->is_closed    = true;
        $card->closed_at    = date('Y-m-d H:i:s');
        $card->closed_by    = Auth::user()->id;

        if($card->save()){
            return response()->json([
                'success'   => true,
                'status'    => 200,
                'message'   =>  __('Job order has been closed successfully'),
            ],200);
        }else{
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  __('Failed to close job order'),
            ],500);
        }
    }

    public function downloadJobOrderAttachment(VehicleMaintenanceJobOrder $card)
    {
        if(!Auth::user()->hasPermission('Job Orders','Read')){
            abort(403);
        }
        return Storage::download($card->job_order_attachment);
    }

    public function uploadJobOrderAttachment(Request $request, VehicleMaintenanceJobOrder $card){
        if(!Auth::user()->hasPermission('Job Orders','Update')){
            abort(403);
        }
        $request->validate([
            'job_order_attachment' => 'required|file|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480'
        ]);

        if($card->job_order_attachment){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  __('تم رفع المرفق سابقا'),
            ],500);
        }

        $filePath = $request->file('job_order_attachment')->store('public/vehicle_job_orders');
        if(!$filePath){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  __('فشلت عملية رفع الملف المرفق'),
            ],500);
        }

        $card->job_order_attachment = $filePath;
        if($card->save()){
            return response()->json([
                'success'   => true,
                'status'    => 200,
                'message'   =>  __('تمت عملية إرفاق الملف بنجاح'),
            ],200);
        }else{
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  __('فشلت عملية إضافة المرفق'),
            ],500);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function printJobOrder(Request $request, VehicleMaintenanceJobOrder $card)
    {
        if(!Auth::user()->hasPermission('Job Orders','Read')){
            abort(403);
        }
        $reportTitle = 'أمر العمل';
        $storeName   = 'مستودع الورشة';
        $reportTitle_en = 'Job Order';
        $storeName_en   = 'Workshop Store';
        $storeIssues         = $card->issues()->with(['storeItem','issued_for','user'])->latest()->get();
        $card->load(['vehicle.vehicleType','vehicle.vehicleModel','vehicle.serviceLocation','driver','user','works.user','works.employee']);
        $maintenanceServices = $card->externalMaintenanceServices()->with(['purchaseInvoiceService.invoice.supplier','purchaseInvoiceService.unit','is_for','user'])->latest()->get();

        $works = $card->works()->with(['employee','user'])->get();
        $total_cost = doubleval($card->issues()->sum('total_price'))+doubleval($card->works()->sum('total_work_cost')) + doubleval($card->externalMaintenanceServices()->sum('total_price'));
        return view('vms::JobOrders.print', compact(['reportTitle','storeName','reportTitle_en','storeName_en','card','storeIssues','maintenanceServices','works','total_cost']));
    }
}
