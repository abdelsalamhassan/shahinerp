<?php

namespace Modules\KitchenInventory\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KitchenQuantity extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'entry_id',
        'item_id',
        'available_primary_quantity',
        'available_secondary_quantity'
    ];


    public function kitchenEntry()
    {
        return $this->belongsTo(KitchenEntry::class,'entry_id');
    }
    public function KitchenItem()
    {
        return $this->belongsTo(KitchenItem::class,'item_id');
    }


}
