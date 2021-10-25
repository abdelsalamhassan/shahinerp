<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\SoftDeletes;



class MaintenanceIssueOrder extends Model
{
    use SoftDeletes;

    protected $appends = [
        'price' , 'serviceprice'
    ];

    public function user()
    {
        return $this->belongsTo(User::class,'added_by');
    }
    public function issues()
    {
        return $this->hasMany(MaintenanceIssue::class,'issue_order_id');
    }
    public function serviceIssues()
    {
        return $this->hasMany(MaintenanceServiceIssue::class,'issue_order_id');
    }

    public function dailyIssues()
    {
        return $this->hasMany(MaintenanceIssue::class,'issue_order_id')->whereHas('issueOrder',function ($q){
            $q->where('type',  'maintenanceDaily');
        });
    }

    public function jobOrderIssues()
    {
        return $this->hasMany(MaintenanceIssue::class,'issue_order_id')->whereHas('issueOrder',function ($q){
            $q->where('type',  'maintenancejobOrder');
        });
    }

    public function maintenanceRequestIssues()
    {
        return $this->hasMany(MaintenanceIssue::class,'issue_order_id')->whereHas('issueOrder',function ($q){
            $q->where('type',  'maintenanceRequest');
        });
    }

    public function jobOrder()
    {
        return $this->belongsTo(MaintenanceJobOrder::class,'type_id')->where('type',  'maintenancejobOrder');
    }
    public function maintenanceRequest()
    {
        return $this->belongsTo(MaintenanceRequest::class,'type_id')->where('type',  'maintenanceRequest');
    }

    public function getPriceAttribute()
    {
        return floatval($this->issues()
            ->sum('total_price')
        );
    }
    public function getServicePriceAttribute()
    {
        return floatval($this->serviceIssues()
            ->sum('s_total_price')
        );
    }
}
