<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DateTimeInterface;

class PurchaseInvoice extends Model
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
        'saved_at',
        'added_by',
        'unit_price_without_vat',
        'vat_percentage',
        'unit_price_vat_amount',
        'total_price_without_vat'
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    public function supplier(){
        return $this->belongsTo(StoreSupplier::class,'supplier_id');
    }

    public function items()
    {
        return $this->hasMany(PurchaseInvoiceItem::class,'invoice_id');
    }

    public function itemsComp()
    {
        return $this->hasMany(PurchaseInvoiceItemComp::class,'invoice_id');
    }

    public function services()
    {
        return $this->hasMany(PurchaseInvoiceService::class,'invoice_id');
    }

    public function storeKeeper(){
        return $this->belongsTo(User::class,'saved_by');
    }

    public function Accountant(){
        return $this->belongsTo(User::class,'accounting_approved_by');
    }

    public function financeManager(){
        return $this->belongsTo(User::class,'finance_approved_by');
    }
}
