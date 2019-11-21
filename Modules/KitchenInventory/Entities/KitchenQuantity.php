<?php

namespace Modules\KitchenInventory\Entities;

use Illuminate\Database\Eloquent\Model;

class KitchenQuantity extends Model
{
    protected $fillable = [
        'entry_id',
        'available_primary_quantity',
        'available_secondary_quantity'
    ];

    public function kitchenEntry(){
        return $this->belongsTo(KitchenEntry::class);
    }
    public function quantity()
    {
        return $this->hasOne(KitchenQuantity::class,'entry_id');
    }
}
