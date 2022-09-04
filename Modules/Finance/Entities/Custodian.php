<?php

namespace Modules\Finance\Entities;

use Illuminate\Database\Eloquent\Model;

class Custodian extends Model
{
    protected $fillable = [
        'employee_number',
        'custodian_name_ar',
        'custodian_name_en',
        'phone_number',
    ];

    public function custody()
    {
        return $this->hasMany(Custody::class , 'custodian_id');
    }

}
