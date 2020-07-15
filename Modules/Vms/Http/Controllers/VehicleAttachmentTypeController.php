<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\VehicleAttachmentType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class VehicleAttachmentTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Attachment Types','Read') && !Auth::user()->hasPermission('Attachment Types','Create')){
            abort(403);
        }
        $vehicleAttachmentTypes  = VehicleAttachmentType::all();
        $pageTitle  = 'أنواع ملحقات المركبات';
        return view('vms::vAttachmentTypes.index',compact(['pageTitle','vehicleAttachmentTypes']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Attachment Types','Create')){
            abort(403);
        }
        $request->validate([
            'attachment_type_ar'      =>'required|unique:vehicle_attachment_types|max:190',
            'attachment_type_en'      =>'required|unique:vehicle_attachment_types|max:190'
        ]);

        $vAttachmentType = new VehicleAttachmentType([
            'attachment_type_ar'   =>$request->attachment_type_ar,
            'attachment_type_en'   =>$request->attachment_type_en,
            'added_by'      =>Auth::user()->id
        ]);

        if($vAttachmentType->save()){
            return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
        }
    }
    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(VehicleAttachmentType $vehicleAttachmentType)
    {
        if(!Auth::user()->hasPermission('Attachment Types','Update')){
            abort(403);
        }
        $pageTitle = 'تعديل ملحق المركبة';
        return view('vms::vAttachmentTypes.edit',compact(['pageTitle','vehicleAttachmentType']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, VehicleAttachmentType $vehicleAttachmentType)
    {
        if(!Auth::user()->hasPermission('Attachment Types','Update')){
            abort(403);
        }
        $request->validate([
            'attachment_type_ar' => [
                'required',
                'max:190',
                Rule::unique('vehicle_attachment_types')->ignore($vehicleAttachmentType->id),
            ],
            'attachment_type_en' => [
                'required',
                'max:190',
                Rule::unique('vehicle_attachment_types')->ignore($vehicleAttachmentType->id),
            ]
        ]);
        $vehicleAttachmentType->attachment_type_ar = $request->attachment_type_ar;
        $vehicleAttachmentType->attachment_type_en = $request->attachment_type_en;


        if($vehicleAttachmentType->save()){
            return redirect(config('app.url').'/vms/VehicleAttachmentTypes')->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(VehicleAttachmentType $vehicleAttachmentType)
    {
        if(!Auth::user()->hasPermission('Attachment Types','Delete')){
            abort(403);
        }
        if($vehicleAttachmentType->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
