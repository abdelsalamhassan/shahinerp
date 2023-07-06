<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Maintenance\Entities\MaintenanceItem;
use Modules\Management\Entities\User;

class PurchaseRequestItem extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'request_id',
        'store_item_id',
        'vehicle_id',
        'quantity',
        'stock_quantity',
        'item_notes',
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
    
/*     public function items()
    {
        return $this->belongsTo(MaintenanceItem::class);
    } */
/* 
    public function purchaseRequest(){
        return $this->belongsTo(PurchaseRequest::class,'request_id');
    } */

}