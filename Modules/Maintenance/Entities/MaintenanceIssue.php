<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class MaintenanceIssue extends Model
{
    use SoftDeletes;

    protected $appends = [
        'order_date',
    ];

    protected $fillable = [
        'item_id',
        'issue_order_id',
        'total_secondary_quantity',
        'total_price',
        'issue_attachment',
        'issue_notes',
        'added_by'
    ];

    public function issueTransactions()
    {
        return $this->belongsToMany(MaintenanceEntry::class,'maintenance_issue_quantities','issue_id','entry_id')
        ->with(['entryTransactions']);

    }
    public function transactions()
    {
        return $this->hasMany(MaintenanceIssueQuantities::class);
    }

    public function item()
    {
        return $this->belongsTo(MaintenanceItem::class,'item_id');
    }

    public function issueOrder()
    {
        return $this->belongsTo(MaintenanceIssueOrder::class,'issue_order_id');
    }
    public function getOrderDateAttribute()
    {
        return date($this->issueOrder()->first()->date);

    }
}
