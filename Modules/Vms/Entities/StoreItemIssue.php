<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

class StoreItemIssue extends Model
{
    protected $fillable = [
        'store_item_id',
        'vehicle_id',
        'quantity',
        'unit_price',
        'total_price',
        'issue_notes',
        'added_by'
    ];
}
