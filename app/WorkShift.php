<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use MichaelAChrisco\ReadOnly\ReadOnlyTrait;

class WorkShift extends Model
{
    //
    use ReadOnlyTrait;
    protected $connection = 'mysql2';
    protected $table = 'hs_hr_workshift';
    public $timestamps = false;

    public function workLocation(){
        return $this->belongsTo(WorkLocation::class,'locid');
    }
}
