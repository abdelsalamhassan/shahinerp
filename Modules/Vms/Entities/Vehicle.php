<?php

namespace Modules\Vms\Entities;

use Modules\Vms\Entities\Trip;
use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Modules\Production\Entities\Delivery;

use Illuminate\Database\Eloquent\SoftDeletes;
use DateTimeInterface;


class Vehicle extends Model
{
    use SoftDeletes;
    protected $casts = ['deleted_at'=>'datetime'];
    protected $appends=['plate_number'];
    protected $fillable = [
        'vehicle_type_id',
        'vehicle_trademark_id',
        'vehicle_model_id',
        'vehicle_color_id',
        'vehicle_manufacturing_year',
//        'vehicle_description',
        'vehicle_plate_char_ar',
        'vehicle_plate_no_ar',
        'vehicle_plate_char_en',
        'vehicle_plate_no_en',
        'vehicle_GPS_serial',
        'vehicle_driver_id',
        'vehicle_service_location_id',
        'vehicle_insurance_policy_id',
        'vehicle_insurance_type_id',
        'vehicle_working_status',
        'vehicle_status_id',
        'vehicle_owner_id',
        'vehicle_ownership_status_id',
        'vehicle_chassis_number',
        'vehicle_engine_number',
        'vehicle_gear_number',
        'vehicle_license_number',
//        'vehicle_license_number',
        'vehicle_weight',
        'vehicle_license_end_date',
        'vehicle_periodic_inspection_end_date',
        'vehicle_balance_card_start_date',
        'vehicle_balance_card_end_date',
        'vehicle_current_price',
        'vehicle_notes',
        'is_external_vehicle',
        'vehicle_added_by'
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function vehicleType(){
        return $this->belongsTo(VehicleType::class);
    }

    public function vehicleTrademark(){
        return $this->belongsTo(VehicleTrademark::class);
    }

    public function vehicleModel(){
        return $this->belongsTo(VehicleModel::class);
    }

    public function vehicleColor(){
        return $this->belongsTo(VehicleColor::class);
    }

    public function vehicleDriver(){
        return $this->belongsTo(VehicleDriver::class);
    }
    public function trips(){
        return $this->hasMany(Trip::class ,'vehicle_id');
    }

    public function previousDrivers(){
        return $this->hasMany(VehiclePreviousDriver::class);
    }

    public function serviceLocation(){
        return $this->belongsTo(VehicleServiceLocation::class,'vehicle_service_location_id');
    }

    public function insurancePolicy(){
        return $this->belongsTo(VehicleInsurancePolicy::class,'vehicle_insurance_policy_id');
    }

    public function vehicleStatus(){
        return $this->belongsTo(VehicleStatus::class);
    }

    public function vehicleOwner(){
        return $this->belongsTo(VehicleOwner::class);
    }

    public function vehicleOwnershipStatus(){
        return $this->belongsTo(VehicleOwnershipStatus::class);
    }

    public function user(){
        return $this->belongsTo(User::class,'vehicle_added_by');
    }

    public function attachments(){
        return $this->hasMany(VehicleAttachment::class);
    }

    public function accessories(){
        return $this->hasMany(VehicleAccessory::class);
    }

    public function keys(){
        return $this->hasMany(VehicleKey::class);
    }

    public function insuranceType(){
        return $this->belongsTo(VehicleInsuranceType::class,'vehicle_insurance_type_id');
    }

    //Unknown function, Really i don't know why did i add it
    /*public function vehicleValues()
    {
        return $this->hasMany(VehicleValue::class);
    }*/

    /* Defineing accessors */
    public function getPlateNumberAttribute(){
        return $this->vehicle_plate_no_en.' '.$this->vehicle_plate_char_en .' - '. $this->vehicle_plate_char_ar.' '.$this->vehicle_plate_no_ar;
        /*if(app()->getLocale() == 'en'){
            return $this->vehicle_plate_no_en.' '.$this->vehicle_plate_char_en;
        }else{
            return $this->vehicle_plate_no_ar.' '.$this->vehicle_plate_char_ar;
        }*/
    }
    /* End Of Defineing accessors */

    public function issues()
    {
        return $this->morphMany('Modules\Vms\Entities\StoreItemIssue', 'issued_for');
    }
    public function returns()
    {
        return $this->hasMany('Modules\Vms\Entities\StoreItemReturn','return_vehicle_id');
    }

    public function externalMaintenanceServices()
    {
        return $this->morphMany('Modules\Vms\Entities\VehicleMaintenanceService', 'is_for');
    }

    public function jobOrder()
    {
        return $this->hasMany(VehicleMaintenanceJobOrder::class);
    }

    public function delivery()
    {
        return $this->belongsTo(Delivery::class);
    }
}
