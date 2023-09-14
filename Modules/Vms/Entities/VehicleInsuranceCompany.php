<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DateTimeInterface;

class VehicleInsuranceCompany extends Model
{
    use SoftDeletes;
    protected $fillable = ['vehicle_insurance_company_ar', 'vehicle_insurance_company_en', 'added_by','updated_by'];
    protected $appends  =['company_name'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function getCompanyNameAttribute(){
        if(app()->getLocale() == 'en'){
            return $this->vehicle_insurance_company_en;
        }else{
            return $this->vehicle_insurance_company_ar;
        }
    }
}