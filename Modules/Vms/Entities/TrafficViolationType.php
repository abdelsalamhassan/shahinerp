<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class TrafficViolationType extends Model
{
    use SoftDeletes;
    protected $fillable = ['violation_type_name_ar','violation_type_name_en','added_by'];


    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
