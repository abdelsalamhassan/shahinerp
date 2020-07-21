<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use MichaelAChrisco\ReadOnly\ReadOnlyTrait;

class WorkLocation extends Model
{
    use ReadOnlyTrait;
    protected $connection = 'mysql2';
    protected $table = 'hs_hr_work_locations';
    public $timestamps = false;

    public function employees(){
        return $this->hasMany(Employee::class,'job_shift_id');
    }

    public function workShifts(){
        return $this->hasMany(WorkShift::class,'locid');
    }
}
