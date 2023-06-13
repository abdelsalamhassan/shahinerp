<?php

namespace Modules\Vms\Http\Controllers;

use function compact;
use function date;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleDriver;
use Modules\Vms\Entities\Authorization;
use Illuminate\Support\Facades\Auth;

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
        $authorizations = Authorization::with(['vehicle','driver','user'])->get();
        $pageTitle              = 'التفاويض على المركبات';
        $lang      = app()->getLocale();
        return view('vms::vAuthorizations.index',compact(['pageTitle','vehicles','drivers','authorizations' , 'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Authorizations','Create')){
            abort(403);
        }
        $request->validate([
            'vehicle_id'        => 'required|integer|exists:vehicles,id',
            'driver_id'         => 'required|integer|exists:vehicle_drivers,id',
            'start_date'        => 'required|date|before:end_date',
            'end_date'          => 'required|date|required_with:start_date|after:start_date',
            'is_international'  => 'boolean',
            'notes'             => 'string|nullable'
        ]);

        $valid_auth_exists = Authorization::where('vehicle_id','=',$request->vehicle_id)
            ->where('driver_id','=',$request->driver_id)
            ->where('start_date','<=',date('Y-m-d'))
            ->where('end_date','>=',date('Y-m-d'))
            ->where('is_cancelled','=',false)->orderBy('end_date','desc')->limit(1)->get();
        if(count($valid_auth_exists)){
            return back()->withErrors(['error_msg'=>'يوجد تفويض فعال للسائق على نفس المركبة'])->withInput($request->input());
        }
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
            return back()->with('success_msg','تمت عملية إضافة التفويض بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية إضافة التفويض'])->withInput($request->input());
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
        $vehicles   = Vehicle::where('is_external_vehicle','=',false)->where('vehicle_ownership_status_id','!=',3)->latest()->get();
        $drivers    = VehicleDriver::all();
        $pageTitle  = 'تعديل بيانات التفويض';
        $authorization->load(['vehicle','driver','user']);
        return view('vms::vAuthorizations.edit',compact(['vehicles','drivers','authorization','pageTitle']));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, Authorization $authorization)
    {
        if(!Auth::user()->hasPermission('Authorizations','Update')){
            abort(403);
        }
        $request->validate([
            'vehicle_id'        => 'required|integer|exists:vehicles,id',
            'driver_id'         => 'required|integer|exists:vehicle_drivers,id',
            'start_date'        => 'required|date|before:end_date',
            'end_date'          => 'required|date|required_with:start_date|after:start_date',
            'is_international'  => 'boolean',
            'notes'             => 'string|nullable'
        ]);

        $valid_auth_exists = Authorization::where('id','!=',$authorization->id)
            ->where('vehicle_id','=',$request->vehicle_id)
            ->where('driver_id','=',$request->driver_id)
            ->where('start_date','<=',date('Y-m-d'))
            ->where('end_date','>=',date('Y-m-d'))
            ->where('is_cancelled','=',false)->orderBy('end_date','desc')->limit(1)->get();
        if(count($valid_auth_exists)){
            return back()->withErrors(['error_msg'=>'يوجد تفويض فعال للسائق على نفس المركبة'])->withInput($request->input());
        }

        $authorization->vehicle_id          = $request->vehicle_id;
        $authorization->driver_id           = $request->driver_id;
        $authorization->start_date          = $request->start_date;
        $authorization->end_date            = $request->end_date;
        $authorization->is_international    = $request->is_international;
        $authorization->notes               = $request->notes;

        if($authorization->save()){
            return redirect(url('/vms/Authorizations'))->with('success_msg','تمت عملية تعديل التفويض بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية تعديل التفويض'])->withInput($request->input());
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
            return redirect(url('/vms/Authorizations'))->with('success_msg','تمت عملية إلغاء التفويض بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية إلغاء التفويض'])->withInput($request->input());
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
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}