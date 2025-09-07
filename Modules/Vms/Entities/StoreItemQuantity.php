<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class StoreItemQuantity extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'store_item_id',
        'store_item_entry_id',
        'vehicle_id',
        'entry_quantity',
        'available_quantity',
        'entry_unit_price',
        'avg_unit_price',
        'parent_quantity_id',
        'added_by'
    ];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    public function storeItem(){
        return $this->belongsTo(StoreItem::class,'store_item_id');
    }

    public function storeItemEntry(){
        return $this->belongsTo(StoreItemEntry::class,'store_item_entry_id');
    }

    public function vehicle(){
        return $this->belongsTo(Vehicle::class,'vehicle_id')->withTrashed();
    }

    public function quantityIssues()
    {
        return $this->belongsToMany(StoreItemIssue::class,'item_issue_quantities','quantity_id','item_issue_id')->withPivot('issue_quantity', 'issue_unit_price');
    }

    public function quantityReturns(){
        return $this->belongsToMany(StoreItemReturn::class,'item_return_quantities','quantity_id','item_return_id')->withPivot('return_quantity','return_unit_price');
    }

    public function quantityReservedReturns(){
        return $this->belongsToMany(StoreItemReservedReturn::class,'item_return_reservedQuantities','quantity_id','item_return_id')->withPivot('return_quantity','return_unit_price');
    }

}
