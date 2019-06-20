<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

class ItemIssueQuantity extends Model
{
    protected $fillable = [
        'item_issue_id',
        'quantity_id',
        'quantity',
        'unit_price',
        'added_by'
    ];
}
