<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class ItemIssueQuantity extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'item_issue_id',
        'quantity_id',
        'issue_quantity',
        'issue_unit_price',
        'added_by'
    ];
}
