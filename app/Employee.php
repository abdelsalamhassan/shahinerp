<?php

namespace App;

use function doubleval;
use Illuminate\Database\Eloquent\Model;
use function intval;
use MichaelAChrisco\ReadOnly\ReadOnlyTrait;
use Modules\Maintenance\Entities\maintenanceJobOrder;
use Modules\Maintenance\Entities\MaintenanceRequest;
use Modules\Vms\Entities\VehicleMaintenanceJobOrder;


class Employee extends Model
{
    use ReadOnlyTrait;
    protected $connection = 'mysql2';
    protected $table = 'hs_hr_employee';
    protected $appends = ['total_salary','employee_name'];
    public $timestamps = false;

    
    public function __construct(array $attributes = [])
    {
        $this->table = $this->getConnection('mysql2')->getDatabaseName().'.'.$this->table;
        parent::__construct($attributes);
    }

    public function workLocation(){
        return $this->belongsTo(WorkLocation::class,'job_shift_id');
    }

    public function getTotalSalaryAttribute()
    {
        return  doubleval($this->emp_basic_salary) +
                doubleval($this->emp_normal_raise) +
                doubleval($this->emp_lunch_raise) +
                doubleval($this->emp_transport_raise) +
                doubleval($this->emp_other_raise) +
                doubleval($this->emp_clothes_raise) +
                doubleval($this->emp_endofservice_raise) +
                doubleval($this->emp_vacation_raise) +
                doubleval($this->emp_housing_raise) +
                doubleval($this->emp_incentive_additional_tasks);
    }

    public function getEmployeeNameAttribute(){
        // if(app()->getLocale() == 'en'){
        //     return $this->emp_eng_fname.' '.$this->emp_eng_mname.' '.$this->emp_eng_lname.' '.$this->emp_eng_gname;
        // }else{
            return $this->emp_first_name.' '.$this->emp_middle_name.' '.$this->emp_last_name.' '.$this->emp_grand_name;
        // }
    }

    public function getEmployeeNumberAttribute($value){
        return intval($value);
    }

    public function vechicleJobOrder()
    {
        return $this->belongsToMany(VehicleMaintenanceJobOrder::class, 'job_order_works', 'employee_id', 'type_id')->where('type', 'vehicleJO');
    }

    public function maintenanceJobOrder()
    {
        return $this->belongsToMany(MaintenanceJobOrder::class, 'job_order_works', 'employee_id', 'type_id')->where('type', 'maintenanceJO');
    }

    public function maintenanceRequest()
    {
        return $this->belongsToMany(MaintenanceRequest::class, 'job_order_works', 'employee_id', 'type_id')->where('type', 'maintenanceMR');
    }
}