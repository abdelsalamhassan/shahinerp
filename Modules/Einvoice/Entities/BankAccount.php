<?php

namespace Modules\Einvoice\Entities;

use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    protected $fillable = [
        'bank_id',
        'company_id',
        'account_number',
        'account_iban',
        'created_by',
        'updated_by',
    ];

    public function company(){
        return $this->belongsTo(Company::class);
    }

    public function bank(){
        return $this->belongsTo(Bank::class);
    }

    public function creator(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function updater(){
        return $this->belongsTo(User::class,'updated_by');
    }
}
