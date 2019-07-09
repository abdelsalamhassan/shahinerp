<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StoreItemReturn extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'item_issue_id',
        'item_entry_id',
        'vehicle_id',
        'return_quantity',
        'return_unit_price',
        'return_total_price',
        'return_attachment',
        'return_notes',
        'added_by'
    ];

    public function returnEntry()
    {
        return $this->belongsTo(StoreItemEntry::class,'item_entry_id');
    }

    public function returnIssue()
    {
        return $this->belongsTo(StoreItemIssue::class,'item_issue_id');
    }
}
