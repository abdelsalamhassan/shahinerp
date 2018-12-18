<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Vms\Entities\VehicleInsuranceCompany;

class VehicleInsurancePolicy extends Model
{
    protected $fillable = ['policy_number','start_date','expiry_date','insurance_company_id'];

    public function insuranceCompany(){
        return $this->belongsTo(VehicleInsuranceCompany::class,'insurance_company_id');
    }
}
