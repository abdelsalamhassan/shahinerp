<?php

namespace Modules\Vms\Http\Controllers;

use function compact;
use function date;
use function PHPUnit\Framework\returnSelf;

use Doctrine\ORM\Query\AST\Join;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleDriver;
use Modules\Vms\Entities\Authorization;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Modules\Vms\Http\Requests\AuthorizationRequest;
use Yajra\DataTables\Facades\DataTables;

class AuthorizationController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Authorizations','Read') && !Auth::user()->hasPermission('Authorizations','Create')){
            abort(403);
        }
        $vehicles       = Vehicle::where('is_external_vehicle','=',false)->where('vehicle_ownership_status_id','!=',3)->latest()->get();
        $drivers        = VehicleDriver::all();
        $authorizations = Authorization::Join('vehicles','vehicles.id','=','authorizations.vehicle_id')->with(['vehicle','driver','user'])->
        select('authorizations.*');
        $pageTitle              = __('vms::vehicle.Vehicle Authorizations');
        $lang      = app()->getLocale();
        if(request()->ajax()){
            return DataTables::of($authorizations)
            ->filterColumn('vehicle_plate', function($query, $keyword) {
                $query->whereHas('vehicle',function($qq)use($keyword){
                    $qq->where('vehicle_plate_char_ar','Like',"%$keyword%")
                    ->orWhere('vehicle_plate_no_ar','Like',"%$keyword%")
                    ->orWhere('vehicle_plate_char_en','Like',"%$keyword%")
                    ->orWhere('vehicle_plate_no_en','Like',"%$keyword%");
                });
            })
            ->orderColumn('vehicle_plate', function ($query, $order) {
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
            ->addColumn('tbl_options' , function ($authorization){
                    return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_auth_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.
                              ((date('Y-m-d') <= $authorization->end_date && !$authorization->is_cancelled)?
                              '<a class="btn_canthel_auth" href="'.route('Authorizations.cancel',['authorization' =>  $authorization->id]).'">
                              <button class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                  <i class="fa fa-ban"></i>
                              </button>
                             </a>':'').
                              
                            '<form class="inline-block frm_del_vClassification"   method="post"
                                  action="'.route('Authorizations.delete',['authorization' =>  $authorization->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteAuthorization">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>';
                        
                })
                
            ->editColumn('is_international' , function($authorization){
                return ($authorization->is_international)?'<span class="label label-success font-15 bold">'.__('vms::vehicle.International').'</span>
                ':'<span class="label label-success font-15 bold">'.__('vms::vehicle.Local').'</span>';
                 })

                     
            ->editColumn('is_cancelled' , function($authorization){
                    if($authorization->is_cancelled){
                      return '<span class="label label-danger font-15 bold">'.__('vms::vehicle.Canceled').'</span>' ;
                    }else if(date('Y-m-d') >= $authorization->start_date && date('Y-m-d') <= $authorization->end_date){
                        return '<span class="label label-success font-15 bold">'.__('vms::vehicle.Active').'</span>';
                    }else if(date('Y-m-d') >= $authorization->end_date){
                        return '<span class="label label-default font-15 bold">'.__('vms::vehicle.Expired').'</span>';
                    }else{
                        return '<span class="label label-warning font-15 bold">'.__('vms::vehicle.Does not Exixt').' </span>';
                    }
                })
            ->rawColumns(['tbl_options' , 'is_international' , 'is_cancelled'])
            ->addIndexColumn()
            ->make(true);
        }
        return view('vms::vAuthorizations.index',compact(['pageTitle','vehicles','drivers','authorizations' , 'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(AuthorizationRequest $request)
    {
        if(!Auth::user()->hasPermission('Authorizations','Create')){
            abort(403);
        }
        // $request->validate([
        //     'vehicle_id'        => 'required|integer|exists:vehicles,id',
        //     'driver_id'         => 'required|integer|exists:vehicle_drivers,id',
        //     'start_date'        => 'required|date|before:end_date',
        //     'end_date'          => 'required|date|required_with:start_date|after:start_date',
        //     'is_international'  => 'boolean',
        //     'notes'             => 'string|nullable'
        // ]);

        $valid_auth_exists = Authorization::where('vehicle_id','=',$request->vehicle_id)
            ->where('driver_id','=',$request->driver_id)
            ->where('start_date','<=',date('Y-m-d'))
            ->where('end_date','>=',date('Y-m-d'))
            ->where('is_cancelled','=',false)->orderBy('end_date','desc')->limit(1)->get();
        if(count($valid_auth_exists)){
           // return back()->withErrors(['error_msg'=>'يوجد تفويض فعال للسائق على نفس المركبة'])->withInput($request->input());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   => 'يوجد تفويض فعال للسائق على نفس المركبة' ,
            ],500);
        }
        try{
            $authorization = new Authorization([
                'driver_id'         =>  $request->driver_id,
                'vehicle_id'        =>  $request->vehicle_id,
                'start_date'        =>  $request->start_date,
                'end_date'          =>  $request->end_date,
                'is_international'  =>  $request->is_international,
                'notes'             =>  $request->notes,
                'added_by'          => Auth::user()->id
            ]);
            if($authorization->save()){
                //return back()->with('success_msg','تمت عملية إضافة التفويض بنجاح');
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('vms::vehicle.Record has been added successfully'),
                ],200);
            }else{
                //return back()->withErrors(['error_msg'=>'فشلت عملية إضافة التفويض'])->withInput($request->input());
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => __('vms::vehicle.Adding has been failed'),
                    ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   => __('vms::vehicle.Adding has been failed'),
            ],500);
        }
        
        //
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(Authorization $authorization)
    {
        if(!Auth::user()->hasPermission('Authorizations','Update')){
            abort(403);
        }
    
        $authorization->load(['vehicle' , 'driver' ,'user']);
    //     $pageTitle  = 'تعديل بيانات التفويض';
    //   return view('vms::vAuthorizations.edit',compact(['vehicles','drivers','authorization','pageTitle']));
       return response()->json($authorization);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(AuthorizationRequest $request, Authorization $authorization)
    {
        if(!Auth::user()->hasPermission('Authorizations','Update')){
            abort(403);
        }
        // $request->validate([
        //     'vehicle_id'        => 'required|integer|exists:vehicles,id',
        //     'driver_id'         => 'required|integer|exists:vehicle_drivers,id',
        //     'start_date'        => 'required|date|before:end_date',
        //     'end_date'          => 'required|date|required_with:start_date|after:start_date',
        //     'is_international'  => 'boolean',
        //     'notes'             => 'string|nullable'
        // ]);

        $valid_auth_exists = Authorization::where('id','!=',$authorization->id)
            ->where('vehicle_id','=',$request->vehicle_id)
            ->where('driver_id','=',$request->driver_id)
            ->where('start_date','<=',date('Y-m-d'))
            ->where('end_date','>=',date('Y-m-d'))
            ->where('is_cancelled','=',false)->orderBy('end_date','desc')->limit(1)->get();
        if(count($valid_auth_exists)){
           // return back()->withErrors(['error_msg'=>'يوجد تفويض فعال للسائق على نفس المركبة'])->withInput($request->input());
           return response()->json([
            'success'   => false,
            'status'    => 500,
            'errors'    => ['فشلت عملية الاضافه'],
            'message'   => 'يوجد تفويض فعال للسائق على نفس المركبة'//__('vms::vehicle.Adding has been failed'),
            ],500);
        }

        $authorization->vehicle_id          = $request->vehicle_id;
        $authorization->driver_id           = $request->driver_id;
        $authorization->start_date          = $request->start_date;
        $authorization->end_date            = $request->end_date;
        $authorization->is_international    = $request->is_international;
        $authorization->notes               = $request->notes;
        $authorization->updated_by          = Auth::id();
        try{
            if($authorization->save()){
                // return redirect(url('/vms/Authorizations'))->with('success_msg','تمت عملية تعديل التفويض بنجاح');
                 return response()->json([
                     'success'   => true,
                     'status'    => 200,
                     'errors'    => [],
                     'message'   =>__('vms::vehicle.Record has been updated successfully'),
                 ],200);
             }else{
                 //return back()->withErrors(['error_msg'=>'فشلت عملية تعديل التفويض'])->withInput($request->input());
                 return response()->json([
                     'success'   => false,
                     'status'    => 500,
                     'errors'    => ['فشلت عملية التعديل'],
                     'message'   => __('vms::vehicle.Updating has been failed'),
                    ],500);
             }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   => __('vms::vehicle.Updating has been failed'),
            ],500);
        }
      
    }

    public function cancel(Request $request, Authorization $authorization)
    {
        if(!Auth::user()->hasPermission('Authorizations','Update')){
            abort(403);
        }
        $authorization->is_cancelled    = 1;
        $authorization->cancelled_by    = Auth::user()->id;
        $authorization->cancelled_at    = date('Y-m-d H:i:s');

        if($authorization->save()){
           // return redirect(url('/vms/Authorizations'))->with('success_msg','تمت عملية إلغاء التفويض بنجاح');
            return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   =>'تمت عملية إلغاء التفويض بنجاح'//__('vms::vehicle.Record has been updated successfully'),
            ],200);
        }else{
            //return back()->withErrors(['error_msg'=>'فشلت عملية إلغاء التفويض'])->withInput($request->input());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   => 'فشلت عملية إلغاء التفويض'//__('vms::vehicle.Updating has been failed'),
            ],500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(Authorization $authorization)
    {
        if(!Auth::user()->hasPermission('Authorizations','Delete')){
            abort(403);
        }
        if($authorization->delete()){
            //return back()->with('success_msg','تمت عملية الحذف بنجاح');
            return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   => __('vms::vehicle.Record has been deleted successfully'),
            ],200);
        }else{
            //return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الحذف'],
                'message'   =>  __('vms::vehicle.The deletion has been failed'),
            ],500);
        }
    }
}