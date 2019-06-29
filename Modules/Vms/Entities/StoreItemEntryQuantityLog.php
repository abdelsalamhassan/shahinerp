<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StoreItemEntryQuantityLog extends Model
{
    use SoftDeletes;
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
        'parent_quantity_id',
        'added_by'
    ];
}
