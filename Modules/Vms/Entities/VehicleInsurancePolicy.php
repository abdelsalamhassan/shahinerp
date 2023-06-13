<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Vms\Entities\VehicleInsuranceCompany;
use Modules\Management\Entities\User;
use DateTimeInterface;

class VehicleInsurancePolicy extends Model
{
    use SoftDeletes;
    protected $fillable = ['insurance_company_id','policy_number','start_date','expiry_date','added_by','updated_by'];

    public function insuranceCompany(){
        return $this->belongsTo(VehicleInsuranceCompany::class,'insurance_company_id');
    }

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }
}
