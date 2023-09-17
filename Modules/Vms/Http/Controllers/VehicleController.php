<?php

namespace Modules\Vms\Http\Controllers;

use function array_diff;
use function array_diff_assoc;
use function array_search;
use function array_unique;
use function back;
use Carbon\Carbon;
use function compact;
use function count;
use function date;
use function dd;
use function doubleval;
use Exception;
use function explode;
use function floatval;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use function in_array;
use function intval;
use function is_null;
use Modules\Vms\Entities\PurchaseInvoice;
use Modules\Vms\Entities\PurchaseInvoiceItem;
use Modules\Vms\Entities\StoreItem;
use Modules\Vms\Entities\StoreItemClassification;
use Modules\Vms\Entities\StoreItemEntry;
use Modules\Vms\Entities\StoreItemQuantity;
use Modules\Vms\Entities\StoreItemType;
use Modules\Vms\Entities\StoreItemUnit;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleClassification;
use Modules\Vms\Entities\VehiclesDataFile;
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
use Modules\Vms\Entities\VehicleInsuranceType;
use Modules\Vms\Entities\VehicleStatus;
use Modules\Vms\Entities\VehicleUpdate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Modules\Vms\Http\Requests\ExternalVehicleRequest;
use Modules\Vms\Http\Requests\UpdateExternalVehicleRequest;
use Modules\Vms\Http\Requests\UpdateVehicleRequest;
use Modules\Vms\Http\Requests\VehicleRequest;
use function old;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use function print_r;
use function public_path;
use function round;
use function storage_path;
use function str_split;
use function strlen;
use function strspn;
use function strtotime;
use function strtoupper;
use Maatwebsite\Excel;
use App\Imports\RowsImport;
use Elibyy\TCPDF\Facades\TCPDF as PDF;
use Yajra\DataTables\Facades\DataTables;

use function trim;

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index(Request $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Data','Read') && !Auth::user()->hasPermission('Vehicles Data','Create')){
            abort(403);
        }
        /* $vehicles           = Vehicle::with(['vehicleType.vehicleClassification','vehicleTrademark','vehicleModel','vehicleColor','vehicleDriver','serviceLocation','insurancePolicy','vehicleStatus','vehicleOwner','vehicleOwnershipStatus','user'])
            ->where('is_external_vehicle','=',false)->where('vehicle_status_id','!=',5)->where('vehicle_ownership_status_id','!=',3)->latest()->get();//->leftJoin('vehicle_drivers', 'vehicles.vehicle_driver_id', '=', 'vehicle_drivers.id')->select('*','vehicles.created_at','vehicles.id')
        $soldVehicles       = Vehicle::with(['vehicleType.vehicleClassification','vehicleTrademark','vehicleModel','vehicleColor','vehicleDriver','serviceLocation','insurancePolicy','vehicleStatus','vehicleOwner','vehicleOwnershipStatus','user'])
            ->where('is_external_vehicle','=',false)->where('vehicle_status_id','!=',5)->where('vehicle_ownership_status_id','=',3)->latest()->get();//->leftJoin('vehicle_drivers', 'vehicles.vehicle_driver_id', '=', 'vehicle_drivers.id')->select('*','vehicles.created_at','vehicles.id')
        $externalVehicles   = Vehicle::with(['vehicleType.vehicleClassification','vehicleTrademark','vehicleModel','vehicleColor','vehicleDriver','serviceLocation','insurancePolicy','vehicleStatus','vehicleOwner','vehicleOwnershipStatus','user'])
            ->where('is_external_vehicle','=',true)->latest()->get();//->leftJoin('vehicle_drivers', 'vehicles.vehicle_driver_id', '=', 'vehicle_drivers.id')->select('*','vehicles.created_at','vehicles.id')

        $stolenVehicles     = Vehicle::with(['vehicleType.vehicleClassification','vehicleTrademark','vehicleModel','vehicleColor','vehicleDriver','serviceLocation','insurancePolicy','vehicleStatus','vehicleOwner','vehicleOwnershipStatus','user'])
            ->where('is_external_vehicle','=',false)->where('vehicle_status_id','=',5)->latest()->get();//->leftJoin('vehicle_drivers', 'vehicles.vehicle_driver_id', '=', 'vehicle_drivers.id')->select('*','vehicles.created_at','vehicles.id') */
        /*$vehicles->load(['vehicleDriver'=>function($query){
            $query->whereNotNull('vehicle_driver_id');
        }]);*/
//        dd($vehicles);
        $orderArr = [4,1,2,3,5];
        /* $vehicles = $vehicles->sortBy(function ($vehicle) use ($orderArr) {
            return array_search($vehicle->vehicleType->vehicle_classification_id, $orderArr);
        }); */
        $vehicleClassifications     = VehicleClassification::all();
        $vehicleTypes               = VehicleType::all();
        $vehicleTrademarks          = VehicleTrademark::all();
        $firstVehicleTrademark      = $vehicleTrademarks->first();
        $vehicleModels              = (is_null($firstVehicleTrademark))?[]:$firstVehicleTrademark->models;//VehicleModel::all();
        if(old('vehicle_trademark_id')){
            $vehicleModels = VehicleTrademark::find(old('vehicle_trademark_id'))->models;
        }
        $vehicleColors              = VehicleColor::orderBy('vehicle_color_hex','asc')->get();
        $vehicleDrivers             = VehicleDriver::all();
        $vehicleOwners              = VehicleOwner::all();
        $vehicleInsurancePolicies   = VehicleInsurancePolicy::with('insuranceCompany')->orderBy('expiry_date','desc')->get();
//        $vehicleInsuranceCompanies  = VehicleInsuranceCompany::all();
        $vehicleInsuranceTypes      = VehicleInsuranceType::all();
        $vehicleStatuses            = VehicleStatus::all();
        $vehicleServiceLocations    = VehicleServiceLocation::all();
        $vehicleAttachmentTypes     = VehicleAttachmentType::all();
        $vehicleKeyTypes            = VehicleKeyType::all();
        $vehicleAccessoryTypes      = VehicleAccessoryType::all();
        $vehicleOwnershipStatuses   = VehicleOwnershipStatus::all();
        $vehicles                    =Vehicle::with('user')->latest();
        $pageTitle  = 'المركبات';
        $lang      = app()->getLocale();
        return view('vms::vehicles.index',compact([
            'pageTitle',/* 'vehicles','soldVehicles','externalVehicles', */'vehicleClassifications','vehicleTypes','vehicleTrademarks','vehicleModels','vehicleColors','vehicleDrivers','vehicleOwners',
            'vehicleInsurancePolicies','vehicleInsuranceTypes','vehicleStatuses','vehicleServiceLocations','vehicleAttachmentTypes','vehicleKeyTypes','vehicleAccessoryTypes',
            'vehicleOwnershipStatuses',/* 'stolenVehicles' , */ 'lang'
        ]));
    }

    public function getDataTable(Request $request){        
        if(request()->ajax()){
            if($request->table && $request->table=="vehiclesTable")
            {
                $vehicles           = Vehicle::with(['vehicleType.vehicleClassification','vehicleTrademark','vehicleModel','vehicleColor','vehicleDriver','serviceLocation','insurancePolicy','insurancePolicy.insuranceCompany','vehicleStatus','vehicleOwner','insuranceType','vehicleOwnershipStatus','user'])
                ->where('is_external_vehicle','=',false)->where('vehicle_status_id','!=',5)->where('vehicle_ownership_status_id','!=',3)->latest()->select('vehicles.*');//->leftJoin('vehicle_drivers', 'vehicles.vehicle_driver_id', '=', 'vehicle_drivers.id')->select('*','vehicles.created_at','vehicles.id')
                return DataTables::of($vehicles)
                    ->filterColumn('plate_number', function($query, $keyword) {
                            $query->where('vehicle_plate_char_ar','Like',"%$keyword%")
                            ->orWhere('vehicle_plate_no_ar','Like',"%$keyword%")
                            ->orWhere('vehicle_plate_char_en','Like',"%$keyword%")
                            ->orWhere('vehicle_plate_no_en','Like',"%$keyword%");
                    })
                    ->orderColumn('plate_number', function ($query, $order) {
                        $query->orderBy('vehicles.vehicle_plate_no_en',$order);
                    })
                    ->filterColumn('vehicleOwner.vehicle_owner', function($query, $keyword) {
                        $query->whereHas('vehicleOwner',function($qq)use($keyword){
                            $qq->where('vehicle_owner_name_en','Like',"%$keyword%")
                            ->orWhere('vehicle_owner_name_ar','Like',"%$keyword%")
                            ->orWhere('vehicle_owner_identity','Like',"%$keyword%");
                        });
                    })
                    ->orderColumn('vehicleOwner.vehicle_owner', function ($query, $order) {
                    $query->orderBy('vehicle_owners.vehicle_owner_identity',$order);
                    })
                    ->editColumn('vehicle_type.vehicle_profile_pic' , function($vehicle){
                        if(!is_null($vehicle->vehicleType->vehicle_profile_pic)){
                            return 
                               '<img src="'.url(Storage::url($vehicle->vehicleType->vehicle_profile_pic)).'" class="preview-xs vehicle_profile_img" alt="Vehicle Profile" />';
                        }
                    })
                    ->editColumn('vehicle_color.vehicle_color_hex' , function($vehicle){
                        return '<div class="div_vehicle_color_preview" style="background-color: '.$vehicle->vehicleColor->vehicle_color_hex.'";></div>';
                    })
                    ->editColumn('vehicle_driver.employee_name_ar' , function($vehicle){
                        if(($vehicle->vehicleDriver)){
                            if(app()->getLocale()== 'ar'){
                                return $vehicle->vehicleDriver->employee_name_ar;
                            } else{
                                return $vehicle->vehicleDriver->employee_name_en;
                            }                       
                        }else{
                            return '';
                        }
                    })
                    ->editColumn('vehicle_working_status' , function($vehicle){
                        if($vehicle->vehicle_working_status){
                            return '<i class="fa fa-power-off fa-lg" style="color:green;"></i>';
                        }else{
                            return '<i class="fa fa-power-off fa-lg" style="color:red;"></i>';
                        }
                    })
                    ->editColumn('insurance_policy.insurance_company.vehicle_insurance_company_ar' , function($vehicle){
                        if($vehicle->insurancePolicy){
                            if(app()->getLocale()== 'ar'){
                                return $vehicle->insurancePolicy->insuranceCompany->vehicle_insurance_company_ar;
                            }else{
                                return $vehicle->insurancePolicy->insuranceCompany->vehicle_insurance_company_en;
                            }
                        }else{
                            return '';
                        }
                    })
                    ->editColumn('insurance_type.vehicle_insurance_type_ar' , function($vehicle){
                        if($vehicle->insuranceType){
                            if(app()->getLocale()== 'ar'){
                                return $vehicle->insuranceType->vehicle_insurance_type_ar;
                            }else{
                                return $vehicle->insuranceType->vehicle_insurance_type_en;
                            }
                        }else{
                            return '';
                        }
                       
                    })
                    ->editColumn('service_location.vehicle_service_location_ar' , function($vehicle){
                        if(app()->getLocale() == 'ar'){
                            return $vehicle->serviceLocation->vehicle_service_location_ar;
                        }else{
                            return $vehicle->serviceLocation->vehicle_service_location_en;
                        }
                    })
                    ->editColumn('vehicle_trademark.vehicle_trademark_ar' , function($vehicle){
                        if(app()->getLocale() == 'ar'){
                            return $vehicle->vehicleTrademark->vehicle_trademark_ar;
                        }else{
                            return $vehicle->vehicleTrademark->vehicle_trademark_en;
                        }
                    })
                    ->editColumn('vehicle_model.vehicle_model_ar' , function($vehicle){
                        if(app()->getLocale() == 'ar'){
                            return $vehicle->vehicleModel->vehicle_model_ar;
                        }else{
                            return $vehicle->vehicleModel->vehicle_model_en;
                        }
                    })
                    ->editColumn('vehicle_status.vehicle_status_ar' , function($vehicle){
                        if(app()->getLocale() == 'ar'){
                            return $vehicle->vehicleStatus->vehicle_status_ar;
                        }else{
                            return $vehicle->vehicleStatus->vehicle_status_en;
                        }
                    })
                    ->editColumn('vehicle_ownership_status.vehicle_ownership_status_ar' , function($vehicle){
                        if(app()->getLocale() == 'ar'){
                            return $vehicle->vehicleOwnershipStatus->vehicle_ownership_status_ar;
                        }else{
                            return $vehicle->vehicleOwnershipStatus->vehicle_ownership_status_en;
                        }
                    })
                    ->editColumn('vehicle_type.vehicle_classification.vehicle_classification_ar' , function($vehicle){
                        if(app()->getLocale() == 'ar'){
                            return $vehicle->vehicleType->vehicleClassification->vehicle_classification_ar;
                        }else{
                            return $vehicle->vehicleType->vehicleClassification->vehicle_classification_en;
                        }
                    })
                    ->editColumn('vehicle_type.vehicle_type_ar' , function($vehicle){
                        if(app()->getLocale() == 'ar'){
                            return $vehicle->vehicleType->vehicle_type_ar;
                        }else{
                            return $vehicle->vehicleType->vehicle_type_en;
                        }
                    })
                    ->addColumn('tbl_options' , function($vehicle){
                        $options = '<button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_options_popover">
                                    <i class="ti-more"></i>
                                </button>'
                                .
                                ' <div class="tbl_options_div hidden">'
                                    .'
                                    <a href="'.url('vms/Vehicles/'.$vehicle->id.'/edit').'" class="edit_vehicle_btn">
                                        <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="تعديل بيانات المركبة">
                                           <i class="fa fa-pencil"></i>
                                        </button>
                                    </a>';
                                if(Auth::user()->id != 5){
                                   $options .=
                                        ' <button class="btn_vehicle_attachments btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="مرفقات المركبة" >
                                            <i class="fa fa-folder-open"></i>
                                        </button>
                                        '.
                                        ' 
                                          <button class="btn_vehicle_accessories btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="ملحقات المركبة">
                                            <i class="fa fa-wrench"></i>
                                        </button>'
                                        .
                                        ' <button class="btn_vehicle_keys btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="مفاتيح المركبة">
                                            <i class="fa fa-key"></i>
                                        </button>'
                                        .
                                        ' <form class="inline-block frm_del_vtype" method="post" action="'.url('/vmsVehicles').'/'. $vehicle->id.'">'
                                        .csrf_field()
                                        .method_field('DELETE').
                                        ' <button type="button" class="btn btn-primary btn-icon-anim btn-square btn-xsm frm_del_vtype_submit" data-toggle="tooltip" title="حذف بيانات المركبة">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>'
                                    .'</div>' ;
                                }
                                return $options;
                    })
                    ->rawColumns(['tbl_options' , 'vehicle_type.vehicle_profile_pic' ,'vehicle_color.vehicle_color_hex', 'vehicle_working_status'])
                    ->addIndexColumn()
                    ->make(true);
            }elseif($request->table && $request->table=="soldVehiclesTable"){
                $soldVehicles       = Vehicle::with(['vehicleType.vehicleClassification','vehicleTrademark','vehicleModel','vehicleColor','vehicleDriver','serviceLocation','insuranceType','insurancePolicy','insurancePolicy.insuranceCompany','vehicleStatus','vehicleOwner','vehicleOwnershipStatus','user'])
                          ->where('is_external_vehicle','=',false)->where('vehicle_status_id','!=',5)->where('vehicle_ownership_status_id','=',3)->latest()->select('vehicles.*');
                     return DataTables::of($soldVehicles)
                       ->filterColumn('plate_number', function($query, $keyword) {
                            $query->where('vehicle_plate_char_ar','Like',"%$keyword%")
                            ->orWhere('vehicle_plate_no_ar','Like',"%$keyword%")
                            ->orWhere('vehicle_plate_char_en','Like',"%$keyword%")
                            ->orWhere('vehicle_plate_no_en','Like',"%$keyword%");
                        })
                        ->orderColumn('plate_number', function ($query, $order) {
                            $query->orderBy('vehicles.vehicle_plate_no_en',$order);
                        })
                        ->filterColumn('vehicleOwner.vehicle_owner', function($query, $keyword) {
                            $query->whereHas('vehicleOwner',function($qq)use($keyword){
                                $qq->where('vehicle_owner_name_en','Like',"%$keyword%")
                                ->orWhere('vehicle_owner_name_ar','Like',"%$keyword%")
                                ->orWhere('vehicle_owner_identity','Like',"%$keyword%");
                            });
                        })
                        ->orderColumn('vehicleOwner.vehicle_owner', function ($query, $order) {
                        $query->orderBy('vehicle_owners.vehicle_owner_identity',$order);
                        })
                        ->editColumn('vehicle_type.vehicle_profile_pic' , function($vehicle){
                            if(!is_null($vehicle->vehicleType->vehicle_profile_pic)){
                                return 
                                '<img src="'.url(Storage::url($vehicle->vehicleType->vehicle_profile_pic)).'" class="preview-xs vehicle_profile_img" alt="Vehicle Profile" />';
                            }
                        })
                        ->editColumn('vehicle_color.vehicle_color_hex' , function($vehicle){
                            return '<div class="div_vehicle_color_preview" style="background-color: '.$vehicle->vehicleColor->vehicle_color_hex.'";></div>';
                        })
                        ->editColumn('vehicle_driver.employee_name_ar' , function($vehicle){
                            if(($vehicle->vehicleDriver)){
                                if(app()->getLocale()== 'ar'){
                                    return $vehicle->vehicleDriver->employee_name_ar;
                                } else{
                                    return $vehicle->vehicleDriver->employee_name_en;
                                }                       
                            }else{
                                return '';
                            }
                        })
                        ->editColumn('vehicle_working_status' , function($vehicle){
                            if($vehicle->vehicle_working_status){
                                return '<i class="fa fa-power-off fa-lg" style="color:green;"></i>';
                            }else{
                                return '<i class="fa fa-power-off fa-lg" style="color:red;"></i>';
                            }
                        })
                        ->editColumn('insurance_policy.insurance_company.vehicle_insurance_company_ar' , function($vehicle){
                            if($vehicle->insurancePolicy){
                                if(app()->getLocale()== 'ar'){
                                    return $vehicle->insurancePolicy->insuranceCompany->vehicle_insurance_company_ar;
                                }else{
                                    return $vehicle->insurancePolicy->insuranceCompany->vehicle_insurance_company_en;
                                }
                            }else{
                                return '';
                            }
                        })
                        ->editColumn('insurance_type.vehicle_insurance_type_ar' , function($vehicle){
                            if($vehicle->insuranceType){
                                if(app()->getLocale()== 'ar'){
                                    return $vehicle->insuranceType->vehicle_insurance_type_ar;
                                }else{
                                    return $vehicle->insuranceType->vehicle_insurance_type_en;
                                }
                            }else{
                                return '';
                            }
                        
                        })
                        ->editColumn('service_location.vehicle_service_location_ar' , function($vehicle){
                            if(app()->getLocale() == 'ar'){
                                return $vehicle->serviceLocation->vehicle_service_location_ar;
                            }else{
                                return $vehicle->serviceLocation->vehicle_service_location_en;
                            }
                        })
                        ->editColumn('vehicle_trademark.vehicle_trademark_ar' , function($vehicle){
                            if(app()->getLocale() == 'ar'){
                                return $vehicle->vehicleTrademark->vehicle_trademark_ar;
                            }else{
                                return $vehicle->vehicleTrademark->vehicle_trademark_en;
                            }
                        })
                        ->editColumn('vehicle_model.vehicle_model_ar' , function($vehicle){
                            if(app()->getLocale() == 'ar'){
                                return $vehicle->vehicleModel->vehicle_model_ar;
                            }else{
                                return $vehicle->vehicleModel->vehicle_model_en;
                            }
                        })
                        ->editColumn('vehicle_status.vehicle_status_ar' , function($vehicle){
                            if(app()->getLocale() == 'ar'){
                                return $vehicle->vehicleStatus->vehicle_status_ar;
                            }else{
                                return $vehicle->vehicleStatus->vehicle_status_en;
                            }
                        })
                        ->editColumn('vehicle_ownership_status.vehicle_ownership_status_ar' , function($vehicle){
                            if(app()->getLocale() == 'ar'){
                                return $vehicle->vehicleOwnershipStatus->vehicle_ownership_status_ar;
                            }else{
                                return $vehicle->vehicleOwnershipStatus->vehicle_ownership_status_en;
                            }
                        })
                        ->editColumn('vehicle_type.vehicle_classification.vehicle_classification_ar' , function($vehicle){
                            if(app()->getLocale() == 'ar'){
                                return $vehicle->vehicleType->vehicleClassification->vehicle_classification_ar;
                            }else{
                                return $vehicle->vehicleType->vehicleClassification->vehicle_classification_en;
                            }
                        })
                    ->editColumn('vehicle_type.vehicle_type_ar' , function($vehicle){
                        if(app()->getLocale() == 'ar'){
                            return $vehicle->vehicleType->vehicle_type_ar;
                        }else{
                            return $vehicle->vehicleType->vehicle_type_en;
                        }
                    })
                    ->addColumn('tbl_options' , function($vehicle){
                        $options = '<button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_options_popover">
                        <i class="ti-more"></i>
                    </button>'
                    .
                    ' <div class="tbl_options_div hidden">'
                       .'<input type="hidden" class="hid_vehicle_id_inpt" value='.$vehicle->id.' />
                         '.'
                        <a href="'.url('/vms/Vehicles').'/'.$vehicle->id.'/edit">
                            <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="تعديل بيانات المركبة">
                               <i class="fa fa-pencil"></i>
                            </button>
                        </a>';
                    if(Auth::user()->id != 5){
                       $options .=
                            ' <button class="btn_vehicle_attachments btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="مرفقات المركبة" >
                                <i class="fa fa-folder-open"></i>
                            </button>
                            '.
                            ' 
                              <button class="btn_vehicle_accessories btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="ملحقات المركبة">
                                <i class="fa fa-wrench"></i>
                            </button>'
                            .
                            ' <button class="btn_vehicle_keys btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="مفاتيح المركبة">
                                <i class="fa fa-key"></i>
                            </button>'
                            .
                            ' <form class="inline-block frm_del_vtype" method="post" action="'.url('/vmsVehicles').'/'. $vehicle->id.'">'
                            .csrf_field()
                            .method_field('DELETE').
                            ' <button type="button" class="btn btn-primary btn-icon-anim btn-square btn-xsm frm_del_vtype_submit" data-toggle="tooltip" title="حذف بيانات المركبة">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>'
                        .'</div>' ;
                    }
                    return $options;
                    })
                    ->rawColumns(['tbl_options' , 'vehicle_type.vehicle_profile_pic' ,'vehicle_color.vehicle_color_hex', 'vehicle_working_status'])
                    ->addIndexColumn()
                    ->make(true);
            }elseif($request->table && $request->table=="externalVehiclesTable"){
                $externalVehicles   = Vehicle::with(['vehicleType.vehicleClassification','vehicleTrademark','vehicleModel','vehicleColor','vehicleDriver','serviceLocation','insuranceType','insurancePolicy','insurancePolicy.insuranceCompany','vehicleStatus','vehicleOwner','vehicleOwnershipStatus','user'])
                 ->where('is_external_vehicle','=',true)->latest()->select('vehicles.*');
                return DataTables::of($externalVehicles)
                    ->filterColumn('plate_number', function($query, $keyword) {
                        $query->where('vehicle_plate_char_ar','Like',"%$keyword%")
                        ->orWhere('vehicle_plate_no_ar','Like',"%$keyword%")
                        ->orWhere('vehicle_plate_char_en','Like',"%$keyword%")
                        ->orWhere('vehicle_plate_no_en','Like',"%$keyword%");
                   })
                    ->orderColumn('plate_number', function ($query, $order) {
                        $query->orderBy('vehicles.vehicle_plate_no_en',$order);
                    })
                    ->filterColumn('vehicleOwner.vehicle_owner', function($query, $keyword) {
                        $query->whereHas('vehicleOwner',function($qq)use($keyword){
                            $qq->where('vehicle_owner_name_en','Like',"%$keyword%")
                            ->orWhere('vehicle_owner_name_ar','Like',"%$keyword%")
                            ->orWhere('vehicle_owner_identity','Like',"%$keyword%");
                        });
                    })
                    ->orderColumn('vehicleOwner.vehicle_owner', function ($query, $order) {
                    $query->orderBy('vehicle_owners.vehicle_owner_identity',$order);
                    })
                    ->editColumn('vehicle_type.vehicle_profile_pic' , function($vehicle){
                        if(!is_null($vehicle->vehicleType->vehicle_profile_pic)){
                            return 
                            '<img src="'.url(Storage::url($vehicle->vehicleType->vehicle_profile_pic)).'" class="preview-xs vehicle_profile_img" alt="Vehicle Profile" />';
                        }
                    })
                    ->editColumn('vehicle_color.vehicle_color_hex' , function($vehicle){
                        return '<div class="div_vehicle_color_preview" style="background-color: '.$vehicle->vehicleColor->vehicle_color_hex.'";></div>';
                    })
                    ->editColumn('vehicle_driver.employee_name_ar' , function($vehicle){
                        if(($vehicle->vehicleDriver)){
                            if(app()->getLocale()== 'ar'){
                                return $vehicle->vehicleDriver->employee_name_ar;
                            } else{
                                return $vehicle->vehicleDriver->employee_name_en;
                            }                       
                        }else{
                            return '';
                        }
                    })
                    ->editColumn('vehicle_working_status' , function($vehicle){
                        if($vehicle->vehicle_working_status){
                            return '<i class="fa fa-power-off fa-lg" style="color:green;"></i>';
                        }else{
                            return '<i class="fa fa-power-off fa-lg" style="color:red;"></i>';
                        }
                    })
                    ->editColumn('insurance_policy.insurance_company.vehicle_insurance_company_ar' , function($vehicle){
                        if($vehicle->insurancePolicy){
                            if(app()->getLocale()== 'ar'){
                                return $vehicle->insurancePolicy->insuranceCompany->vehicle_insurance_company_ar;
                            }else{
                                return $vehicle->insurancePolicy->insuranceCompany->vehicle_insurance_company_en;
                            }
                        }else{
                            return '';
                        }
                    })
                    ->editColumn('insurance_type.vehicle_insurance_type_ar' , function($vehicle){
                        if($vehicle->insuranceType){
                            if(app()->getLocale()== 'ar'){
                                return $vehicle->insuranceType->vehicle_insurance_type_ar;
                            }else{
                                return $vehicle->insuranceType->vehicle_insurance_type_en;
                            }
                        }else{
                            return '';
                        }
                    
                    })
                    ->editColumn('service_location.vehicle_service_location_ar' , function($vehicle){
                        if(app()->getLocale() == 'ar'){
                            return $vehicle->serviceLocation->vehicle_service_location_ar;
                        }else{
                            return $vehicle->serviceLocation->vehicle_service_location_en;
                        }
                    })
                    ->editColumn('vehicle_trademark.vehicle_trademark_ar' , function($vehicle){
                        if(app()->getLocale() == 'ar'){
                            return $vehicle->vehicleTrademark->vehicle_trademark_ar;
                        }else{
                            return $vehicle->vehicleTrademark->vehicle_trademark_en;
                        }
                    })
                    ->editColumn('vehicle_model.vehicle_model_ar' , function($vehicle){
                        if(app()->getLocale() == 'ar'){
                            return $vehicle->vehicleModel->vehicle_model_ar;
                        }else{
                            return $vehicle->vehicleModel->vehicle_model_en;
                        }
                    })
                    ->editColumn('vehicle_status.vehicle_status_ar' , function($vehicle){
                        if(app()->getLocale() == 'ar'){
                            return $vehicle->vehicleStatus->vehicle_status_ar;
                        }else{
                            return $vehicle->vehicleStatus->vehicle_status_en;
                        }
                    })
                    ->editColumn('vehicle_ownership_status.vehicle_ownership_status_ar' , function($vehicle){
                        if(app()->getLocale() == 'ar'){
                            return $vehicle->vehicleOwnershipStatus->vehicle_ownership_status_ar;
                        }else{
                            return $vehicle->vehicleOwnershipStatus->vehicle_ownership_status_en;
                        }
                    })
                    ->editColumn('vehicle_type.vehicle_classification.vehicle_classification_ar' , function($vehicle){
                        if(app()->getLocale() == 'ar'){
                            return $vehicle->vehicleType->vehicleClassification->vehicle_classification_ar;
                        }else{
                            return $vehicle->vehicleType->vehicleClassification->vehicle_classification_en;
                        }
                    })
                ->editColumn('vehicle_type.vehicle_type_ar' , function($vehicle){
                    if(app()->getLocale() == 'ar'){
                        return $vehicle->vehicleType->vehicle_type_ar;
                    }else{
                        return $vehicle->vehicleType->vehicle_type_en;
                    }
                })
                ->addColumn('tbl_options' , function($vehicle){
                    $options = '<button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_options_popover">
                                    <i class="ti-more"></i>
                                </button>'
                                .
                                ' <div class="tbl_options_div hidden">'
                                   .'<input type="hidden" class="hid_vehicle_id_inpt" value='.$vehicle->id.' />
                                     '.'
                                    <a href="'.url('/vms/Vehicles').'/'.$vehicle->id.'/edit" class="edit_externalVehicle_btn">
                                        <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="تعديل بيانات المركبة">
                                           <i class="fa fa-pencil"></i>
                                        </button>
                                    </a>';
                                if(Auth::user()->id != 5){
                                   $options .=
                                        ' <button class="btn_vehicle_attachments btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="مرفقات المركبة" >
                                            <i class="fa fa-folder-open"></i>
                                        </button>
                                        '.
                                        ' 
                                          <button class="btn_vehicle_accessories btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="ملحقات المركبة">
                                            <i class="fa fa-wrench"></i>
                                        </button>'
                                        .
                                        ' <button class="btn_vehicle_keys btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="مفاتيح المركبة">
                                            <i class="fa fa-key"></i>
                                        </button>'
                                        .
                                        ' <form class="inline-block frm_del_vtype" method="post" action="'.url('/vmsVehicles').'/'. $vehicle->id.'">'
                                        .csrf_field()
                                        .method_field('DELETE').
                                        ' <button type="button" class="btn btn-primary btn-icon-anim btn-square btn-xsm frm_del_vtype_submit" data-toggle="tooltip" title="حذف بيانات المركبة">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>'
                                    .'</div>' ;
                                }
                                return $options;
                })
                ->rawColumns(['tbl_options' , 'vehicle_type.vehicle_profile_pic' ,'vehicle_color.vehicle_color_hex', 'vehicle_working_status'])
                ->addIndexColumn()
                ->make(true);
           }elseif($request->table && $request->table=="stolenVehiclesTable"){
                $stolenVehicles     = Vehicle::with(['vehicleType.vehicleClassification','vehicleTrademark','vehicleModel','vehicleColor','vehicleDriver','serviceLocation','insurancePolicy','insuranceType','insurancePolicy.insuranceCompany','vehicleStatus','vehicleOwner','vehicleOwnershipStatus','user'])
                 ->where('is_external_vehicle','=',false)->where('vehicle_status_id','=',5)->latest()->select('vehicles.*');
                 return  DataTables::of($stolenVehicles)
                    ->filterColumn('plate_number', function($query, $keyword) {
                        $query->where('vehicle_plate_char_ar','Like',"%$keyword%")
                        ->orWhere('vehicle_plate_no_ar','Like',"%$keyword%")
                        ->orWhere('vehicle_plate_char_en','Like',"%$keyword%")
                        ->orWhere('vehicle_plate_no_en','Like',"%$keyword%");
                   })
                    ->orderColumn('plate_number', function ($query, $order) {
                        $query->orderBy('vehicles.vehicle_plate_no_en',$order);
                    })
                    ->filterColumn('vehicleOwner.vehicle_owner', function($query, $keyword) {
                        $query->whereHas('vehicleOwner',function($qq)use($keyword){
                            $qq->where('vehicle_owner_name_en','Like',"%$keyword%")
                            ->orWhere('vehicle_owner_name_ar','Like',"%$keyword%")
                            ->orWhere('vehicle_owner_identity','Like',"%$keyword%");
                        });
                    })
                    ->orderColumn('vehicleOwner.vehicle_owner', function ($query, $order) {
                    $query->orderBy('vehicle_owners.vehicle_owner_identity',$order);
                    })
                    ->editColumn('vehicle_type.vehicle_profile_pic' , function($vehicle){
                        if(!is_null($vehicle->vehicleType->vehicle_profile_pic)){
                            return 
                            '<img src="'.url(Storage::url($vehicle->vehicleType->vehicle_profile_pic)).'" class="preview-xs vehicle_profile_img" alt="Vehicle Profile" />';
                        }
                    })
                    ->editColumn('vehicle_color.vehicle_color_hex' , function($vehicle){
                        return '<div class="div_vehicle_color_preview" style="background-color: '.$vehicle->vehicleColor->vehicle_color_hex.'";></div>';
                    })
                    ->editColumn('vehicle_driver.employee_name_ar' , function($vehicle){
                        if(($vehicle->vehicleDriver)){
                            if(app()->getLocale()== 'ar'){
                                return $vehicle->vehicleDriver->employee_name_ar;
                            } else{
                                return $vehicle->vehicleDriver->employee_name_en;
                            }                       
                        }else{
                            return '';
                        }
                    })
                    ->editColumn('vehicle_working_status' , function($vehicle){
                        if($vehicle->vehicle_working_status){
                            return '<i class="fa fa-power-off fa-lg" style="color:green;"></i>';
                        }else{
                            return '<i class="fa fa-power-off fa-lg" style="color:red;"></i>';
                        }
                    })
                    ->editColumn('insurance_policy.insurance_company.vehicle_insurance_company_ar' , function($vehicle){
                        if($vehicle->insurancePolicy){
                            if(app()->getLocale()== 'ar'){
                                return $vehicle->insurancePolicy->insuranceCompany->vehicle_insurance_company_ar;
                            }else{
                                return $vehicle->insurancePolicy->insuranceCompany->vehicle_insurance_company_en;
                            }
                        }else{
                            return '';
                        }
                    })
                    ->editColumn('insurance_type.vehicle_insurance_type_ar' , function($vehicle){
                        if($vehicle->insuranceType){
                            if(app()->getLocale()== 'ar'){
                                return $vehicle->insuranceType->vehicle_insurance_type_ar;
                            }else{
                                return $vehicle->insuranceType->vehicle_insurance_type_en;
                            }
                        }else{
                            return '';
                        }
                    
                    })
                    ->editColumn('service_location.vehicle_service_location_ar' , function($vehicle){
                        if(app()->getLocale() == 'ar'){
                            return $vehicle->serviceLocation->vehicle_service_location_ar;
                        }else{
                            return $vehicle->serviceLocation->vehicle_service_location_en;
                        }
                    })
                    ->editColumn('vehicle_trademark.vehicle_trademark_ar' , function($vehicle){
                        if(app()->getLocale() == 'ar'){
                            return $vehicle->vehicleTrademark->vehicle_trademark_ar;
                        }else{
                            return $vehicle->vehicleTrademark->vehicle_trademark_en;
                        }
                    })
                    ->editColumn('vehicle_model.vehicle_model_ar' , function($vehicle){
                        if(app()->getLocale() == 'ar'){
                            return $vehicle->vehicleModel->vehicle_model_ar;
                        }else{
                            return $vehicle->vehicleModel->vehicle_model_en;
                        }
                    })
                    ->editColumn('vehicle_status.vehicle_status_ar' , function($vehicle){
                        if(app()->getLocale() == 'ar'){
                            return $vehicle->vehicleStatus->vehicle_status_ar;
                        }else{
                            return $vehicle->vehicleStatus->vehicle_status_en;
                        }
                    })
                    ->editColumn('vehicle_ownership_status.vehicle_ownership_status_ar' , function($vehicle){
                        if(app()->getLocale() == 'ar'){
                            return $vehicle->vehicleOwnershipStatus->vehicle_ownership_status_ar;
                        }else{
                            return $vehicle->vehicleOwnershipStatus->vehicle_ownership_status_en;
                        }
                    })
                    ->editColumn('vehicle_type.vehicle_classification.vehicle_classification_ar' , function($vehicle){
                        if(app()->getLocale() == 'ar'){
                            return $vehicle->vehicleType->vehicleClassification->vehicle_classification_ar;
                        }else{
                            return $vehicle->vehicleType->vehicleClassification->vehicle_classification_en;
                        }
                    })
                ->editColumn('vehicle_type.vehicle_type_ar' , function($vehicle){
                    if(app()->getLocale() == 'ar'){
                        return $vehicle->vehicleType->vehicle_type_ar;
                    }else{
                        return $vehicle->vehicleType->vehicle_type_en;
                    }
                })
                ->addColumn('tbl_options' , function($vehicle){
                    $options = '<button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_options_popover">
                    <i class="ti-more"></i>
                </button>'
                .
                ' <div class="tbl_options_div hidden">'
                   .'<input type="hidden" class="hid_vehicle_id_inpt" value='.$vehicle->id.' />
                     '.'
                    <a href="'.url('/vms/Vehicles').'/'.$vehicle->id.'/edit">
                        <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="تعديل بيانات المركبة">
                           <i class="fa fa-pencil"></i>
                        </button>
                    </a>';
                if(Auth::user()->id != 5){
                   $options .=
                        ' <button class="btn_vehicle_attachments btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="مرفقات المركبة" >
                            <i class="fa fa-folder-open"></i>
                        </button>
                        '.
                        ' 
                          <button class="btn_vehicle_accessories btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="ملحقات المركبة">
                            <i class="fa fa-wrench"></i>
                        </button>'
                        .
                        ' <button class="btn_vehicle_keys btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="مفاتيح المركبة">
                            <i class="fa fa-key"></i>
                        </button>'
                        .
                        ' <form class="inline-block frm_del_vtype" method="post" action="'.url('/vmsVehicles').'/'. $vehicle->id.'">'
                        .csrf_field()
                        .method_field('DELETE').
                        ' <button type="button" class="btn btn-primary btn-icon-anim btn-square btn-xsm frm_del_vtype_submit" data-toggle="tooltip" title="حذف بيانات المركبة">
                            <i class="fa fa-trash"></i>
                        </button>
                    </form>'
                    .'</div>' ;
                }
                return $options;
                })
                ->rawColumns(['tbl_options' , 'vehicle_type.vehicle_profile_pic' ,'vehicle_color.vehicle_color_hex', 'vehicle_working_status'])
                ->addIndexColumn()
                ->make(true);
           }
        }
        /* $vehicles  = Vehicle::with(['vehicleType.vehicleClassification','vehicleTrademark','vehicleModel','vehicleColor','vehicleDriver','serviceLocation','insurancePolicy','vehicleStatus','vehicleOwner','vehicleOwnershipStatus','user'])
            ->where('is_external_vehicle','=',false)->where('vehicle_status_id','!=',5)->where('vehicle_ownership_status_id','!=',3);
        return DataTables::of($vehicles)
        ->addColumn('tbl_options' , function ($vehicle){
            return'
                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_vehicle_btn" >
                      <i class="fa fa-pencil"></i> </button>
                      '.'
                    <form class="inline-block frm_del_vClassification"   method="post"
                          action="'.route('VehicleDrivers.delete',['id' =>  $vehicle->id]).'" >'
                .csrf_field()
                .method_field('delete').'
                    <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteVehicleDrivers">
                     <i class="fa fa-trash"></i>
                    </button>
                    </form>'
                ;
        })
        ->rawColumns(['tbl_options'])
        ->addIndexColumn()
        ->make(true); */
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(VehicleRequest $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Data','Create')){
            abort(403);
        }
//        $request->validate([
//            'vehicle_type_id'                       => 'required|integer|exists:vehicle_types,id',
//            'vehicle_trademark_id'                  => 'required|integer|exists:vehicle_trademarks,id',
//            'vehicle_model_id'                      => 'required|integer|exists:vehicle_models,id',
//            'vehicle_color_id'                      => 'required|integer|exists:vehicle_colors,id',
//            'vehicle_manufacturing_year'            => 'nullable|integer|between:1970,'.date('Y', strtotime('+1 year')),
//            'vehicle_status_id'                     => 'required|integer|exists:vehicle_statuses,id',
//            'vehicle_plate_char_en'                 => [
//                'required',
//                'string',
//                'alpha',
//                'size:3',
//                function ($attribute, $value, $fail) {
//                    $value  = strtoupper($value);
//
//                    $is_valid_chars = (strlen($value)===strspn($value,"ABJDRSXTEGKLZNHUVMI"));
//                    if (!$is_valid_chars) {
//                        $fail($attribute.' has invalid Alphabets');
//                    }
//                }
//            ],
//            'vehicle_plate_no_en'                   => 'required|integer|gt:0|lt:10000',
//            'vehicle_plate_char_ar'                 => [
//                'required',
//                'string',
//                'required_with:vehicle_plate_char_en',
//                function ($attribute, $value, $fail) {
//                    $en_letters_arr  = ['A','B','J','D','R','S','X','T','E','G','K','L','Z','N','H','U','V','M','I'];
//                    $ar_letters_arr  = ['ا','ب','ح','د','ر','س','ص','ط','ع','ق','ك','ل','م','ن','هـ','و','ى'];
//
//                    $en_letters = strtoupper(request('vehicle_plate_char_en'));
//                    $en_letters_split = str_split($en_letters);
//
//                    $text_ar = '';
//                    for($i=count($en_letters_split)-1;$i>=0;$i--){
//                        $char = $en_letters_split[$i];
//                        $index = array_search($char,$en_letters_arr);
//                        if(false !== $index){
//                            if($index >= 0 && $index < count($ar_letters_arr)){
//                                $ar_key = $ar_letters_arr[$index];
//                                if(strlen($text_ar) ==0){
//                                    $text_ar .= $ar_key;
//                                }else{
//                                    $text_ar .= ' '.$ar_key;
//                                }
//                            }else{
//                                $text_ar = $en_letters;
//                                break;
//                            }
//                        }
//                    }
//                    if($text_ar!==$value) {
//                        $fail($attribute.' Arabic plate alphabits does not match english one');
//                    }
//                }
//            ],
//            'vehicle_plate_no_ar'                   => [
//                'required',
//                'string',
//                'required_with:vehicle_plate_no_en',
//                'min:1',
//                'max:4',
//                function ($attribute, $value, $fail) {
//                    $en_digits_arr   = ['0','1','2','3','4','5','6','7','8','9','10'];
//                    $ar_digits_arr   = ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩','١٠'];
//
//                    $en_letters = request('vehicle_plate_no_en');
//                    $en_letters_split = str_split($en_letters);
//
//                    $text_ar = '';
//                    for($i=0;$i<count($en_letters_split);$i++){
//                        $char = $en_letters_split[$i];
//                        $ar_key = $ar_digits_arr[array_search($char,$en_digits_arr)];
//                        $text_ar .= $ar_key;
//                    }
//                    if($text_ar!==$value) {
//                        $fail($attribute.' Arabic plate number does not match english one');
//                    }
//                }
//            ],
//            'vehicle_GPS_serial'                    => 'string|nullable|max:190',
//            'vehicle_driver_id'                     => 'integer|nullable|exists:vehicle_drivers,id',
//            'vehicle_service_location_id'           => 'required|integer|exists:vehicle_service_locations,id',
//            'vehicle_insurance_policy_id'           => 'integer|nullable|exists:vehicle_insurance_policies,id',
//            'vehicle_insurance_type_id'             => 'required|integer|exists:vehicle_insurance_types,id',
//            'vehicle_working_status'                => 'boolean|nullable',
//            'vehicle_owner_id'                      => 'required|integer|exists:vehicle_owners,id',
//            'vehicle_ownership_status_id'           => 'required|integer|exists:vehicle_ownership_statuses,id',
//            'vehicle_chassis_number'                => 'string|nullable|unique:vehicles|max:190',
//            'vehicle_engine_number'                 => 'string|nullable|unique:vehicles|max:190',
//            'vehicle_gear_number'                   => 'string|nullable|unique:vehicles|max:190',
//            'vehicle_weight'                        => 'integer|nullable|min:1',
//            'vehicle_serial_number'                 => 'string|nullable|digits_between:1,15|unique:vehicles',
//            'vehicle_license_end_date'              => 'date|nullable',
//            'vehicle_periodic_inspection_end_date'  => 'date|nullable',
//            'vehicle_balance_card_start_date'       => 'date|nullable|before:vehicle_balance_card_end_date',
//            'vehicle_balance_card_end_date'         => 'date|nullable|required_with:vehicle_balance_card_start_date|after:vehicle_balance_card_start_date',
//            'vehicle_current_price'                 => 'numeric|nullable|min:1',
//            'vehicle_notes'                         => 'string|nullable'
//        ]);

        $vehicle_plate_exist =  Vehicle::where('vehicle_plate_char_en',$request->vehicle_plate_char_en)
            ->where('vehicle_plate_no_en',$request->vehicle_plate_no_en)->get();
        if(count($vehicle_plate_exist)){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['تمت إضافة هذه المركبة مسبقا'],
                'message'   => __('vms::vehicle.this_vehiclePlate_has_been_added_before'),
            ],500);
        }
        $vehicle = new Vehicle([
            'vehicle_type_id'                       => $request->vehicle_type_id,
            'vehicle_trademark_id'                  => $request->vehicle_trademark_id,
            'vehicle_model_id'                      => $request->vehicle_model_id,
            'vehicle_color_id'                      => $request->vehicle_color_id,
            'vehicle_manufacturing_year'            => $request->vehicle_manufacturing_year,
            'vehicle_plate_char_ar'                 => $request->vehicle_plate_char_ar,
            'vehicle_plate_no_ar'                   => $request->vehicle_plate_no_ar,
            'vehicle_plate_char_en'                 => $request->vehicle_plate_char_en,
            'vehicle_plate_no_en'                   => $request->vehicle_plate_no_en,
            'vehicle_GPS_serial'                    => $request->vehicle_GPS_serial,
            'vehicle_driver_id'                     => $request->vehicle_driver_id,
            'vehicle_service_location_id'           => $request->vehicle_service_location_id,
            'vehicle_insurance_policy_id'           => $request->vehicle_insurance_policy_id,
            'vehicle_insurance_type_id'             => $request->vehicle_insurance_type_id,
            'vehicle_working_status'                => ($request->vehicle_working_status)?true:false,
            'vehicle_status_id'                     => $request->vehicle_status_id,
            'vehicle_owner_id'                      => $request->vehicle_owner_id,
            'vehicle_ownership_status_id'           => $request->vehicle_ownership_status_id,
            'vehicle_chassis_number'                => $request->vehicle_chassis_number,
            'vehicle_engine_number'                 => $request->vehicle_engine_number,
            'vehicle_gear_number'                   => $request->vehicle_gear_number,
            'vehicle_weight'                        => $request->vehicle_weight,
            'vehicle_serial_number'                 => $request->vehicle_serial_number,
            'vehicle_license_end_date'              => $request->vehicle_license_end_date,
            'vehicle_periodic_inspection_end_date'  => $request->vehicle_periodic_inspection_end_date,
            'vehicle_balance_card_start_date'       => $request->vehicle_balance_card_start_date,
            'vehicle_balance_card_end_date'         => $request->vehicle_balance_card_end_date,
            'vehicle_current_price'                 => $request->vehicle_current_price,
            'vehicle_notes'                         => $request->vehicle_notes,
            'vehicle_added_by'                      => Auth::user()->id
        ]);
        if($vehicle->save()){
            return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   => __('vms::vehicle.vehicle_added_successfully'),
            ],200);
//            return back()->with('success_msg','تمت عملية إضافة المركبة بنجاح');
        }else{
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية إضافة المركبة'],
                'message'   => __('vms::vehicle.vehicle_add_failed'),
            ],500);
//            return back()->withErrors(['error_msg'=>'فشلت عملية إضافة المركبة'])->withInput($request->input());
        }
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function storeExternal(ExternalVehicleRequest $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Data','Create')){
            abort(403);
        }
//        $request->validate([
//            'ex_vehicle_type_id'                       => 'required|integer|exists:vehicle_types,id',
//            'ex_vehicle_trademark_id'                  => 'required|integer|exists:vehicle_trademarks,id',
//            'ex_vehicle_model_id'                      => 'required|integer|exists:vehicle_models,id',
//            'ex_vehicle_color_id'                      => 'required|integer|exists:vehicle_colors,id',
////            'ex_vehicle_manufacturing_year'            => 'nullable|integer|between:1970,'.date('Y', strtotime('+1 year')),
////            'ex_vehicle_status_id'                     => 'required|integer|exists:vehicle_statuses,id',
//            'ex_vehicle_plate_char_en'                 => [
//                'required',
//                'string',
//                'alpha',
//                'size:3',
//                function ($attribute, $value, $fail) {
//                    $value  = strtoupper($value);
//
//                    $is_valid_chars = (strlen($value)===strspn($value,"ABJDRSXTEGKLZNHUVMI"));
//                    if (!$is_valid_chars) {
//                        $fail($attribute.' has invalid Alphabets');
//                    }
//                }
//            ],
//            'ex_vehicle_plate_no_en'                   => 'required|integer|gt:0|lt:10000',
//            'ex_vehicle_plate_char_ar'                 => [
//                'required',
//                'string',
//                'required_with:ex_vehicle_plate_char_en',
//                function ($attribute, $value, $fail) {
//                    $en_letters_arr  = ['A','B','J','D','R','S','X','T','E','G','K','L','Z','N','H','U','V','M','I'];
//                    $ar_letters_arr  = ['ا','ب','ح','د','ر','س','ص','ط','ع','ق','ك','ل','م','ن','هـ','و','ى'];
//
//                    $en_letters = strtoupper(request('ex_vehicle_plate_char_en'));
//                    $en_letters_split = str_split($en_letters);
//
//                    $text_ar = '';
//                    for($i=count($en_letters_split)-1;$i>=0;$i--){
//                        $char = $en_letters_split[$i];
//                        $index = array_search($char,$en_letters_arr);
//                        if(false !== $index){
//                            if($index >= 0 && $index < count($ar_letters_arr)){
//                                $ar_key = $ar_letters_arr[$index];
//                                if(strlen($text_ar) ==0){
//                                    $text_ar .= $ar_key;
//                                }else{
//                                    $text_ar .= ' '.$ar_key;
//                                }
//                            }else{
//                                $text_ar = $en_letters;
//                                break;
//                            }
//                        }
//                    }
//                    if($text_ar!==$value) {
//                        $fail($attribute.' Arabic plate alphabits does not match english one');
//                    }
//                }
//            ],
//            'ex_vehicle_plate_no_ar'                   => [
//                'required',
//                'string',
//                'required_with:ex_vehicle_plate_no_en',
//                'min:1',
//                'max:4',
//                function ($attribute, $value, $fail) {
//                    $en_digits_arr   = ['0','1','2','3','4','5','6','7','8','9','10'];
//                    $ar_digits_arr   = ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩','١٠'];
//
//                    $en_letters = request('ex_vehicle_plate_no_en');
//                    $en_letters_split = str_split($en_letters);
//
//                    $text_ar = '';
//                    for($i=0;$i<count($en_letters_split);$i++){
//                        $char = $en_letters_split[$i];
//                        $ar_key = $ar_digits_arr[array_search($char,$en_digits_arr)];
//                        $text_ar .= $ar_key;
//                    }
//                    if($text_ar!==$value) {
//                        $fail($attribute.' Arabic plate number does not match english one');
//                    }
//                }
//            ],
////            'ex_vehicle_GPS_serial'                    => 'string|nullable|max:190',
//            'ex_vehicle_driver_id'                     => 'integer|nullable|exists:vehicle_drivers,id',
////            'ex_vehicle_service_location_id'           => 'required|integer|exists:vehicle_service_locations,id',
////            'ex_vehicle_insurance_policy_id'           => 'integer|nullable|exists:vehicle_insurance_policies,id',
////            'ex_vehicle_insurance_type_id'             => 'required|integer|exists:vehicle_insurance_types,id',
////            'ex_vehicle_working_status'                => 'boolean|nullable',
////            'ex_vehicle_owner_id'                      => 'required|integer|exists:vehicle_owners,id',
////            'ex_vehicle_ownership_status_id'           => 'required|integer|exists:vehicle_ownership_statuses,id',
////            'ex_vehicle_chassis_number'                => 'string|nullable|unique:vehicles|max:190',
////            'ex_vehicle_engine_number'                 => 'string|nullable|unique:vehicles|max:190',
////            'ex_vehicle_gear_number'                   => 'string|nullable|unique:vehicles|max:190',
////            'ex_vehicle_weight'                        => 'integer|nullable|min:1',
////            'vehicle_license_number'                => 'string|nullable|unique:vehicles|max:190',
////            'ex_vehicle_serial_number'                 => 'string|nullable|digits_between:1,15|unique:vehicles',
////            'ex_vehicle_license_end_date'              => 'date|nullable',
////            'ex_vehicle_periodic_inspection_end_date'  => 'date|nullable',
////            'ex_vehicle_balance_card_start_date'       => 'date|nullable|before:vehicle_balance_card_end_date',
////            'ex_vehicle_balance_card_end_date'         => 'date|nullable|required_with:ex_vehicle_balance_card_start_date|after:ex_vehicle_balance_card_start_date',
////            'ex_vehicle_current_price'                 => 'numeric|nullable|min:1',
//            'ex_vehicle_notes'                         => 'string|nullable'
//        ]);

        $vehicle_plate_exist =  Vehicle::where('vehicle_plate_char_en',$request->vehicle_plate_char_en)
            ->where('vehicle_plate_no_en',$request->vehicle_plate_no_en)->get();
        if(count($vehicle_plate_exist)){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['تمت إضافة هذه المركبة الخارجية مسبقا'],
                'message'   => __('vms::vehicle.this_externalVehiclePlate_has_been_added_before'),
            ],500);
        }
        /**/
        /*try{
            DB::beginTransaction();*/
        $vehicle = new Vehicle([
            'vehicle_type_id'                       => $request->ex_vehicle_type_id,
            'vehicle_trademark_id'                  => $request->ex_vehicle_trademark_id,
            'vehicle_model_id'                      => $request->ex_vehicle_model_id,
            'vehicle_color_id'                      => $request->ex_vehicle_color_id,
//          'vehicle_manufacturing_year'            => $request->ex_vehicle_manufacturing_year,
            'vehicle_plate_char_ar'                 => $request->ex_vehicle_plate_char_ar,
            'vehicle_plate_no_ar'                   => $request->ex_vehicle_plate_no_ar,
            'vehicle_plate_char_en'                 => $request->ex_vehicle_plate_char_en,
            'vehicle_plate_no_en'                   => $request->ex_vehicle_plate_no_en,
//            'vehicle_GPS_serial'                    => $request->ex_vehicle_GPS_serial,
            'vehicle_driver_id'                     => $request->ex_vehicle_driver_id,
//            'vehicle_service_location_id'           => $request->ex_vehicle_service_location_id,
//            'vehicle_insurance_policy_id'           => $request->ex_vehicle_insurance_policy_id,
//            'vehicle_insurance_type_id'             => $request->ex_vehicle_insurance_type_id,
            'vehicle_working_status'                => true,
//            'vehicle_status_id'                     => $request->ex_vehicle_status_id,
//            'vehicle_owner_id'                      => $request->ex_vehicle_owner_id,
//            'vehicle_ownership_status_id'           => $request->ex_vehicle_ownership_status_id,
//            'vehicle_chassis_number'                => $request->ex_vehicle_chassis_number,
//            'vehicle_engine_number'                 => $request->ex_vehicle_engine_number,
//            'vehicle_gear_number'                   => $request->ex_vehicle_gear_number,
//            'vehicle_weight'                        => $request->ex_vehicle_weight,
//            'vehicle_license_number'                => $request->vehicle_license_number,
//            'vehicle_serial_number'                 => $request->ex_vehicle_serial_number,
//            'vehicle_license_end_date'              => $request->ex_vehicle_license_end_date,
//            'vehicle_periodic_inspection_end_date'  => $request->ex_vehicle_periodic_inspection_end_date,
//            'vehicle_balance_card_start_date'       => $request->ex_vehicle_balance_card_start_date,
//            'vehicle_balance_card_end_date'         => $request->ex_vehicle_balance_card_end_date,
//            'vehicle_current_price'                 => $request->ex_vehicle_current_price,
            'vehicle_notes'                         => $request->ex_vehicle_notes,
            'is_external_vehicle'                   => true,
            'vehicle_added_by'                      => Auth::user()->id
        ]);
        if($vehicle->save()){
            return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   => __('vms::vehicle.external_vehicle_added_successfully'),
            ],200);
        }else{
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية إضافة المركبة'],
                'message'   => __('vms::vehicle.external_vehicle_add_failed'),
            ],500);
        }
            /*if(!empty($request->vehicle_driver_id)){
                $driver = VehiclePreviousDriver::create([
                    'vehicle_id'=> $vehicle->id,
                    'driver_id' => $request->vehicle_driver_id,
                    'added_by'  => Auth::user()->id
                ]);
            }*/
            /*DB::commit();

            return back()->with('success_msg','تمت عملية إضافة المركبة بنجاح');
        }catch (Exception $e){
            DB::rollBack();
            return back()->withErrors(['error_msg'=>'فشلت عملية إضافة المركبة'])->withInput($request->input());
        }*/
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(Vehicle $vehicle)
    {
        if(!(Auth::user()->hasPermission('Vehicles Data','Update') || Auth::user()->hasPermission('Edit Vehicles Dates','Update'))){
            abort(403);
        }
        $vehicleClassifications     = VehicleClassification::all();
        $vehicleTypes               = VehicleType::all();
        $vehicleTrademarks          = VehicleTrademark::all();
        $vehicleModels              = $vehicle->vehicleModel->tradeMark->models;
        $vehicleColors              = VehicleColor::orderBy('vehicle_color_hex','asc')->get();
        $vehicleDrivers             = VehicleDriver::all();
        $vehicleOwners              = VehicleOwner::all();
        $vehicleInsurancePolicies   = VehicleInsurancePolicy::with('insuranceCompany')->orderBy('expiry_date','desc')->get();
//        $vehicleInsuranceCompanies  = VehicleInsuranceCompany::all();
        $vehicleInsuranceTypes      = VehicleInsuranceType::all();
        $vehicleStatuses            = VehicleStatus::all();
        $vehicleServiceLocations    = VehicleServiceLocation::all();
        $vehicleAttachmentTypes     = VehicleAttachmentType::all();
        $vehicleKeyTypes            = VehicleKeyType::all();
        $vehicleAccessoryTypes      = VehicleAccessoryType::all();
        $vehicleOwnershipStatuses   = VehicleOwnershipStatus::all();
        if($vehicle){
            return response()->json($vehicle);
        }
       // $pageTitle = 'تعديل بيانات مركبة';
        $pageTitle = __('vms::vehicle.editing_vehicle_data');
        return view('vms::vehicles.edit',compact(['pageTitle','vehicle','vehicleTypes','vehicleTrademarks','vehicleModels','vehicleColors','vehicleDrivers','vehicleOwners',
            'vehicleInsurancePolicies','vehicleInsuranceTypes','vehicleStatuses','vehicleServiceLocations','vehicleOwnershipStatuses']));
    }

    public function editExternal(Vehicle $vehicle)
    {
        if(!(Auth::user()->hasPermission('Vehicles Data','Update') || Auth::user()->hasPermission('Edit Vehicles Dates','Update'))){
            abort(403);
        }
        if(!$vehicle->is_external_vehicle){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['عفوا : هذة المركبة ليست مركبة خارجية'],
                'message'   => __('vms::vehicle.this_vehiclePlate_not_external_vehicle'),
            ],500);
        }
        $vehicleClassifications     = VehicleClassification::all();
        $vehicleTypes               = VehicleType::all();
        $vehicleTrademarks          = VehicleTrademark::all();
        $vehicleModels              = $vehicle->vehicleModel->tradeMark->models;
        $vehicleColors              = VehicleColor::orderBy('vehicle_color_hex','asc')->get();
        $vehicleDrivers             = VehicleDriver::all();
//        $vehicleOwners              = VehicleOwner::all();
//        $vehicleInsurancePolicies   = VehicleInsurancePolicy::with('insuranceCompany')->orderBy('expiry_date','desc')->get();
//        $vehicleInsuranceCompanies  = VehicleInsuranceCompany::all();
//        $vehicleInsuranceTypes      = VehicleInsuranceType::all();
//        $vehicleStatuses            = VehicleStatus::all();
//        $vehicleServiceLocations    = VehicleServiceLocation::all();
//        $vehicleAttachmentTypes     = VehicleAttachmentType::all();
//        $vehicleKeyTypes            = VehicleKeyType::all();
//        $vehicleAccessoryTypes      = VehicleAccessoryType::all();
//        $vehicleOwnershipStatuses   = VehicleOwnershipStatus::all();
        $pageTitle = __('vms::vehicle.editing_external_vehicle_data');
        return view('vms::vehicles.editExternal',compact(['pageTitle','vehicle','vehicleTypes','vehicleTrademarks','vehicleModels','vehicleColors','vehicleDrivers']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(UpdateVehicleRequest $request, Vehicle $vehicle)
    {
        if(!(Auth::user()->hasPermission('Vehicles Data','Update') || Auth::user()->hasPermission('Edit Vehicles Dates','Update'))){
            abort(403);
        }

        if(Auth::user()->hasPermission('Vehicles Data','Update')){
//            $request->validate([
//                'vehicle_type_id'                       => 'required|integer|exists:vehicle_types,id',
//                'vehicle_trademark_id'                  => 'required|integer|exists:vehicle_trademarks,id',
//                'vehicle_model_id'                      => 'required|integer|exists:vehicle_models,id',
//                'vehicle_color_id'                      => 'required|integer|exists:vehicle_colors,id',
//                'vehicle_manufacturing_year'            => 'nullable|integer|between:1970,'.date('Y'),
//                'vehicle_status_id'                     => 'required|integer|exists:vehicle_statuses,id',
//                'vehicle_plate_char_en'                 => [
//                    'required',
//                    'string',
//                    'alpha',
//                    'size:3',
//                    function ($attribute, $value, $fail) {
//                        $value  = strtoupper($value);
//
//                        $is_valid_chars = (strlen($value)===strspn($value,"ABJDRSXTEGKLZNHUVMI"));
//                        if (!$is_valid_chars) {
//                            $fail($attribute.' has invalid Alphabets');
//                        }
//                    }
//                ],
//                'vehicle_plate_no_en'                   => 'required|integer|gt:0|lt:10000',
//                'vehicle_plate_char_ar'                 => [
//                    'required',
//                    'string',
//                    'required_with:vehicle_plate_char_en',
//                    function ($attribute, $value, $fail) {
//                        $en_letters_arr  = ['A','B','J','D','R','S','X','T','E','G','K','L','Z','N','H','U','V','M','I'];
//                        $ar_letters_arr  = ['ا','ب','ح','د','ر','س','ص','ط','ع','ق','ك','ل','م','ن','هـ','و','ى'];
//
//                        $en_letters = strtoupper(request('vehicle_plate_char_en'));
//                        $en_letters_split = str_split($en_letters);
//
//                        $text_ar = '';
//                        for($i=count($en_letters_split)-1;$i>=0;$i--){
//                            $char = $en_letters_split[$i];
//                            /* $ar_key = $ar_letters_arr[array_search($char,$en_letters_arr)];
//							 if(strlen($text_ar) ==0){
//								 $text_ar .= $ar_key;
//							 }else{
//								 $text_ar .= ' '.$ar_key;
//							 }*/
//                            $index = array_search($char,$en_letters_arr);
//                            if(false !== $index){
//                                if($index >= 0 && $index < count($ar_letters_arr)){
//                                    $ar_key = $ar_letters_arr[$index];
//                                    if(strlen($text_ar) ==0){
//                                        $text_ar .= $ar_key;
//                                    }else{
//                                        $text_ar .= ' '.$ar_key;
//                                    }
//                                }else{
//                                    $text_ar = $en_letters;
//                                    break;
//                                }
//                            }
//                        }
//                        if($text_ar!==$value) {
//                            $fail($attribute.' Arabic plate alphabits does not match english one');
//                        }
//                    }
//                ],
//                'vehicle_plate_no_ar'                   => [
//                    'required',
//                    'string',
//                    'required_with:vehicle_plate_no_en',
//                    'min:1',
//                    'max:4',
//                    function ($attribute, $value, $fail) {
//                        $en_digits_arr   = ['0','1','2','3','4','5','6','7','8','9','10'];
//                        $ar_digits_arr   = ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩','١٠'];
//
//                        $en_letters = request('vehicle_plate_no_en');
//                        $en_letters_split = str_split($en_letters);
//
//                        $text_ar = '';
//                        for($i=0;$i<count($en_letters_split);$i++){
//                            $char = $en_letters_split[$i];
//                            $ar_key = $ar_digits_arr[array_search($char,$en_digits_arr)];
//                            $text_ar .= $ar_key;
//                        }
//                        if($text_ar!==$value) {
//                            $fail($attribute.' Arabic plate number does not match english one');
//                        }
//                    }
//                ],
//                'vehicle_GPS_serial'                    => 'string|nullable|max:190',
//                'vehicle_driver_id'                     => 'integer|nullable|exists:vehicle_drivers,id',
//                'vehicle_service_location_id'           => 'required|integer|exists:vehicle_service_locations,id',
//                'vehicle_insurance_policy_id'           => 'integer|nullable|exists:vehicle_insurance_policies,id',
//                'vehicle_insurance_type_id'             => 'integer|nullable|exists:vehicle_insurance_types,id',
//                'vehicle_working_status'                => 'boolean|nullable',
//                'vehicle_owner_id'                      => 'required|integer|exists:vehicle_owners,id',
//                'vehicle_ownership_status_id'           => 'required|integer|exists:vehicle_ownership_statuses,id',
//                'vehicle_chassis_number'                => [
//                    'string',
//                    'nullable',
//                    'max:190',
//                    Rule::unique('vehicles')->ignore($vehicle->id)
//                ],
//                'vehicle_engine_number'                 => [
//                    'string',
//                    'nullable',
//                    'max:190',
//                    Rule::unique('vehicles')->ignore($vehicle->id)
//                ],
//                'vehicle_gear_number'                   => [
//                    'string',
//                    'nullable',
//                    'max:190',
//                    Rule::unique('vehicles')->ignore($vehicle->id)
//                ],
//                /*'vehicle_license_number'                => [
//					'string',
//					'nullable',
//					'max:190',
//					Rule::unique('vehicles')->ignore($vehicle->id)
//				],*/
//                'vehicle_weight'                        => 'integer|nullable|min:1',
//                'vehicle_serial_number'                => [
//                    'string',
//                    'nullable',
//                    'digits_between:1,15',
//                    Rule::unique('vehicles')->ignore($vehicle->id)
//                ],
//                'vehicle_license_end_date'              => 'date|nullable',
//                'vehicle_periodic_inspection_end_date'  => 'date|nullable',
//                'vehicle_balance_card_start_date'       => 'date|nullable|before:vehicle_balance_card_end_date',
//                'vehicle_balance_card_end_date'         => 'date|nullable|required_with:vehicle_balance_card_start_date|after:vehicle_balance_card_start_date',
//                'vehicle_current_price'                 => 'numeric|nullable|min:0',
//                'vehicle_notes'                         => 'string|nullable'
//            ]);
            $vehicle_plate_exist =  Vehicle::where('vehicle_plate_char_en',$request->vehicle_plate_char_en)
                ->where('vehicle_plate_no_en',$request->vehicle_plate_no_en)->where('id','<>',$vehicle->id)->get();
            if(count($vehicle_plate_exist)){
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['لوحة المركبة تم تسجيلها من قبل'],
                    'message'   => __('vms::vehicle.this_vehiclePlate_has_been_added_before'),
                ],500);
               // return back()->withErrors(['error_msg'=>'لوحة المركبة تم تسجيلها من قبل'])->withInput($request->input());
            }
        }
//        else if(Auth::user()->hasPermission('Edit Vehicles Dates','Update')){
//
//            $request->validate([
//                'vehicle_license_end_date'              => 'date|nullable',
//                'vehicle_periodic_inspection_end_date'  => 'date|nullable',
//                'vehicle_balance_card_start_date'       => 'date|nullable|before:vehicle_balance_card_end_date',
//                'vehicle_balance_card_end_date'         => 'date|nullable|required_with:vehicle_balance_card_start_date|after:vehicle_balance_card_start_date'
//            ]);
//        }
        /**/
        try{
            $vehicl_array_org = $vehicle->toArray();
            DB::beginTransaction();
            /*if($request->vehicle_driver_id != $vehicle->vehicle_driver_id){
                $driver = VehiclePreviousDriver::create([
                    'vehicle_id'=> $vehicle->id,
                    'driver_id' => $request->vehicle_driver_id,
                    'added_by'  => Auth::user()->id
                ]);
            }*/
            if(Auth::user()->hasPermission('Vehicles Data','Update')){
                $vehicle->vehicle_type_id                      = $request->vehicle_type_id;
                $vehicle->vehicle_trademark_id                 = $request->vehicle_trademark_id;
                $vehicle->vehicle_model_id                     = $request->vehicle_model_id;
                $vehicle->vehicle_color_id                     = $request->vehicle_color_id;
                $vehicle->vehicle_manufacturing_year           = $request->vehicle_manufacturing_year;
                $vehicle->vehicle_plate_char_ar                = $request->vehicle_plate_char_ar;
                $vehicle->vehicle_plate_no_ar                  = $request->vehicle_plate_no_ar;
                $vehicle->vehicle_plate_char_en                = $request->vehicle_plate_char_en;
                $vehicle->vehicle_plate_no_en                  = $request->vehicle_plate_no_en;
                $vehicle->vehicle_GPS_serial                   = $request->vehicle_GPS_serial;
                $vehicle->vehicle_driver_id                    = $request->vehicle_driver_id;
                $vehicle->vehicle_service_location_id          = $request->vehicle_service_location_id;
                $vehicle->vehicle_insurance_policy_id          = $request->vehicle_insurance_policy_id;
                $vehicle->vehicle_insurance_type_id            = $request->vehicle_insurance_type_id;
                $vehicle->vehicle_working_status               = ($request->vehicle_working_status)?true:false;
                $vehicle->vehicle_status_id                    = $request->vehicle_status_id;
                $vehicle->vehicle_owner_id                     = $request->vehicle_owner_id;
                $vehicle->vehicle_ownership_status_id          = $request->vehicle_ownership_status_id;
                $vehicle->vehicle_chassis_number               = $request->vehicle_chassis_number;
                $vehicle->vehicle_engine_number                = $request->vehicle_engine_number;
                $vehicle->vehicle_gear_number                  = $request->vehicle_gear_number;
                $vehicle->vehicle_weight                       = $request->vehicle_weight;
    //            $vehicle->vehicle_license_number               = $request->vehicle_license_number;
                $vehicle->vehicle_serial_number                = $request->vehicle_serial_number;


                $vehicle->vehicle_current_price                = $request->vehicle_current_price;
                $vehicle->vehicle_notes                        = $request->vehicle_notes;
            }
            if(Auth::user()->hasPermission('Edit Vehicles Dates','Update') || Auth::user()->hasPermission('Vehicles Data','Update')) {
                $vehicle->vehicle_license_end_date = $request->vehicle_license_end_date;
                $vehicle->vehicle_periodic_inspection_end_date = $request->vehicle_periodic_inspection_end_date;
                $vehicle->vehicle_balance_card_start_date = $request->vehicle_balance_card_start_date;
                $vehicle->vehicle_balance_card_end_date = $request->vehicle_balance_card_end_date;
            }
//            $vehicle->vehicle_added_by                     = Auth::user()->id;
            $vehicle->save();
            $vehicle_modified_array = $vehicle->toArray();
            $vehicle_modifications  = array_diff_assoc($vehicle_modified_array,$vehicl_array_org);
            foreach ($vehicle_modifications as $col_name=>$new_val){
                if(!in_array($col_name,['vehicle_added_by','created_at','updated_at'])){
                    if((Auth::user()->hasPermission('Vehicles Data','Update')) || (Auth::user()->hasPermission('Edit Vehicles Dates','Update') && (in_array($col_name,['vehicle_license_end_date','vehicle_periodic_inspection_end_date','vehicle_balance_card_start_date','vehicle_balance_card_end_date'])))){
                        $old_value    = $vehicl_array_org[$col_name];
                        $new_value    = $new_val;
                        $old_reference=$old_value;
                        $new_reference=$new_value;
                        if($old_value!=$new_value){
                            switch ($col_name){
                                case 'vehicle_type_id':
                                    $old_value = VehicleType::findOrFail($old_value)->vehicle_type_ar;
                                    $new_value = VehicleType::findOrFail($new_value)->vehicle_type_ar;
                                    break;
                                case 'vehicle_trademark_id':
                                    $old_value = VehicleTrademark::findOrFail($old_value)->vehicle_trademark_ar;
                                    $new_value = VehicleTrademark::findOrFail($new_value)->vehicle_trademark_ar;
                                    break;
                                case 'vehicle_model_id':
                                    $old_value = VehicleModel::findOrFail($old_value)->vehicle_model_ar;
                                    $new_value = VehicleModel::findOrFail($new_value)->vehicle_model_ar;
                                    break;
                                case 'vehicle_color_id':
                                    $old_value = VehicleColor::findOrFail($old_value)->vehicle_color_ar;
                                    $new_value = VehicleColor::findOrFail($new_value)->vehicle_color_ar;
                                    break;
                                case 'vehicle_driver_id':
                                    $old_value = (!empty($old_value))?VehicleDriver::findOrFail($old_value)->employee_name_ar:null;
                                    $new_value = (!empty($new_value))?VehicleDriver::findOrFail($new_value)->employee_name_ar:null;
                                    break;
                                case 'vehicle_service_location_id':
                                    $old_value = VehicleServiceLocation::findOrFail($old_value)->vehicle_service_location_ar;
                                    $new_value = VehicleServiceLocation::findOrFail($new_value)->vehicle_service_location_ar;
                                    break;
                                case 'vehicle_insurance_policy_id':
                                    $old_value = VehicleInsurancePolicy::findOrFail($old_value)->policy_number;
                                    $new_value = VehicleInsurancePolicy::findOrFail($new_value)->policy_number;
                                    break;
                                case 'vehicle_insurance_type_id':
                                    $old_value = VehicleInsuranceType::findOrFail($old_value)->vehicle_insurance_type_ar;
                                    $new_value = VehicleInsuranceType::findOrFail($new_value)->vehicle_insurance_type_ar;
                                    break;
                                case 'vehicle_status_id':
                                    $old_value = VehicleStatus::findOrFail($old_value)->vehicle_status_ar;
                                    $new_value = VehicleStatus::findOrFail($new_value)->vehicle_status_ar;
                                    break;
                                case 'vehicle_owner_id':
                                    $old_value = VehicleOwner::findOrFail($old_value)->vehicle_owner_name_ar;
                                    $new_value = VehicleOwner::findOrFail($new_value)->vehicle_owner_name_ar;
                                    break;
                                case 'vehicle_ownership_status_id':
                                    $old_value = VehicleOwnershipStatus::findOrFail($old_value)->vehicle_ownership_status_ar;
                                    $new_value = VehicleOwnershipStatus::findOrFail($new_value)->vehicle_ownership_status_ar;
                                    break;
                                default:
                                    $old_reference=null;
                                    $new_reference=null;
                                    break;
                            }

                            VehicleUpdate::create([
                                'vehicle_id'        =>$vehicle->id,
                                'modified_attribute'=>$col_name,
                                'old_value'         =>$old_value,
                                'new_value'         =>$new_value,
                                'old_reference'     =>$old_reference,
                                'new_reference'     =>$new_reference,
                                'modified_by'       =>Auth::user()->id
                            ]);
                        }
                    }
                }
            }
            /*DB::rollBack();
            dd($vehicle_modifications);*/
            DB::commit();
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('vms::vehicle.vehicle_updated_successfully'),
                ],200);
            //return redirect(url('/vms/Vehicles'))->with('success_msg','تمت عملية التعديل بنجاح');
        }catch (Exception $e){
            DB::rollBack();
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية تعديل المركبة'],
                'message'   => __('vms::vehicle.vehicle_updating_failed'),
            ],500);
           // return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    public function updateExternal(UpdateExternalVehicleRequest $request, Vehicle $vehicle)
    {
        if(!Auth::user()->hasPermission('Vehicles Data','Update')){
            abort(403);
        }
        if(!$vehicle->is_external_vehicle){
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['عفوا : هذة المركبة ليست مركبة خارجية'],
                    'message'   => __('vms::vehicle.this_vehiclePlate_not_external_vehicle'),
                ],500);
        }
//        $request->validate([
//            'ex_vehicle_type_id'                       => 'required|integer|exists:vehicle_types,id',
//            'ex_vehicle_trademark_id'                  => 'required|integer|exists:vehicle_trademarks,id',
//            'ex_vehicle_model_id'                      => 'required|integer|exists:vehicle_models,id',
//            'ex_vehicle_color_id'                      => 'required|integer|exists:vehicle_colors,id',
//            'ex_vehicle_plate_char_en'                 => [
//                'required',
//                'string',
//                'alpha',
//                'size:3',
//                function ($attribute, $value, $fail) {
//                    $value  = strtoupper($value);
//
//                    $is_valid_chars = (strlen($value)===strspn($value,"ABJDRSXTEGKLZNHUVMI"));
//                    if (!$is_valid_chars) {
//                        $fail($attribute.' has invalid Alphabets');
//                    }
//                }
//            ],
//            'ex_vehicle_plate_no_en'                   => 'required|integer|gt:0|lt:10000',
//            'ex_vehicle_plate_char_ar'                 => [
//                'required',
//                'string',
//                'required_with:ex_vehicle_plate_char_en',
//                function ($attribute, $value, $fail) {
//                    $en_letters_arr  = ['A','B','J','D','R','S','X','T','E','G','K','L','Z','N','H','U','V','M','I'];
//                    $ar_letters_arr  = ['ا','ب','ح','د','ر','س','ص','ط','ع','ق','ك','ل','م','ن','هـ','و','ى'];
//
//                    $en_letters = strtoupper(request('ex_vehicle_plate_char_en'));
//                    $en_letters_split = str_split($en_letters);
//
//                    $text_ar = '';
//                    for($i=count($en_letters_split)-1;$i>=0;$i--){
//                        $char = $en_letters_split[$i];
//                       /* $ar_key = $ar_letters_arr[array_search($char,$en_letters_arr)];
//                        if(strlen($text_ar) ==0){
//                            $text_ar .= $ar_key;
//                        }else{
//                            $text_ar .= ' '.$ar_key;
//                        }*/
//                        $index = array_search($char,$en_letters_arr);
//                        if(false !== $index){
//                            if($index >= 0 && $index < count($ar_letters_arr)){
//                                $ar_key = $ar_letters_arr[$index];
//                                if(strlen($text_ar) ==0){
//                                    $text_ar .= $ar_key;
//                                }else{
//                                    $text_ar .= ' '.$ar_key;
//                                }
//                            }else{
//                                $text_ar = $en_letters;
//                                break;
//                            }
//                        }
//                    }
//                    if($text_ar!==$value) {
//                        $fail($attribute.' Arabic plate alphabits does not match english one');
//                    }
//                }
//            ],
//            'ex_vehicle_plate_no_ar'                   => [
//                'required',
//                'string',
//                'required_with:ex_vehicle_plate_no_en',
//                'min:1',
//                'max:4',
//                function ($attribute, $value, $fail) {
//                    $en_digits_arr   = ['0','1','2','3','4','5','6','7','8','9','10'];
//                    $ar_digits_arr   = ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩','١٠'];
//
//                    $en_letters = request('ex_vehicle_plate_no_en');
//                    $en_letters_split = str_split($en_letters);
//
//                    $text_ar = '';
//                    for($i=0;$i<count($en_letters_split);$i++){
//                        $char = $en_letters_split[$i];
//                        $ar_key = $ar_digits_arr[array_search($char,$en_digits_arr)];
//                        $text_ar .= $ar_key;
//                    }
//                    if($text_ar!==$value) {
//                        $fail($attribute.' Arabic plate number does not match english one');
//                    }
//                }
//            ],
//            'ex_vehicle_driver_id'                     => 'integer|nullable|exists:vehicle_drivers,id',
//            'ex_vehicle_notes'                         => 'string|nullable'
//        ]);

        $vehicle_plate_exist =  Vehicle::where('vehicle_plate_char_en',$request->vehicle_plate_char_en)
            ->where('vehicle_plate_no_en',$request->vehicle_plate_no_en)->where('id','<>',$vehicle->id)->get();
        if(count($vehicle_plate_exist)){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['لوحة هذه المركبة الخارجية تم تسجيلها من قبل'],
                'message'   => __('vms::vehicle.this_externalVehiclePlate_has_been_added_before'),
            ],500);
        }
        try{
            $vehicl_array_org = $vehicle->toArray();
            DB::beginTransaction();
            /*if($request->vehicle_driver_id != $vehicle->vehicle_driver_id){
                $driver = VehiclePreviousDriver::create([
                    'vehicle_id'=> $vehicle->id,
                    'driver_id' => $request->vehicle_driver_id,
                    'added_by'  => Auth::user()->id
                ]);
            }*/
            if(Auth::user()->id != 5){ //not the User of Moataz(El Zoal)
                $vehicle->vehicle_type_id                      = $request->ex_vehicle_type_id;
                $vehicle->vehicle_trademark_id                 = $request->ex_vehicle_trademark_id;
                $vehicle->vehicle_model_id                     = $request->ex_vehicle_model_id;
                $vehicle->vehicle_color_id                     = $request->ex_vehicle_color_id;
//                $vehicle->vehicle_manufacturing_year           = $request->vehicle_manufacturing_year;
                $vehicle->vehicle_plate_char_ar                = $request->ex_vehicle_plate_char_ar;
                $vehicle->vehicle_plate_no_ar                  = $request->ex_vehicle_plate_no_ar;
                $vehicle->vehicle_plate_char_en                = $request->ex_vehicle_plate_char_en;
                $vehicle->vehicle_plate_no_en                  = $request->ex_vehicle_plate_no_en;
//                $vehicle->vehicle_GPS_serial                   = $request->vehicle_GPS_serial;
                $vehicle->vehicle_driver_id                    = $request->ex_vehicle_driver_id;
//                $vehicle->vehicle_service_location_id          = $request->vehicle_service_location_id;
//                $vehicle->vehicle_insurance_policy_id          = $request->vehicle_insurance_policy_id;
//                $vehicle->vehicle_insurance_type_id            = $request->vehicle_insurance_type_id;
//                $vehicle->vehicle_working_status               = ($request->vehicle_working_status)?true:false;
//                $vehicle->vehicle_status_id                    = $request->vehicle_status_id;
//                $vehicle->vehicle_owner_id                     = $request->vehicle_owner_id;
//                $vehicle->vehicle_ownership_status_id          = $request->vehicle_ownership_status_id;
//                $vehicle->vehicle_chassis_number               = $request->vehicle_chassis_number;
//                $vehicle->vehicle_engine_number                = $request->vehicle_engine_number;
//                $vehicle->vehicle_gear_number                  = $request->vehicle_gear_number;
//                $vehicle->vehicle_weight                       = $request->vehicle_weight;
    //            $vehicle->vehicle_license_number               = $request->vehicle_license_number;
//                $vehicle->vehicle_serial_number                = $request->vehicle_serial_number;


//                $vehicle->vehicle_current_price                = $request->vehicle_current_price;
                $vehicle->vehicle_notes                        = $request->ex_vehicle_notes;
            }
//
//            $vehicle->vehicle_license_end_date             = $request->vehicle_license_end_date;
//            $vehicle->vehicle_periodic_inspection_end_date = $request->vehicle_periodic_inspection_end_date;
//            $vehicle->vehicle_balance_card_start_date      = $request->vehicle_balance_card_start_date;
//            $vehicle->vehicle_balance_card_end_date        = $request->vehicle_balance_card_end_date;

//            $vehicle->vehicle_added_by                     = Auth::user()->id;
            $vehicle->save();
            $vehicle_modified_array = $vehicle->toArray();
            $vehicle_modifications  = array_diff_assoc($vehicle_modified_array,$vehicl_array_org);
            foreach ($vehicle_modifications as $col_name=>$new_val){
                if(!in_array($col_name,['vehicle_added_by','created_at','updated_at'])){
//                    if((Auth::user()->id != 5) || (Auth::user()->id == 5 && (in_array($col_name,['vehicle_license_end_date','vehicle_periodic_inspection_end_date','vehicle_balance_card_start_date','vehicle_balance_card_end_date'])))){
                        $old_value    = $vehicl_array_org[$col_name];
                        $new_value    = $new_val;
                        $old_reference=$old_value;
                        $new_reference=$new_value;
                        if($old_value!=$new_value){
                            switch ($col_name){
                                case 'vehicle_type_id':
                                    $old_value = VehicleType::findOrFail($old_value)->vehicle_type_ar;
                                    $new_value = VehicleType::findOrFail($new_value)->vehicle_type_ar;
                                    break;
                                case 'vehicle_trademark_id':
                                    $old_value = VehicleTrademark::findOrFail($old_value)->vehicle_trademark_ar;
                                    $new_value = VehicleTrademark::findOrFail($new_value)->vehicle_trademark_ar;
                                    break;
                                case 'vehicle_model_id':
                                    $old_value = VehicleModel::findOrFail($old_value)->vehicle_model_ar;
                                    $new_value = VehicleModel::findOrFail($new_value)->vehicle_model_ar;
                                    break;
                                case 'vehicle_color_id':
                                    $old_value = VehicleColor::findOrFail($old_value)->vehicle_color_ar;
                                    $new_value = VehicleColor::findOrFail($new_value)->vehicle_color_ar;
                                    break;
                                case 'vehicle_driver_id':
                                    $old_value = (!empty($old_value))?VehicleDriver::findOrFail($old_value)->employee_name_ar:null;
                                    $new_value = (!empty($new_value))?VehicleDriver::findOrFail($new_value)->employee_name_ar:null;
                                    break;
//                                case 'vehicle_service_location_id':
//                                    $old_value = VehicleServiceLocation::findOrFail($old_value)->vehicle_service_location_ar;
//                                    $new_value = VehicleServiceLocation::findOrFail($new_value)->vehicle_service_location_ar;
//                                    break;
//                                case 'vehicle_insurance_policy_id':
//                                    $old_value = VehicleInsurancePolicy::findOrFail($old_value)->policy_number;
//                                    $new_value = VehicleInsurancePolicy::findOrFail($new_value)->policy_number;
//                                    break;
//                                case 'vehicle_insurance_type_id':
//                                    $old_value = VehicleInsuranceType::findOrFail($old_value)->vehicle_insurance_type_ar;
//                                    $new_value = VehicleInsuranceType::findOrFail($new_value)->vehicle_insurance_type_ar;
//                                    break;
//                                case 'vehicle_status_id':
//                                    $old_value = VehicleStatus::findOrFail($old_value)->vehicle_status_ar;
//                                    $new_value = VehicleStatus::findOrFail($new_value)->vehicle_status_ar;
//                                    break;
//                                case 'vehicle_owner_id':
//                                    $old_value = VehicleOwner::findOrFail($old_value)->vehicle_owner_name_ar;
//                                    $new_value = VehicleOwner::findOrFail($new_value)->vehicle_owner_name_ar;
//                                    break;
//                                case 'vehicle_ownership_status_id':
//                                    $old_value = VehicleOwnershipStatus::findOrFail($old_value)->vehicle_ownership_status_ar;
//                                    $new_value = VehicleOwnershipStatus::findOrFail($new_value)->vehicle_ownership_status_ar;
//                                    break;
                                default:
                                    $old_reference=null;
                                    $new_reference=null;
                                    break;
                            }

                            VehicleUpdate::create([
                                'vehicle_id'        =>$vehicle->id,
                                'modified_attribute'=>$col_name,
                                'old_value'         =>$old_value,
                                'new_value'         =>$new_value,
                                'old_reference'     =>$old_reference,
                                'new_reference'     =>$new_reference,
                                'modified_by'       =>Auth::user()->id
                            ]);
                        }
//                    }
                }
            }
            /*DB::rollBack();
            dd($vehicle_modifications);*/
            DB::commit();
            return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   => __('vms::vehicle.external_vehicle_updated_successfully'),
            ],200);
            //return redirect(url('/vms/Vehicles'))->with('success_msg','تمت عملية التعديل بنجاح');
        }catch (Exception $e){
            DB::rollBack();
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية تعديل المركبةالخارجية'],
                'message'   => __('vms::vehicle.external_vehicle_updating_failed'),
            ],500);
            // return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(Vehicle $vehicle)
    {
        if(!Auth::user()->hasPermission('Vehicles Data','Delete')){
            abort(403);
        }
        if($vehicle->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }

    public function getVehicleTrademarkModels(Request $request){
        if(!Auth::user()->hasPermission('Vehicles Data','Read')){
            abort(403);
        }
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

    public function getVehicleAttachments(Request $request){
        if(!Auth::user()->hasPermission('Vehicles Data Attachments','Read')){
            abort(403);
        }
        if($request->ajax()){
            $status     = 0;
            $message    = '';

            $validator = Validator::make($request->all(), [
                'vehicle_id' => 'required|integer|exists:vehicles,id'
            ]);
            if($validator->fails()){
                $message    = 'Invalid Input Data';
                $errors     = $validator->errors();
                return response()->json(compact(['status','message','errors']));
            }

            $vehicleAttachments   = Vehicle::find($request->vehicle_id)->attachments()->latest()->get();
            $vehicleAttachments->load(['attachmentType','user']);
            if(count($vehicleAttachments)){
                $status  = 1;
                $message = 'Data has been retrieved successfully';
            }else{
                $message = 'Data has not been found';
            }
            return response()->json(compact(['status','message','vehicleAttachments']));
        }else{
            abort(404);
        }
    }

    public function addVehicleAttachment(Request $request){
        if(!Auth::user()->hasPermission('Vehicles Data Attachments','Create')){
            abort(403);
        }
        if($request->ajax()){
            $status     = 0;
            $message    = '';

            $validator = Validator::make($request->all(), [
                'vehicle_id'        => 'required|integer|exists:vehicles,id',
                'attachment_type_id'=> 'required|integer|exists:vehicle_attachment_types,id',
                'vehicle_attachment'=> 'file|required|mimes:pdf,doc,docx,jpeg,jpg,png,bmp|max:20480',
                'attachment_notes'  => 'string|nullable|max:190'
            ]);
            if($validator->fails()){
                $message    = 'Invalid Input Data';
                $errors     = $validator->errors();
                return response()->json(compact(['status','message','errors']));
            }


            $filePath = $request->file('vehicle_attachment')->store('public/vehicle_attachments');
            if($filePath){
                $vehicleAttachment = new VehicleAttachment([
                    'vehicle_id'        => $request->vehicle_id,
                    'attachment_type_id'=> $request->attachment_type_id,
                    'attachment_path'   => $filePath,
                    'notes'             => $request->attachment_notes,
                    'added_by'          => Auth::user()->id
                ]);
                if($vehicleAttachment->save()){
                    $status  = 1;
                    $message = 'Attachment has been added successfully';
                }
            }

            $vehicleAttachments   = Vehicle::find($request->vehicle_id)->attachments()->latest()->get();
            $vehicleAttachments->load(['attachmentType','user']);
            if(!$status){
                $message = 'Failed to add attachment';
            }
            return response()->json(compact(['status','message','vehicleAttachments']));
        }else{
            abort(404);
        }
    }

    public function downloadVehicleAttachment($vehicle_attachment_id){
        if(!Auth::user()->hasPermission('Vehicles Data Attachments','Read')){
            abort(403);
        }
        $vehicleAttachment = VehicleAttachment::find($vehicle_attachment_id);
        return Storage::download($vehicleAttachment->attachment_path);
    }

    public function getVehicleAccessories(Request $request){
        if(!Auth::user()->hasPermission('Vehicles Data','Read')){
            abort(403);
        }
        if($request->ajax()){
            $status     = 0;
            $message    = '';

            $validator = Validator::make($request->all(), [
                'vehicle_id' => 'required|integer|exists:vehicles,id'
            ]);
            if($validator->fails()){
                $message    = 'Invalid Input Data';
                $errors     = $validator->errors();
                return response()->json(compact(['status','message','errors']));
            }

            $vehicleAccessories   = Vehicle::find($request->vehicle_id)->accessories()->latest()->get();
            $vehicleAccessories->load(['accessoryType','user']);
            if(count($vehicleAccessories)){
                $status  = 1;
                $message = 'Data has been retrieved successfully';
            }else{
                $message = 'Data has not been found';
            }
            return response()->json(compact(['status','message','vehicleAccessories']));
        }else{
            abort(404);
        }
    }

    public function addVehicleAccessory(Request $request){
        if(!Auth::user()->hasPermission('Vehicles Data','Create')){
            abort(403);
        }
        if($request->ajax()){
            $status     = 0;
            $message    = '';

            $validator = Validator::make($request->all(), [
                'vehicle_id'        => 'required|integer|exists:vehicles,id',
                'accessory_type_id' => 'required|integer|exists:vehicle_accessory_types,id',
                'quantity'          => 'integer|required|min:1',
                'notes'             => 'string|nullable|max:190'
            ]);
            if($validator->fails()){
                $message    = 'Invalid Input Data';
                $errors     = $validator->errors();
                return response()->json(compact(['status','message','errors']));
            }


            $vehicleAccessory = new VehicleAccessory([
                'vehicle_id'        => $request->vehicle_id,
                'accessory_type_id' => $request->accessory_type_id,
                'quantity'          => $request->quantity,
                'notes'             => $request->notes,
                'added_by'          => Auth::user()->id
            ]);
            if($vehicleAccessory->save()){
                $status  = 1;
                $message = 'Accesssories has been added successfully';
            }

            $vehicleAccessories   = Vehicle::find($request->vehicle_id)->accessories()->latest()->get();
            $vehicleAccessories->load(['accessoryType','user']);
            if(!$status){
                $message = 'Failed to add Accesssories';
            }
            return response()->json(compact(['status','message','vehicleAccessories']));
        }else{
            abort(404);
        }
    }

    public function getVehicleKeys(Request $request){
        if(!Auth::user()->hasPermission('Vehicles Data','Read')){
            abort(403);
        }
        if($request->ajax()){
            $status     = 0;
            $message    = '';

            $validator = Validator::make($request->all(), [
                'vehicle_id' => 'required|integer|exists:vehicles,id'
            ]);
            if($validator->fails()){
                $message    = 'Invalid Input Data';
                $errors     = $validator->errors();
                return response()->json(compact(['status','message','errors']));
            }

            $vehicleKeys   = Vehicle::find($request->vehicle_id)->keys()->latest()->get();
            $vehicleKeys->load(['keyType','keyHolder','user']);
            if(count($vehicleKeys)){
                $status  = 1;
                $message = 'Data has been retrieved successfully';
            }else{
                $message = 'Data has not been found';
            }
            return response()->json(compact(['status','message','vehicleKeys']));
        }else{
            abort(404);
        }
    }

    public function addVehicleKey(Request $request){
        if(!Auth::user()->hasPermission('Vehicles Data','Create')){
            abort(403);
        }
        if($request->ajax()){
            $status     = 0;
            $message    = '';

            $validator = Validator::make($request->all(), [
                'vehicle_id'        => 'required|integer|exists:vehicles,id',
                'key_type_id'       => 'required|integer|exists:vehicle_key_types,id',
                'received_by'   => 'integer|sometimes|exists:vehicle_drivers,id',
                'key_count'         => 'integer|required|min:1',
                'key_notes'         => 'string|nullable|max:190'
            ]);
            if($validator->fails()){
                $message    = 'Invalid Input Data';
                $errors     = $validator->errors();
                return response()->json(compact(['status','message','errors']));
            }


            $vehicleKey = new VehicleKey([
                'vehicle_id'    => $request->vehicle_id,
                'key_type_id'   => $request->key_type_id,
                'received_by'   => $request->received_by,
                'quantity'      => $request->key_count,
                'notes'         => $request->notes,
                'added_by'      => Auth::user()->id
            ]);
            if($vehicleKey->save()){
                $status  = 1;
                $message = 'Keys have been added successfully';
            }

            $vehicleKeys   = Vehicle::find($request->vehicle_id)->keys()->latest()->get();//->leftJoin('vehicle_drivers', 'vehicle_keys.received_by', '=', 'vehicle_drivers.id')
            $vehicleKeys->load(['keyType','keyHolder','user']);
            if(!$status){
                $message = 'Failed to add Accesssories';
            }
            return response()->json(compact(['status','message','vehicleKeys']));
        }else{
            abort(404);
        }
    }

    public function vehiclesReport(){
        if(!Auth::user()->hasPermission('Vehicles Report','Read')){
            abort(403);
        }
        $vehicleTypes               = VehicleType::all();
        $vehicleTrademarks          = VehicleTrademark::all();
        $vehicleModels              = VehicleModel::all();
        $vehicleColors              = VehicleColor::orderBy('vehicle_color_hex','asc')->get();
        $vehicleDrivers             = VehicleDriver::all();
        $vehicleOwners              = VehicleOwner::all();
        $vehicleInsurancePolicies   = VehicleInsurancePolicy::with('insuranceCompany')->orderBy('expiry_date','desc')->get();
        $vehicleInsuranceTypes      = VehicleInsuranceType::all();
        $vehicleStatuses            = VehicleStatus::all();
        $vehicleServiceLocations    = VehicleServiceLocation::all();
        $vehicleOwnershipStatuses   = VehicleOwnershipStatus::all();

        $pageTitle  = 'تقرير المركبات';
        return view('vms::vehicles.vReport',compact([
            'pageTitle','vehicleTypes','vehicleTrademarks','vehicleModels','vehicleColors','vehicleDrivers','vehicleOwners',
            'vehicleInsurancePolicies','vehicleInsuranceTypes','vehicleStatuses','vehicleServiceLocations',
            'vehicleOwnershipStatuses'
        ]));
    }

    public function exportVehicles(Request $request){
        if(!Auth::user()->hasPermission('Vehicles Report','Read')){
            abort(403);
        }
        $request->validate([
            'vehicle_type_id'                       => 'nullable|array',
            'vehicle_trademark_id'                  => 'nullable|array',
            'vehicle_model_id'                      => 'nullable|array',
            'vehicle_color_id'                      => 'nullable|array',
            'vehicle_status_id'                     => 'nullable|array',
            'vehicle_driver_id'                     => 'nullable|array',
            'vehicle_service_location_id'           => 'nullable|array',
            'vehicle_insurance_policy_id'           => 'nullable|array',
            'vehicle_insurance_type_id'             => 'nullable|array',
            'vehicle_owner_id'                      => 'nullable|array',
            'vehicle_ownership_status_id'           => 'nullable|array',
            'excel_vehicle_report_type'             => [
                'string',
                'required',
                Rule::in(['all', 'values', 'dates','weights']),
            ]
        ]);
        $vehiclesQuery  = Vehicle::with(['vehicleType.vehicleClassification','vehicleTrademark','vehicleModel','vehicleColor','vehicleDriver','serviceLocation','insurancePolicy','vehicleStatus','vehicleOwner','vehicleOwnershipStatus','user'])->where('is_external_vehicle','=',false)->where('vehicle_ownership_status_id','!=',3);
        if($request->vehicle_type_id){
            $vehiclesQuery->whereIn('vehicle_type_id',$request->vehicle_type_id);
        }
        if($request->vehicle_trademark_id){
            $vehiclesQuery->whereIn('vehicle_trademark_id',$request->vehicle_trademark_id);
        }
        if($request->vehicle_model_id){
            $vehiclesQuery->whereIn('vehicle_model_id',$request->vehicle_model_id);
        }
        if($request->vehicle_color_id){
            $vehiclesQuery->whereIn('vehicle_color_id',$request->vehicle_color_id);
        }
        if($request->vehicle_status_id){
            $vehiclesQuery->whereIn('vehicle_status_id',$request->vehicle_status_id);
        }
        if($request->vehicle_driver_id){
            $vehiclesQuery->whereIn('vehicle_driver_id',$request->vehicle_driver_id);
        }
        if($request->vehicle_service_location_id){
            $vehiclesQuery->whereIn('vehicle_service_location_id',$request->vehicle_service_location_id);
        }
        if($request->vehicle_insurance_policy_id){
            $vehiclesQuery->whereIn('vehicle_insurance_policy_id',$request->vehicle_insurance_policy_id);
        }
        if($request->vehicle_insurance_type_id){
            $vehiclesQuery->whereIn('vehicle_insurance_type_id',$request->vehicle_insurance_type_id);
        }
        if($request->vehicle_owner_id){
            $vehiclesQuery->whereIn('vehicle_owner_id',$request->vehicle_owner_id);
        }
        if($request->vehicle_ownership_status_id){
            $vehiclesQuery->whereIn('vehicle_ownership_status_id',$request->vehicle_ownership_status_id);
        }

        $vehicles = $vehiclesQuery->latest()->get();
        $orderArr = [4,1,2,3,5];
        $vehicles = $vehicles->sortBy(function ($vehicle) use ($orderArr) {
            return array_search($vehicle->vehicleType->vehicle_classification_id, $orderArr);
        });
        $heading_data   = [
            'التصنيف',
            'النوع',
            'العلامة التجارية',
            'الطراز',
            'اللون',
            'رقم اللوحة عربى',
            'رقم اللوحة إنجليزى',
            'سنة الصنع',
            'وزن المركبة(كجم)',
            'السائق الحالى',
            'المالك',
            'هوية المالك',
            'مكان الخدمة',
            'سيريال جهاز التعقب',
            'بوليصة التأمين',
            'رقم الشاص',
            'نوع التأمين',
            'قيمة السيارة',
            'الرقم التسلسلي',
            'الملاحظات'
        ];
        switch ($request->excel_vehicle_report_type){
            case 'values':
                $heading_data   = [
                    'العلامة التجارية',
                    'الطراز',
                    'المالك',
                    'هوية المالك',
                    'السائق الحالى',
                    'رقم اللوحة إنجليزى',
                    'رقم اللوحة عربى',
                    'القيمة الحالية للسيارة'
                ];
                break;
            case 'dates':
                $heading_data   = [
                    'العلامة التجارية',
                    'الطراز',
                    'المالك',
                    'هوية المالك',
                    'السائق الحالى',
                    'رقم اللوحة إنجليزى',
                    'رقم اللوحة عربى',
                    'إنتهاء الإستمارة',
                    'إنتهاء الفحص',
                    'تاريخ بداية كارت الميزان',
                    'تاريخ إنتهاء كارت الميزان'
                ];
                break;
            case 'weights':
                $heading_data   = [
                    'العلامة التجارية',
                    'الطراز',
                    'المالك',
                    'هوية المالك',
                    'السائق الحالى',
                    'رقم اللوحة إنجليزى',
                    'رقم اللوحة عربى',
                    'وزن االمركبة'
                ];
                break;
        }
        $exported_data = [$heading_data];

        $reportTitle = 'تقرير بيانات المركبات';
        switch ($request->excel_vehicle_report_type){
            case 'values':
                $reportTitle = 'تقرير قيم المركبات';
                foreach($vehicles as $vehicle){
                    $exported_data[]=[
                        $vehicle->vehicleTrademark->vehicle_trademark_ar,
                        $vehicle->vehicleModel->vehicle_model_ar,
                        ($vehicle->vehicleOwner)?$vehicle->vehicleOwner->vehicle_owner_name_ar:'',
                        ($vehicle->vehicleOwner)?$vehicle->vehicleOwner->vehicle_owner_identity:'',
                        ($vehicle->vehicleDriver)?$vehicle->vehicleDriver->employee_name_ar:'',
                        $vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en,
                        $vehicle->vehicle_plate_char_ar.' '.$vehicle->vehicle_plate_no_ar,
                        $vehicle->vehicle_current_price,
                        ''
                    ];
                }
                break;
            case 'dates':
                $reportTitle = 'تقرير تواريخ مستندات المركبات';
                foreach($vehicles as $vehicle){
                    $exported_data[]=[
                        $vehicle->vehicleTrademark->vehicle_trademark_ar,
                        $vehicle->vehicleModel->vehicle_model_ar,
                        ($vehicle->vehicleOwner)?$vehicle->vehicleOwner->vehicle_owner_name_ar:'',
                        ($vehicle->vehicleOwner)?$vehicle->vehicleOwner->vehicle_owner_identity:'',
                        ($vehicle->vehicleDriver)?$vehicle->vehicleDriver->employee_name_ar:'',
                        $vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en,
                        $vehicle->vehicle_plate_char_ar.' '.$vehicle->vehicle_plate_no_ar,
                        $vehicle->vehicle_license_end_date,
                        $vehicle->vehicle_periodic_inspection_end_date,
                        $vehicle->vehicle_balance_card_start_date,
                        $vehicle->vehicle_balance_card_end_date
                    ];
                }
                break;
            case 'weights':
                $reportTitle = 'تقرير أوزان المركبات';
                foreach($vehicles as $vehicle){
                    $exported_data[]=[
                        $vehicle->vehicleTrademark->vehicle_trademark_ar,
                        $vehicle->vehicleModel->vehicle_model_ar,
                        ($vehicle->vehicleOwner)?$vehicle->vehicleOwner->vehicle_owner_name_ar:'',
                        ($vehicle->vehicleOwner)?$vehicle->vehicleOwner->vehicle_owner_identity:'',
                        ($vehicle->vehicleDriver)?$vehicle->vehicleDriver->employee_name_ar:'',
                        $vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en,
                        $vehicle->vehicle_plate_char_ar.' '.$vehicle->vehicle_plate_no_ar,
                        $vehicle->vehicle_weight
                    ];
                }
                break;
            default:
                foreach($vehicles as $vehicle){
                    $exported_data[]=[
                        $vehicle->vehicleType->vehicleClassification->vehicle_classification_ar,
                        $vehicle->vehicleType->vehicle_type_ar,
                        $vehicle->vehicleTrademark->vehicle_trademark_ar,
                        $vehicle->vehicleModel->vehicle_model_ar,
                        $vehicle->vehicleColor->vehicle_color_ar,
                        $vehicle->vehicle_plate_char_ar.' '.$vehicle->vehicle_plate_no_ar,
                        $vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en,
                        $vehicle->vehicle_manufacturing_year,
                        $vehicle->vehicle_weight,
                        ($vehicle->vehicleDriver)?$vehicle->vehicleDriver->employee_name_ar:'',
                        ($vehicle->vehicleOwner)?$vehicle->vehicleOwner->vehicle_owner_name_ar:'',
                        ($vehicle->vehicleOwner)?$vehicle->vehicleOwner->vehicle_owner_identity:'',
                        ($vehicle->serviceLocation)?$vehicle->serviceLocation->vehicle_service_location_ar:'',
                        $vehicle->vehicle_GPS_serial,
                        ($vehicle->insurancePolicy && $vehicle->insurancePolicy->insuranceCompany)?$vehicle->insurancePolicy->insuranceCompany->vehicle_insurance_company_ar.' - '.$vehicle->insurancePolicy->expiry_date :'',
                        $vehicle->vehicle_chassis_number,
                        ($vehicle->insuranceType)?$vehicle->insuranceType->vehicle_insurance_type_ar:'',
                        $vehicle->vehicle_current_price,
                        $vehicle->vehicle_serial_number,
                        $vehicle->vehicle_notes
                    ];
                }
                break;
        }
        if($request->export_pdf){
            $view = \View::make('vms::vehicles.pdfReport',compact('heading_data','exported_data', 'reportTitle'));
            $html_content = $view->render();
            PDF::setRTL(true);
            PDF::SetFont('aealarabiya', '', 18);
            PDF::SetTitle('تقرير المركبات');
            PDF::AddPage('L');
//            PDF::Write(0, 'هلا والله');

            PDF::writeHTML($html_content, true, false, true, false, '');
            PDF::Output('VehiclesReport.pdf');
        }else{
            return (Collection::make($exported_data))->downloadExcel('Vehicles.xlsx');
        }
    }

    public function editVehiclesDataExcel(){
        if(!Auth::user()->hasPermission('Edit Vehicles Data','Update')){
            abort(403);
        }
        $pageTitle  = 'تعديل بيانات المركبات';
        $dataFiles  = VehiclesDataFile::latest()->get();
        return view('vms::vehicles.vEditGroup',compact(['pageTitle','dataFiles']));
    }

    public function uploadVehiclesDataFile(Request $request){
        if(!Auth::user()->hasPermission('Edit Vehicles Data','Update')){
            abort(403);
        }
        $request->validate([
            'vehicles_data_file_type'   => 'required|string|in:values,dates,weights',
            'vehicles_data_file'        => 'required|file|mimes:xls,xlsx|max:20480',
            'vehicles_data_notes'       => 'string|nullable'
        ]);
        $filePath = $request->file('vehicles_data_file')->store('public/vehicles_data_files');
        if(!$filePath){
            return back()->withErrors(['error_msg'=>'فشلت عملية إضافة المرفق']);
        }
        $dataFile = new VehiclesDataFile([
            'original_file_name'        => $request->file('vehicles_data_file')->getClientOriginalName(),
            'vehicles_data_file_type'   => $request->vehicles_data_file_type,
            'vehicles_data_file'        => $filePath,
            'vehicles_data_notes'       => $request->vehicles_data_notes,
            'added_by'                  => Auth::user()->id
        ]);
        if($dataFile->save()){
            return back()->with('success_msg','تمت عملية رفع الملف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية رفع ملف البيانات']);
        }
    }

    public function downloadVehiclesDataFile(VehiclesDataFile $dataFile){
        if(!Auth::user()->hasPermission('Edit Vehicles Data','Read')){
            abort(403);
        }
        return Storage::download($dataFile->vehicles_data_file);
    }

    public function importVehiclesDataExcel(VehiclesDataFile $dataFile){
        if(!Auth::user()->hasPermission('Edit Vehicles Data','Update')){
            abort(403);
        }
        if(!$dataFile->is_processed){
            if($dataFile->added_by != Auth::user()->id){
                return back()->withErrors(['error_msg'=>'ليس لديك الصلاحية لمعالجة بيانات الملف']);
            }
            $data = Excel\Facades\Excel::toArray(new RowsImport,$dataFile->vehicles_data_file);

            if (empty($data) || count($data) < 1){
                return back()->withErrors(['error_msg'=>'لا توجد بيانات صالحة للتوريد']);
            }else{
                $vehiclesData= $data[0];
                switch ($dataFile->vehicles_data_file_type){
                    case 'values':
                        $heading_data   = [
                            'العلامة التجارية',
                            'الطراز',
                            'المالك',
                            'هوية المالك',
                            'السائق الحالى',
                            'رقم اللوحة إنجليزى',
                            'رقم اللوحة عربى',
                            'القيمة الحالية للسيارة'
                        ];
                        break;
                    case 'dates':
                        $heading_data   = [
                            'العلامة التجارية',
                            'الطراز',
                            'المالك',
                            'هوية المالك',
                            'السائق الحالى',
                            'رقم اللوحة إنجليزى',
                            'رقم اللوحة عربى',
                            'إنتهاء الإستمارة',
                            'إنتهاء الفحص',
                            'تاريخ بداية كارت الميزان',
                            'تاريخ إنتهاء كارت الميزان'
                        ];
                    case 'weights':
                        $heading_data   = [
                            'العلامة التجارية',
                            'الطراز',
                            'المالك',
                            'هوية المالك',
                            'السائق الحالى',
                            'رقم اللوحة إنجليزى',
                            'رقم اللوحة عربى',
                            'وزن االمركبة'
                        ];
                        break;
                }

                if(array_diff($heading_data,$vehiclesData[0])){
                    return back()->withErrors(['error_msg'=>'الملف غير مطابق للمواصفات']);
                }

                DB::beginTransaction();
                try{
                    if($dataFile->vehicles_data_file_type == 'values'){
                        for($counter = 1;$counter < count($vehiclesData);$counter++){
                            $vehicle_plate_en   = $vehiclesData[$counter][5];
                            $vehicle_new_val    = floatval($vehiclesData[$counter][7]);
                            $exploded_plate_en  = explode(' ', $vehicle_plate_en);
                            if(empty($vehicle_plate_en) || empty($vehicle_new_val) || (!isset($exploded_plate_en[0])) || (!isset($exploded_plate_en[1])) || empty($exploded_plate_en[0]) || empty($exploded_plate_en[1])){
                                DB::rollBack();
                                return back()->withErrors(['error_msg'=>'يرجى ملئ جميع البيانات المطلوبة بالملف']);
                            }

                            $vehicle =  Vehicle::where('vehicle_plate_char_en',$exploded_plate_en[1])
                                ->where('vehicle_plate_no_en',$exploded_plate_en[0])
                                ->first();
                            if(empty($vehicle)){
                                DB::rollBack();
                                return back()->withErrors(['error_msg'=>'لم يتم التعرف على بعض المركبات بالملف يرجى التأكد من صحة بيانات المركبات']);
                            }
                            if($vehicle_new_val != $vehicle->vehicle_current_price){
                                VehicleUpdate::create([
                                    'vehicle_id'        => $vehicle->id,
                                    'modified_attribute'=> 'vehicle_current_price',
                                    'old_value'         => $vehicle->vehicle_current_price,
                                    'new_value'         => $vehicle_new_val,
                                    'modified_by'       => Auth::user()->id
                                ]);
                                $vehicle->vehicle_current_price = $vehicle_new_val;
                                $vehicle->save();
                            }
                        }
                    }else if($dataFile->vehicles_data_file_type == 'weights'){
                        for($counter = 1;$counter < count($vehiclesData);$counter++){
                            $vehicle_plate_en   = $vehiclesData[$counter][5];
                            $vehicle_new_weight = floatval($vehiclesData[$counter][7]);
                            $exploded_plate_en  = explode(' ', $vehicle_plate_en);
                            if(empty($vehicle_plate_en) || empty($vehicle_new_weight) || (!isset($exploded_plate_en[0])) || (!isset($exploded_plate_en[1])) || empty($exploded_plate_en[0]) || empty($exploded_plate_en[1])){
                                DB::rollBack();
                                return back()->withErrors(['error_msg'=>'يرجى ملئ جميع البيانات المطلوبة بالملف']);
                            }

                            $vehicle =  Vehicle::where('vehicle_plate_char_en',$exploded_plate_en[1])
                                ->where('vehicle_plate_no_en',$exploded_plate_en[0])
                                ->first();
                            if(empty($vehicle)){
                                DB::rollBack();
                                return back()->withErrors(['error_msg'=>'لم يتم التعرف على بعض المركبات بالملف يرجى التأكد من صحة بيانات المركبات']);
                            }
                            if($vehicle_new_weight != $vehicle->vehicle_weight){
                                VehicleUpdate::create([
                                    'vehicle_id'        => $vehicle->id,
                                    'modified_attribute'=> 'vehicle_weight',
                                    'old_value'         => $vehicle->vehicle_weight,
                                    'new_value'         => $vehicle_new_weight,
                                    'modified_by'       => Auth::user()->id
                                ]);
                                $vehicle->vehicle_weight = $vehicle_new_weight;
                                $vehicle->save();
                            }
                        }
                    }else if($dataFile->vehicles_data_file_type == 'dates'){
                        for($counter = 1;$counter < count($vehiclesData);$counter++){
                            $vehicle_plate_en                       = $vehiclesData[$counter][5];
                            $vehicle_license_end_date               = $vehiclesData[$counter][7];
                            $vehicle_periodic_inspection_end_date   = $vehiclesData[$counter][8];
                            $vehicle_balance_card_start_date        = $vehiclesData[$counter][9];
                            $vehicle_balance_card_end_date          = $vehiclesData[$counter][10];
                            $exploded_plate_en  = explode(' ', $vehicle_plate_en);
                            if(empty($vehicle_plate_en) || (empty($vehicle_license_end_date) && empty($vehicle_periodic_inspection_end_date) && empty($vehicle_balance_card_start_date) && empty($vehicle_balance_card_end_date)) || (!isset($exploded_plate_en[0])) || (!isset($exploded_plate_en[1])) || empty($exploded_plate_en[0]) || empty($exploded_plate_en[1])){
                                DB::rollBack();
                                return back()->withErrors(['error_msg'=>'يجب إدخال قيمة أحد التواريخ المطلوبة على الأقل لكل مركبة بالملف']);
                            }


                            $vehicle =  Vehicle::where('vehicle_plate_char_en',$exploded_plate_en[1])
                                ->where('vehicle_plate_no_en',$exploded_plate_en[0])
                                ->first();
                            if(empty($vehicle)){
                                DB::rollBack();
                                return back()->withErrors(['error_msg'=>'لم يتم التعرف على بعض المركبات بالملف يرجى التأكد من صحة بيانات المركبات']);
                            }
                            if(!empty($vehicle_license_end_date)){
                                $timeStamp = (strtotime($vehicle_license_end_date))?strtotime($vehicle_license_end_date):Date::excelToTimestamp($vehicle_license_end_date);
                                if($timeStamp){
                                    $newDate = date('Y-m-d',$timeStamp);
                                    if($newDate != $vehicle->vehicle_license_end_date){
                                        VehicleUpdate::create([
                                            'vehicle_id'        => $vehicle->id,
                                            'modified_attribute'=> 'vehicle_license_end_date',
                                            'old_value'         => $vehicle->vehicle_license_end_date,
                                            'new_value'         => $newDate,
                                            'modified_by'       => Auth::user()->id
                                        ]);
                                        $vehicle->vehicle_license_end_date = $newDate;
                                    }
                                }else{
                                    DB::rollBack();
                                    return back()->withErrors(['error_msg'=>'بعض صيغ التواريخ المدخلة غير صحيحة'.' '.$vehicle_license_end_date]);
                                }
                            }
                            if(!empty($vehicle_periodic_inspection_end_date)){
                                $timeStamp = (strtotime($vehicle_periodic_inspection_end_date))?strtotime($vehicle_periodic_inspection_end_date):Date::excelToTimestamp($vehicle_periodic_inspection_end_date);
                                if($timeStamp){
                                    $newDate = date('Y-m-d',$timeStamp);
                                    if($newDate != $vehicle->vehicle_periodic_inspection_end_date){
                                        VehicleUpdate::create([
                                            'vehicle_id'        => $vehicle->id,
                                            'modified_attribute'=> 'vehicle_periodic_inspection_end_date',
                                            'old_value'         => $vehicle->vehicle_periodic_inspection_end_date,
                                            'new_value'         => $newDate,
                                            'modified_by'       => Auth::user()->id
                                        ]);
                                        $vehicle->vehicle_periodic_inspection_end_date = $newDate;
                                    }
                                }else{
                                    DB::rollBack();
                                    return back()->withErrors(['error_msg'=>'بعض صيغ التواريخ المدخلة غير صحيحة'.' '.$vehicle_periodic_inspection_end_date]);
                                }
                            }
                            if(!empty($vehicle_balance_card_start_date)){
                                $timeStamp = (strtotime($vehicle_balance_card_start_date))?strtotime($vehicle_balance_card_start_date):Date::excelToTimestamp($vehicle_balance_card_start_date);
                                if($timeStamp){
                                    $newDate = date('Y-m-d',$timeStamp);
                                    if($newDate != $vehicle->vehicle_balance_card_start_date){
                                        VehicleUpdate::create([
                                            'vehicle_id'        => $vehicle->id,
                                            'modified_attribute'=> 'vehicle_balance_card_start_date',
                                            'old_value'         => $vehicle->vehicle_balance_card_start_date,
                                            'new_value'         => $newDate,
                                            'modified_by'       => Auth::user()->id
                                        ]);
                                        $vehicle->vehicle_balance_card_start_date = $newDate;
                                    }
                                }else{
                                    DB::rollBack();
                                    return back()->withErrors(['error_msg'=>'بعض صيغ التواريخ المدخلة غير صحيحة'.' '.$vehicle_balance_card_start_date]);
                                }
                            }
                            if(!empty($vehicle_balance_card_end_date)){
                                $timeStamp = (strtotime($vehicle_balance_card_end_date))?strtotime($vehicle_balance_card_end_date):Date::excelToTimestamp($vehicle_balance_card_end_date);
                                if($timeStamp){
                                    $newDate = date('Y-m-d',$timeStamp);
                                    if($newDate != $vehicle->vehicle_balance_card_end_date) {
                                        VehicleUpdate::create([
                                            'vehicle_id' => $vehicle->id,
                                            'modified_attribute' => 'vehicle_balance_card_end_date',
                                            'old_value' => $vehicle->vehicle_balance_card_end_date,
                                            'new_value' => $newDate,
                                            'modified_by' => Auth::user()->id
                                        ]);
                                        $vehicle->vehicle_balance_card_end_date = $newDate;
                                    }
                                }else{
                                    DB::rollBack();
                                    return back()->withErrors(['error_msg'=>'بعض صيغ التواريخ المدخلة غير صحيحة'.' '.$vehicle_balance_card_end_date]);
                                }
                            }
                            $vehicle->save();
                        }
                    }
                    $dataFile->is_processed = true;
                    $dataFile->save();
                    DB::commit();
                    return back()->with('success_msg','تمت معالجة بيانات الملف بنجاح');
                }catch (Exception $e){
                    DB::rollBack();
//                    dd($e);
                    return back()->withErrors(['error_msg'=>'فشلت عملية معالجة بيانات الملف']);
                }
            }
        }else{
            return back()->withErrors(['error_msg'=>'تم إستيراد بيانات الملف سابقا']);
        }

    }

    public function deleteVehiclesDataFile(VehiclesDataFile $dataFile){
        if(!Auth::user()->hasPermission('Edit Vehicles Data','Delete')){
            abort(403);
        }
        if(!$dataFile->is_processed){
            if($dataFile->delete()){
                return back()->with('success_msg','تمت عملية حذف الملف بنجاح');
            }else{
                return back()->withErrors(['error_msg'=>'فشلت عملية حذف ملف البيانات']);
            }
        }else{
            return back()->withErrors(['error_msg'=>'لا يمكن حذف الملف المورد']);
        }
    }


    /***************************************************/
    /**************** Open Balances ********************/
    public function OpenBalances(){
        if(Auth::user()->email!="admin@admin.com"){
            abort(403);
        }
        $pageTitle  = 'الأرصدة الإفتتاحية';
        return view('vms::vehicles.openBalances',compact(['pageTitle']));
    }


    public function uploadOpenBalances(Request $request){
        if(Auth::user()->email!="admin@admin.com"){
            abort(403);
        }
        $request->validate([
            'workshop_audit_file'        => 'required|file|mimes:xls,xlsx|max:20480'
        ]);
        $filePath = $request->file('workshop_audit_file')->store('public/workshop_audit_files');
        if(!$filePath){
            return back()->withErrors(['error_msg'=>'فشلت عملية إضافة المرفق']);
        }
        $data = Excel\Facades\Excel::toArray(new RowsImport,$filePath);
        $audit_data = $data[0];
        $classes    = [];
        $types      = [];
        $units      = [];
        DB::beginTransaction();
        try{
            $invoice = PurchaseInvoice::findOrFail(1);
            for($counter = 1;$counter < count($audit_data);$counter++){
                if(!isset($classes[trim($audit_data[$counter][2])])){
                    $itemClassification = new StoreItemClassification([
                        'item_classification_ar'    =>trim($audit_data[$counter][2]),
                        'item_classification_en'    =>trim($audit_data[$counter][2]),
                        'added_by'                  =>Auth::user()->id
                    ]);
                    $itemClassification->save();
                    $classes[trim($audit_data[$counter][2])]  = $itemClassification->id;
                }
                if(!isset( $units[trim($audit_data[$counter][5])])){
                    $itemUnit = new StoreItemUnit([
                        'item_unit_ar'  =>trim($audit_data[$counter][5]),
                        'item_unit_en'  =>trim($audit_data[$counter][5]),
                        'added_by'      =>Auth::user()->id
                    ]);
                    $itemUnit->save();
                    $units[trim($audit_data[$counter][5])] = $itemUnit->id;
                }
                if(!isset($types[trim($audit_data[$counter][3]).'___'.trim($audit_data[$counter][4])])){
                    $itemType = new StoreItemType([
                        'item_classification_id'=>$classes[trim($audit_data[$counter][2])],
                        'item_type_ar'          =>trim($audit_data[$counter][3]),
                        'item_type_en'          =>trim($audit_data[$counter][4]),
                        'added_by'              =>Auth::user()->id
                    ]);
                    $itemType->save();
                    $types[trim($audit_data[$counter][3]).'___'.trim($audit_data[$counter][4])] = $itemType->id;
                }
                $storeItem = new StoreItem([
                    'item_code'             => intval($audit_data[$counter][1]),
                    'item_type_id'          => $types[trim($audit_data[$counter][3]).'___'.trim($audit_data[$counter][4])],
                    'item_trademark_id'     =>null,
                    'item_specifications'   =>null,
                    'item_description_ar'   =>trim($audit_data[$counter][3]),
                    'item_description_en'   =>trim($audit_data[$counter][4]),
                    'item_unit_id'          =>$units[trim($audit_data[$counter][5])],
                    'maximum_quantity'      =>null,
                    'added_by'              =>Auth::user()->id
                ]);
                $storeItem->save();

                $quantity   = intval($audit_data[$counter][7]);
                $unitPrice  = round(doubleval($audit_data[$counter][6]),2);
                $totPrice   = round(doubleval($audit_data[$counter][6]) * intval($audit_data[$counter][7]),2);
                if($quantity > 0){
                    $invoiceItem = new PurchaseInvoiceItem([
                        'invoice_id'                => 1,
                        'store_item_id'             => $storeItem->id,
                        'purchase_requester_id'     => null,
                        'purchase_request_id'       => null,
                        'vehicle_id'                => null,
                        'quantity'                  => $quantity,
                        'unit_price_without_vat'    => $unitPrice,
                        'vat_percentage'            => 0,
                        'unit_price_vat_amount'     => 0,
                        'unit_price'                => $unitPrice,
                        'total_price_without_vat'   => $totPrice,
                        'total_price'               => $totPrice,
                        'item_notes'                => null,
                        'added_by'                  => Auth::user()->id
                    ]);
                    $invoiceItem->save();
                    /*$itemEntry = new StoreItemEntry([
                        'store_item_id'         => $storeItem->id,
                        'purchase_requester_id' => null,
                        'purchase_request_id'   => null,
                        'purchase_invoice_id'   => 1,
                        'vehicle_id'            => null,
                        'quantity'              => $quantity,
                        'unit_price'            => $unitPrice,
                        'total_price'           => $totPrice,
                        'is_opening_balance'    => true,
                        'added_by'              => Auth::user()->id
                    ]);
                    $itemEntry->save();
                    $quantity = new StoreItemQuantity([
                        'store_item_id'         => $storeItem->id,
                        'vehicle_id'            => null,
                        'entry_quantity'        => $quantity,
                        'available_quantity'    => $quantity,
                        'entry_unit_price'      => $unitPrice,
                        'avg_unit_price'        => $unitPrice,
                        'added_by'              => Auth::user()->id
                    ]);
                    $itemEntry->storeQuantity()->save($quantity);*/
                }
            }

            $tot_invoice = $invoice->items()->sum('total_price');
            $invoice->total_amount_without_vat  = $tot_invoice;
            $invoice->total_amount              = $tot_invoice;
            $invoice->vat_amount                = 0;
            $invoice->vat_percentage            = 0;
            $invoice->save();

            DB::commit();
            return back()->with('success_msg','تمت معالجة بيانات الملف بنجاح');
        }catch (Exception $e){
            DB::rollBack();
            return back()->withErrors(['error_msg'=>'فشلت عملية معالجة بيانات الملف'.'<br />'.$e->getMessage()]);
        }
    }
    /***************************************************/
}