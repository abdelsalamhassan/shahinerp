<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class PurchaseRequestService extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'request_id',
        'service_description',
        'unit_id',
        'quantity',
        'vehicle_id',
        'service_notes',
        'added_by',
    ];


    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    public function storeItem(){
        return $this->belongsTo(StoreItem::class,'store_item_id');
    }

    public function vehicle(){
        return $this->belongsTo(Vehicle::class,'vehicle_id');
    }

    public function unit(){
        return $this->belongsTo(StoreItemUnit::class,'unit_id');
    }
}
