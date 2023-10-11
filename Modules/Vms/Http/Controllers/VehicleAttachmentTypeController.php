<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\VehicleAttachment;
use Modules\Vms\Entities\VehicleAttachmentType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Modules\Vms\Http\Requests\VehicleAttachmentTypesRequest;
use Yajra\DataTables\Facades\DataTables;

class VehicleAttachmentTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Attachment Types','Read') && !Auth::user()->hasPermission('Attachment Types','Create')){
            abort(403);
        }
        $vehicleAttachmentTypes  = VehicleAttachmentType::with('user');
        $pageTitle  = __('vms::vehicle.Vehicles Attachments Types');
        $lang      = app()->getLocale();

        if(request()->ajax()){
            return DataTables::of($vehicleAttachmentTypes)
                ->addColumn('tbl_options' , function ($vehicleAttachmentType){
                    $attachments = VehicleAttachment::where('attachment_type_id', $vehicleAttachmentType->id)->get();
                    return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_vehicleAttachmentTypes_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.
                        (!count($attachments)?'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="'.route('VehicleAttachmentTypes.delete',['id' =>  $vehicleAttachmentType->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteVehicleAttachmentTypes">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>':'')
                        ;
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('vms::vAttachmentTypes.index',compact(['pageTitle','vehicleAttachmentTypes' , 'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(VehicleAttachmentTypesRequest $request)
    {
        if(!Auth::user()->hasPermission('Attachment Types','Create')){
            abort(403);
        }
        // $request->validate([
        //     'attachment_type_ar'      =>'required|unique:vehicle_attachment_types|max:190',
        //     'attachment_type_en'      =>'required|unique:vehicle_attachment_types|max:190'
        // ]);
        try{
            $vAttachmentType = new VehicleAttachmentType([
                'attachment_type_ar'   =>$request->attachment_type_ar,
                'attachment_type_en'   =>$request->attachment_type_en,
                'added_by'      =>Auth::user()->id
            ]);

        if($vAttachmentType->save()){
           // return back()->with('success_msg','تمت عملية الإضافة بنجاح');
           return response()->json([
            'success'   => true,
            'status'    => 200,
            'errors'    => [],
            'message'   => __('vms::vehicle.Record has been added successfully'),
        ],200);
        }else{
            //return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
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

    }
    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(Request $request)
    {
        if(!Auth::user()->hasPermission('Attachment Types','Update')){
            abort(403);
        }
        $vehicleAttachmentType = VehicleAttachmentType::find($request->id);
        if(!$vehicleAttachmentType){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   =>  __('vms::vehicle.This Record Not Found'),
            ],404);
        }
       // $pageTitle = 'تعديل ملحق المركبة';
        //return view('vms::vAttachmentTypes.edit',compact(['pageTitle','vehicleAttachmentType']));
        return response()->json($vehicleAttachmentType);
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(VehicleAttachmentTypesRequest $request)
    {
        if(!Auth::user()->hasPermission('Attachment Types','Update')){
            abort(403);
        }
        // $request->validate([
        //     'attachment_type_ar' => [
        //         'required',
        //         'max:190',
        //         Rule::unique('vehicle_attachment_types')->ignore($vehicleAttachmentType->id),
        //     ],
        //     'attachment_type_en' => [
        //         'required',
        //         'max:190',
        //         Rule::unique('vehicle_attachment_types')->ignore($vehicleAttachmentType->id),
        //     ]
        // ]);
        $vehicleAttachmentType = VehicleAttachmentType::find($request->id);
        if(!$vehicleAttachmentType){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   =>  __('vms::vehicle.This Record Not Found'),
            ],404);
        }
        $vehicleAttachmentType->attachment_type_ar = $request->attachment_type_ar;
        $vehicleAttachmentType->attachment_type_en = $request->attachment_type_en;
        $vehicleAttachmentType->updated_by         = Auth::id();
        try{
            if($vehicleAttachmentType->save()){
                //return redirect(url('/vms/VehicleAttachmentTypes'))->with('success_msg','تمت عملية التعديل بنجاح');
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>__('vms::vehicle.Record has been updated successfully'),
                ],200);
            }else{
                //return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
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

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(Request $request)
    {
        if(!Auth::user()->hasPermission('Attachment Types','Delete')){
            abort(403);
        }
        $vehicleAttachmentType = VehicleAttachmentType::find($request->id);
        $attachments = VehicleAttachment::where('attachment_type_id', $request->id)->get();
//        dd($attachments);
        if (count($attachments))
        {
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   =>  __('Can not delete used attachment type'),
            ],404);
        }
        if(!$vehicleAttachmentType){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   =>  __('vms::vehicle.This Record Not Found'),
            ],404);
        }
        try{
            if($vehicleAttachmentType->delete()){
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
                    'message'   =>  __('vms::vehicle.The deletion has been failed'),
                ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  __('vms::vehicle.The deletion has been failed'),
            ],500);
        }

    }
}
