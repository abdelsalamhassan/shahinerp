<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;
use DateTimeInterface;
use Illuminate\Database\Eloquent\SoftDeletes;
class VehicleMaintenanceService extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'purchase_request_id',
        'invoice_service_id',
//        'vehicle_id',
        'is_for_id',
        'is_for_type',
        'quantity',
        'unit_price',
        'total_price',
        'service_attachment',
        'service_notes',
        'added_by'
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }


    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    /*public function vehicle(){
        return $this->belongsTo(Vehicle::class,'vehicle_id');
    }*/

    public function getServiceVehicleAttribute(){
        if($this->is_for){
            if($this->is_for->plate_number){
                return $this->is_for->plate_number;
            }else if($this->is_for->job_order_number){
                return  $this->is_for->vehicle->plate_number;
            }
        }else{
            return __('vms::vehicle.workshop');
        }
    }

    public function purchaseInvoiceService(){
        return $this->belongsTo(PurchaseInvoiceService::class,'invoice_service_id');
    }

    public function purchaseRequest(){
        return $this->belongsTo(PurchaseRequest::class,'purchase_request_id');
    }


    public function is_for()
    {
        return $this->morphTo(__FUNCTION__, 'is_for_type', 'is_for_id');
    }


}