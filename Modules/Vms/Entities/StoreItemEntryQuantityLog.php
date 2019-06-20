<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;

class StoreItemEntryQuantityLog extends Model
{
    protected $fillable = [
        'log_entry_id',
        'quantity_id',
        'store_item_id',
        'store_item_entry_id',
        'vehicle_id',
        'entry_quantity',
        'available_quantity',
        'entry_unit_price',
        'avg_unit_price',
        'parent_quantity_id'
    ];
}
