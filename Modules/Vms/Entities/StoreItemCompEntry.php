<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DateTimeInterface;

class StoreItemCompEntry extends Model
{
    use SoftDeletes;
    protected $table= "store_itemComp_entries";
    protected $fillable = [
        'store_item_id',
        'purchase_requester_id',
        'purchase_request_id',
        'purchase_invoice_id',
//        'supplier_id',
        'vehicle_id',
        'quantity',
        'unit_price',
        'total_price',
        'entry_notes',
        'entry_attachment',
        'is_opening_balance',
        'added_by'
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    public function storeItem(){
        return $this->belongsTo(StoreItem::class,'store_item_id');
    }

    public function purchaseRequest(){
        return $this->belongsTo(PurchaseRequest::class,'purchase_request_id');
    }

    public function purchaseRequester(){
        return $this->belongsTo(StorePurchaseRequester::class,'purchase_requester_id');
    }

    public function purchaseInvoice(){
        return $this->belongsTo(PurchaseInvoice::class,'purchase_invoice_id');
    }

    public function vehicle(){
        return $this->belongsTo(Vehicle::class,'vehicle_id');
    }

    public function storeCompQuantity(){
        return $this->hasOne(StoreItemCompQuantity::class, 'store_item_entry_id');
    }

    public function quantitiesLog(){
        return $this->hasMany(StoreItemEntryQuantityLog::class, 'log_entry_id');
    }

    public function entryReturn(){
        return $this->hasOne(StoreItemReturn::class,'item_entry_id');
    }

    public function getInvoiceDateAttribute()
    {
        return date($this->purchaseInvoice()->first()->invoice_date);

    }

}