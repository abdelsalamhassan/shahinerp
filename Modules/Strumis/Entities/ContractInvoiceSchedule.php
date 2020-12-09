<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContractInvoiceSchedule extends Model
{
    use SoftDeletes;
    protected $table = "ContractInvoiceSchedule";
    protected $primaryKey = "ContractInvoiceScheduleID";
    const CREATED_AT = "CreatedOn";
    const UPDATED_AT = "UpdatedOn";
    protected $fillable = [
        'ContractInvoiceScheduleID',
        'ContractID',
        'Name',
        'ExpectedInvoiceDate',
        'ExpectedInvoiceValue',
        'CostCodeID',
        'ActualInvoiceValue',
        'UpdatedOn',
        'UpdatedBy',
        'CreatedOn',
        'CreatedBy',
    ];
    public function contract(){
        return $this->belongsTo(Contract::class,'ContractID','ContractID');
    }
}
