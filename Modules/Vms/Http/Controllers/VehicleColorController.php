<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\VehicleColor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use function substr;

class VehicleColorController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Vehicles Colors','Read') && !Auth::user()->hasPermission('Vehicles Colors','Create')){
            abort(403);
        }
        $vColors        = VehicleColor::orderBy('vehicle_color_hex','asc')->get();
        $pageTitle      = 'الوان المركبات';
        return view('vms::vColors.index',compact(['pageTitle','vColors']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Colors','Create')){
            abort(403);
        }
        $request->validate([
            'vehicle_color_ar'      =>'required|unique:vehicle_colors|max:190',
            'vehicle_color_en'      =>'required|unique:vehicle_colors|max:190',
            'vehicle_color_hex'     => [
                'required',
                'max:7',
                'unique:vehicle_colors',
                function ($attribute, $value, $fail) {
                    $hash_char  = substr($value,0,1);
                    $hex_num    = substr($value,1);
                    if (!($hash_char === '#' && ctype_xdigit($hex_num))) {
                        $fail($attribute.' is not a valid color code.');
                    }
                }
            ]
        ]);

        $vColor = new VehicleColor([
            'vehicle_color_ar'      =>$request->vehicle_color_ar,
            'vehicle_color_en'      =>$request->vehicle_color_en,
            'vehicle_color_hex'      =>$request->vehicle_color_hex,
            'added_by'              =>Auth::user()->id
        ]);

        if($vColor->save()){
            return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(VehicleColor $vehicleColor)
    {
        if(!Auth::user()->hasPermission('Vehicles Colors','Update')){
            abort(403);
        }
        $pageTitle = 'تعديل لون مركبة';
        return view('vms::vColors.edit',compact(['pageTitle','vehicleColor']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, VehicleColor $vehicleColor)
    {
        if(!Auth::user()->hasPermission('Vehicles Colors','Update')){
            abort(403);
        }
        $request->validate([
            'vehicle_color_ar' => [
                'required',
                'max:190',
                Rule::unique('vehicle_colors')->ignore($vehicleColor->id),
            ],
            'vehicle_color_en' => [
                'required',
                'max:190',
                Rule::unique('vehicle_colors')->ignore($vehicleColor->id),
            ],
            'vehicle_color_hex'     => [
                'required',
                'max:7',
                Rule::unique('vehicle_colors')->ignore($vehicleColor->id),
                function ($attribute, $value, $fail) {
                    $hash_char  = substr($value,0,1);
                    $hex_num    = substr($value,1);
                    if (!($hash_char === '#' && ctype_xdigit($hex_num))) {
                        $fail($attribute.' is not a valid color code.');
                    }
                }
            ]
        ]);
        $vehicleColor->vehicle_color_ar = $request->vehicle_color_ar;
        $vehicleColor->vehicle_color_en = $request->vehicle_color_en;
        $vehicleColor->vehicle_color_hex = $request->vehicle_color_hex;


        if($vehicleColor->save()){
            return redirect(config('app.url').'/vms/VehicleColors')->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(VehicleColor $vehicleColor)
    {
        if(!Auth::user()->hasPermission('Vehicles Colors','Delete')){
            abort(403);
        }
        if($vehicleColor->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
