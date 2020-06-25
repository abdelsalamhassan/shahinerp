<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

class VehicleMaintenanceService extends Model
{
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


    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    /*public function vehicle(){
        return $this->belongsTo(Vehicle::class,'vehicle_id');
    }*/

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
