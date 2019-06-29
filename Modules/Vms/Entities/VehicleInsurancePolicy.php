<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Vms\Entities\VehicleInsuranceCompany;
use Modules\Management\Entities\User;

class VehicleInsurancePolicy extends Model
{
    use SoftDeletes;
    protected $fillable = ['policy_number','start_date','expiry_date','insurance_company_id','added_by'];

    public function insuranceCompany(){
        return $this->belongsTo(VehicleInsuranceCompany::class,'insurance_company_id');
    }

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
