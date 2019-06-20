<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class PurchaseInvoiceItem extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'invoice_id',
        'store_item_id',
        'quantity',
        'unit_price',
        'total_price',
        'item_notes',
        'added_by',
    ];

    public function invoice(){
        return $this->belongsTo(PurchaseInvoice::class,'invoice_id');
    }

    public function storeItem(){
        return $this->belongsTo(StoreItem::class,'store_item_id');
    }

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
