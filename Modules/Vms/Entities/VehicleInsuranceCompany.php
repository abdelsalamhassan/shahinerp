<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class VehicleInsuranceCompany extends Model
{
    use SoftDeletes;
    protected $fillable = ['vehicle_insurance_company_ar', 'vehicle_insurance_company_en', 'added_by'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
