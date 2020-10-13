<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class MaintenanceInvoice extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'invoice_number',
        'invoice_date',
        'supplier_id',
        'total_amount',
        'invoice_attachment',
        'invoice_notes',
        'is_saved',
        'saved_by',
        'saved_at',
        'is_accounting_approved',
        'accounting_approved_by',
        'accounting_approved_at',
        'is_finance_approved',
        'finance_approved_by',
        'finance_approved_at',
        'added_by',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function storeKeeper()
    {
        return $this->belongsTo(User::class, 'saved_by');
    }

    public function Accountant()
    {
        return $this->belongsTo(User::class, 'accounting_approved_by');
    }

    public function financeManager()
    {
        return $this->belongsTo(User::class, 'finance_approved_by');
    }

    public function supplier()
    {
        return $this->belongsTo(MaintenanceSupplier::class, 'supplier_id');
    }

    public function entryItems()
    {
        return $this->hasMany(MaintenanceEntry::class, 'invoice_id');
    }

    public function invoiceTaxes()
    {
        return $this->hasMany(MaintenanceInvoiceTax::class, 'invoice_id');
    }

}
