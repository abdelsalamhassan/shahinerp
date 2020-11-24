<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;

class ContractInvoiceSchedule extends Model
{
    protected $table = "contract_invoice_schedules";
    protected $primaryKey = "ContractInvoiceScheduleID";
    protected $fillable = [
        'ContractInvoiceScheduleID',
        'ContractID',
        'Name',
        'ExpectedInvoiceDate',
        'ExpectedInvoiceValue',
        'CostCodeID',
        'ActualInvoiceValue',
    ];
}
