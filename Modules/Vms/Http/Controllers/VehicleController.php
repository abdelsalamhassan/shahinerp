<?php

namespace Modules\Vms\Http\Controllers;

use function date;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use function is_null;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleClassification;
use Modules\Vms\Entities\VehicleType;
use Modules\Vms\Entities\VehicleTrademark;
use Modules\Vms\Entities\VehicleModel;
use Modules\Vms\Entities\VehicleColor;
use Modules\Vms\Entities\VehicleServiceLocation;
use Modules\Vms\Entities\VehicleAttachmentType;
use Modules\Vms\Entities\VehicleAttachment;
use Modules\Vms\Entities\VehicleKeyType;
use Modules\Vms\Entities\VehicleKey;
use Modules\Vms\Entities\VehicleAccessoryType;
use Modules\Vms\Entities\VehicleAccessory;
use Modules\Vms\Entities\VehicleDriver;
use Modules\Vms\Entities\VehicleOwnershipStatus;
use Modules\Vms\Entities\VehicleOwner;
use Modules\Vms\Entities\VehicleInsurancePolicy;
use Modules\Vms\Entities\VehicleInsuranceCompany;
use Modules\Vms\Entities\VehiclePreviousDriver;
use Modules\Vms\Entities\VehicleStatus;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $vehicles                   = Vehicle::all();
        $vehicleClassifications     = VehicleClassification::all();
        $vehicleTypes               = VehicleType::all();
        $vehicleTrademarks          = VehicleTrademark::all();
        $firstVehicleTrademark      = $vehicleTrademarks->first();
        $vehicleModels              = (is_null($firstVehicleTrademark))?[]:$firstVehicleTrademark->models;//VehicleModel::all();
        $vehicleColors              = VehicleColor::orderBy('vehicle_color_hex','asc')->get();
        $vehicleDrivers             = VehicleDriver::all();
        $vehicleOwners              = VehicleOwner::all();
        $vehicleInsurancePolicies   = VehicleInsurancePolicy::with('insuranceCompany')->orderBy('expiry_date','desc')->get();
//        $vehicleInsuranceCompanies  = VehicleInsuranceCompany::all();
        $vehicleStatuses            = VehicleStatus::all();
        $vehicleServiceLocations    = VehicleServiceLocation::all();
        $vehicleAttachmentTypes     = VehicleAttachmentType::all();
        $vehicleKeyTypes            = VehicleKeyType::all();
        $vehicleAccessoryTypes      = VehicleAccessoryType::all();
        $vehicleOwnershipStatuses   = VehicleOwnershipStatus::all();

        $pageTitle  = 'المركبات';
        return view('vms::vehicles.index',compact([
            'pageTitle','vehicles','vehicleClassifications','vehicleTypes','vehicleTrademarks','vehicleModels','vehicleColors','vehicleDrivers','vehicleOwners',
            'vehicleInsurancePolicies','vehicleStatuses','vehicleServiceLocations','vehicleAttachmentTypes','vehicleKeyTypes','vehicleAccessoryTypes',
            'vehicleOwnershipStatuses'
        ]));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'vehicle_type_id' => 'required|integer|exists:vehicle_types,id',
            'vehicle_trademark_id' => 'required|integer|exists:vehicle_trademarks,id',
            'vehicle_model_id' => 'required|integer|exists:vehicle_models,id',
            'vehicle_color_id' => 'required|integer|exists:vehicle_colors,id',
            'vehicle_manufacturing_year' => 'required|integer|between:1950,'.date(Y),
            'vehicle_status_id' => 'required|integer|exists:vehicle_statuses,id',
            'vehicle_plate_char_en' => 'required|sting|exists:vehicle_classifications,id',
            'vehicle_plate_no_en' => 'required|integer|exists:vehicle_classifications,id',
            'vehicle_classification_id' => 'required|integer|exists:vehicle_classifications,id',
            'vehicle_classification_id' => 'required|integer|exists:vehicle_classifications,id',
            'vehicle_classification_id' => 'required|integer|exists:vehicle_classifications,id',
            'vehicle_classification_id' => 'required|integer|exists:vehicle_classifications,id',
            'vehicle_classification_id' => 'required|integer|exists:vehicle_classifications,id',
            'vehicle_classification_id' => 'required|integer|exists:vehicle_classifications,id',
            'vehicle_classification_id' => 'required|integer|exists:vehicle_classifications,id',
            'vehicle_classification_id' => 'required|integer|exists:vehicle_classifications,id',
            'vehicle_classification_id' => 'required|integer|exists:vehicle_classifications,id',
            'vehicle_classification_id' => 'required|integer|exists:vehicle_classifications,id',
            'vehicle_classification_id' => 'required|integer|exists:vehicle_classifications,id',
            'vehicle_classification_id' => 'required|integer|exists:vehicle_classifications,id',
            'vehicle_classification_id' => 'required|integer|exists:vehicle_classifications,id',
            'vehicle_classification_id' => 'required|integer|exists:vehicle_classifications,id',
            'vehicle_classification_id' => 'required|integer|exists:vehicle_classifications,id',
            'vehicle_color_ar'      =>'required|unique:vehicle_colors|max:255',
            'vehicle_color_en'      =>'required|unique:vehicle_colors|max:255',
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
     * Show the specified resource.
     * @return Response
     */
    /*public function show()
    {
        return view('vms::show');
    }*/

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    /*public function edit(VehicleColor $vehicleColor)
    {
        $pageTitle = 'تعديل لون مركبة';
        return view('vms::vColors.edit',compact(['pageTitle','vehicleColor']));
    }*/

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    /*public function update(Request $request, VehicleColor $vehicleColor)
    {
        $request->validate([
            'vehicle_color_ar' => [
                'required',
                'max:255',
                Rule::unique('vehicle_colors')->ignore($vehicleColor->id),
            ],
            'vehicle_color_en' => [
                'required',
                'max:255',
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
            return redirect('vms/VehicleColors')->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }*/

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    /*public function destroy(VehicleColor $vehicleColor)
    {
        if($vehicleColor->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }*/

    public function getVehicleTrademarkModels(Request $request){
        if($request->ajax()){
            $status     = 0;
            $message    = '';

            $validator = Validator::make($request->all(), [
                'trademark_id' => 'required|integer|exists:vehicle_trademarks,id'
            ]);
            if($validator->fails()){
                $message    = 'Invalid Input Data';
                $errors     = $validator->errors();
                return response()->json(compact(['status','message','errors']));
            }

            $vehicleTrademark   = VehicleTrademark::findOrFail($request->trademark_id);
            $models = $vehicleTrademark->models;
            if(count($models)){
                $status  = 1;
                $message = 'Data has been retrieved successfully';
            }else{
                $message = 'Data has not been found';
            }
            return response()->json(compact(['status','message','models']));
        }else{
            abort(404);
        }
    }
}
