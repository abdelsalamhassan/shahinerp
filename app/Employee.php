<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use MichaelAChrisco\ReadOnly\ReadOnlyTrait;

class Employee extends Model
{
    use ReadOnlyTrait;
    protected $connection = 'mysql2';
    protected $table = 'hs_hr_employee';
    public $timestamps = false;
}
