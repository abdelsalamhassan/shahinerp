<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

class StoreItemEntry extends Model
{
    protected $fillable = [
        'store_item_id',
        'purchase_requester_id',
        'purchase_request_id',
        'purchase_invoice_id',
        'supplier_id',
        'vehicle_id',
        'quantity',
        'unit_price',
        'total_price',
        'entry_notes',
        'is_opening_balance',
        'added_by'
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

    public function quantity(){
        return $this->hasOne(StoreItemQuantity::class, 'store_item_entry_id');
    }

    public function quantitiesLog(){
        return $this->hasMany(StoreItemEntryQuantityLog::class, 'log_entry_id');
    }
}
