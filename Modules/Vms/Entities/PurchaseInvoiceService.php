<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class PurchaseInvoiceService extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'invoice_id',
        'service_description',
        'unit_id',
        'quantity',
        'unit_price',
        'total_price',
        'service_notes',
        'added_by',
    ];

    public function invoice(){
        return $this->belongsTo(PurchaseInvoice::class,'invoice_id');
    }

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    public function unit(){
        return $this->belongsTo(StoreItemUnit::class,'unit_id');
    }
}
