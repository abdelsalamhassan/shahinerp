<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use Modules\Management\Entities\Tax;


class MaintenanceEntry extends Model
{
    use SoftDeletes;

    protected $appends = [
        'invoice_date',
    ];

    protected $fillable = [
        'code',
        'entry_code',
        'item_id',
        'request_id',
        'invoice_id',
        'primary_unit_quantity',
        'unit_quantity_coefficient',
        'secondary_unit_quantity',
        'primary_unit_price',
        'secondary_unit_price',
        'total_price',
        'expiry_date',
        'entry_notes',
        'is_opening_balance',
        'is_approved',
        'added_by',
        'shelve_id',
        'storage_id',
        'pr_paper_serial',
        'status',
        'price_with_vat',
        'vat_percentage',
        'vat_amount',
        'discount',
        'price_discount',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function item()
    {
        return $this->belongsTo(MaintenanceItem::class, 'item_id');
    }

    public function PurchaseRequest()
    {
        return $this->belongsTo(MaintenancePurchaseRequest::class, 'request_id');
    }

    public function MaintenanceInvoice()
    {
        return $this->belongsTo(MaintenanceInvoice::class, 'invoice_id');
    }

    public function issues()
    {
        return $this->hasMany(MaintenanceIssue::class, 'entry_id');
    }

    public function allocations()
    {
        return $this->hasMany(MaintenanceAllocation::class, 'entry_id')->where('available_secondary_quantity', '<>', '0');
    }

    public function getInvoiceDateAttribute()
    {
        return date($this->MaintenanceInvoice()->first()->invoice_date);
    }

    public function shelve()
    {
        return $this->belongsTo(MaintenanceShelve::class, 'shelve_id'); 
    }

    public function storage()
    {
        return $this->belongsTo(MaintenanceStorage::class, 'storage_id');
    }

    public function entryTaxes()
    {
        return $this->belongsToMany(Tax::class,'maintenance_entry_taxes', 'entry_id','tax_id');
    }
}
