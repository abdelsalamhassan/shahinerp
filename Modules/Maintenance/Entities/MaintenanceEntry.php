<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
class MaintenanceEntry extends Model
{
    use SoftDeletes;

    protected $appends = [
        'invoice_date',
    ];

    protected $fillable = [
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
        'added_by'
    ];

    public function user()
    {
        return $this->belongsTo(User::class,'added_by');
    }

    public function MaintenanceItem()
    {
        return $this->belongsTo(MaintenanceItem::class,'item_id');
    }

    public function MaintenanceRequest()
    {
        return $this->belongsTo(MaintenanceRequest::class,'request_id');
    }

    public function MaintenanceInvoice()
    {
        return $this->belongsTo(MaintenanceInvoice::class,'invoice_id');
    }

    public function MaintenanceQuantity()
    {
        return $this->hasOne(MaintenanceQuantity::class,'entry_id');
    }

    public function getInvoiceDateAttribute()
    {
        return date($this->MaintenanceInvoice()->first()->invoice_date);

    }
    
}
