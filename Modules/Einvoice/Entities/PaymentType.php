<?php

namespace Modules\Einvoice\Entities;

use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\Model;

class PaymentType extends Model
{
    protected $fillable = [
        'name_ar',
        'name_en',
        'created_by',
        'updated_by'
    ];

    public function creator(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function updater(){
        return $this->belongsTo(User::class,'updated_by');
    }
}
