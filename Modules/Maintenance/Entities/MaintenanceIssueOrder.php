<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;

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

    public function getPriceAttribute()
    {
        return floatval($this->issues()
            ->sum('total_price')
        );
    }
}
