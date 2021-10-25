<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Employee;

class MaintenanceIssue extends Model
{
    use SoftDeletes;

    protected $appends = [
        'order_date',
    ];

    protected $fillable = [
        'item_id',
        'entry_id',
        'issue_order_id',
        'primary_quantity',
        'secondary_quantity',
        'total_price',
        'issue_attachment',
        'issue_notes',
        'added_by',
        'received_by',
        'order_paper_serial',
    ];

    public function entry()
    {
        return $this->belongsTo(MaintenanceEntry::class, 'entry_id');
    }


    public function item()
    {
        return $this->belongsTo(MaintenanceItem::class, 'item_id');
    }

    public function issueOrder()
    {
        return $this->belongsTo(MaintenanceIssueOrder::class, 'issue_order_id');
    }

    public function getOrderDateAttribute()
    {
        return date($this->issueOrder()->first()->date);
    }

    public function receivedBy()
    {
        return $this->belongsTo(Employee::class, 'received_by');
    }

    public function orderPaperSerial()
    {
        return $this->hasMany(MaintenanceIssue::class , 'order_paper_order');
    }
}
