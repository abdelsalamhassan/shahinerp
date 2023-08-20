<?php

namespace Modules\Vms\Entities;

use App\Employee;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class JobOrderWork extends Model
{
    use SoftDeletes;
    protected $guarded = [];
    protected $appends = ['work_duration'];

    public function employee()
    {
        return $this->belongsTo(Employee::class,'employee_id');
    }

    public function getWorkDurationAttribute(){

        return str_pad($this->work_hours,2,'0', STR_PAD_LEFT).':'.str_pad($this->work_minutes,2,'0', STR_PAD_LEFT);
    }

    public function jobOrder()
    {
        return $this->belongsTo(VehicleMaintenanceJobOrder::class,'type_id');

    }

    public function user()
    {
        return $this->belongsTo(User::class,'added_by');
    }
}