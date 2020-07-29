<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\SoftDeletes;



class MaintenanceIssueOrder extends Model
{
    use SoftDeletes;

    protected $appends = [
        'price' 
    ];

    public function user()
    {
        return $this->belongsTo(User::class,'added_by');
    }
    public function issues()
    {
        return $this->hasMany(MaintenanceIssue::class,'issue_order_id');
    }
    public function jobOrder()
    {
        return $this->belongsTo(MaintenanceJobOrder::class,'type_id');
    }
    public function maintenanceRequest()
    {
        return $this->belongsTo(MaintenanceRequest::class,'type_id');
    }

    public function getPriceAttribute()
    {
        return floatval($this->issues()
            ->sum('total_price')
        );
    }
}
