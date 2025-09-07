<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DateTimeInterface;

class StoreItemReservedReturn extends Model
{
    use SoftDeletes;
    protected $table= "store_itemreserved_returns";
    protected $fillable = [
        'store_item_id',
      //  'item_entry_id',
        'purchase_invoice_id',
        'purchase_requester_id',
        'purchase_request_id',
//        'supplier_id',

//        'issued_for_id',
//        'issued_for_type',
        'return_vehicle_id',
        'return_quantity',
        'unit_price',
        'total_price',
//        'unit_price_without_vat',
//        'vat_percentage',
//        'unit_price_vat_amount',
//        'total_price_without_vat',
        'return_date',
        'return_number',
        'return_attachment',
        'return_notes',
       // 'is_opening_balance',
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

    public function purchaseInvoice(){
        return $this->belongsTo(PurchaseInvoice::class,'purchase_invoice_id');
    }

    public function purchaseRequest(){
        return $this->belongsTo(PurchaseRequest::class,'purchase_request_id');
    }

    public function purchaseRequester(){
        return $this->belongsTo(StorePurchaseRequester::class,'purchase_requester_id');
    }

//    public function issued_for()
//    {
//        return $this->morphTo(__FUNCTION__, 'issued_for_type', 'issued_for_id');
//    }

    public function vehicle(){
        return $this->belongsTo(Vehicle::class,'return_vehicle_id');
    }

//    public function storeQuantity(){
//        return $this->hasOne(StoreItemQuantity::class, 'store_item_entry_id');
//    }
//
//    public function quantitiesLog(){
//        return $this->hasMany(StoreItemEntryQuantityLog::class, 'log_entry_id');
//    }
//
//   public function returnEntry(){
//        return $this->hasMany(StoreItemEntry::class,'item_return_id');
//    }

    public function returnQuantities()
    {
//      return $this->belongsToMany(StoreItemQuantity::class,'item_return_quantities','item_return_id','quantity_id')->whereNull('item_return_quantities.deleted_at')->withPivot('return_quantity', 'return_unit_price')->withTimestamps();
        return $this->belongsToMany(StoreItemQuantity::class,'item_return_quantities','item_return_id','quantity_id')->withPivot('return_quantity', 'return_unit_price')->withTimestamps();
    }

//    public function getInvoiceDateAttribute()
//    {
//        return date($this->purchaseInvoice()->first()->invoice_date);
//
//    }

}
