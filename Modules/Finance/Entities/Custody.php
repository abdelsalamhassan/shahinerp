<?php

namespace Modules\Finance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class Custody extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'custody_number',
//        'custody_description',
        'custodian',
        'custody_date',
        'custody_type',
        'total_price',
        'custody_attachment',
        'custody_notes',
        'added_by',
        'is_saved',
        'saved_at',
        'saved_by',
        'is_accounting_approved',
        'accounting_approved_at',
        'accounting_approved_by',
        'is_manager_approved',
        'manager_approved_at',
        'manager_approved_by ',



    ];

    public function custodyType()
    {
        return $this->belongsTo(CustodyType::class , 'custody_type_id');
    }
    public function custodian()
    {
        return $this->belongsTo(Custodian::class , 'custodian_id');
    }
    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
    public function savedBy(){
        return $this->belongsTo(User::class,'saved_by');
    }
    public function invoices(){
        return $this->hasMany(CustodyInvoice::class,'custody_id');
    }
    public function accountant(){
        return $this->belongsTo(User::class,'accounting_approved_by');
    }

    public function manager(){
        return $this->belongsTo(User::class,'manager_approved_by');
    }
}
