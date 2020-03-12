<?php

namespace Modules\KitchenInventory\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class KitchenEntry extends Model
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
//        'entry_attachment',
        'is_opening_balance',
        'is_approved',
        'added_by'
    ];

    public function user()
    {
        return $this->belongsTo(User::class,'added_by');
    }

    public function kitchenItem()
    {
        return $this->belongsTo(KitchenItem::class,'item_id');
    }

    public function kitchenRequest()
    {
        return $this->belongsTo(KitchenRequest::class,'request_id');
    }

    public function kitchenInvoice()
    {
        return $this->belongsTo(KitchenInvoice::class,'invoice_id');
    }
    public function KitchenQuantity()
    {
        return $this->hasOne(KitchenQuantity::class,'entry_id');
    }
    public function getInvoiceDateAttribute()
    {
        return date($this->kitchenInvoice()->first()->invoice_date);

    }

}
