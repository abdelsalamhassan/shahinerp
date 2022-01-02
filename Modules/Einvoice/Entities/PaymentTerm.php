<?php

namespace Modules\Einvoice\Entities;

use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\Model;

class PaymentTerm extends Model
{
    protected $fillable = [
        'payment_type_id',
        'name_ar',
        'name_en',
        'days',
        'created_by',
        'updated_by',
    ];

    public function paymentType(){
        return $this->belongsTo(PaymentType::class,'payment_type_id');
    }

    public function creator(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function updater(){
        return $this->belongsTo(User::class,'updated_by');
    }
}
