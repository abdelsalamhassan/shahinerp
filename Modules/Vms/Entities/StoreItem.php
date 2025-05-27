<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use function intval;
use Modules\Management\Entities\User;
use DateTimeInterface;

class StoreItem extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'item_code',
        'item_type_id',
        'item_trademark_id',
        'item_specifications',
        'item_description_ar',
        'item_description_en',
        'item_unit_id',
        'maximum_quantity',
        'avg_unit_price',
        'added_by'
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    public function itemType(){
        return $this->belongsTo(StoreItemType::class,'item_type_id');
    }

    public function itemTrademark(){
        return $this->belongsTo(StoreItemTrademark::class,'item_trademark_id');
    }

    public function itemUnit(){
        return $this->belongsTo(StoreItemUnit::class,'item_unit_id');
    }

    public function itemQuantities(){
        return $this->hasMany(StoreItemQuantity::class,'store_item_id');
    }

    public function itemFreeQuantities(){
        return $this->hasMany(StoreItemQuantity::class,'store_item_id')->whereNull('vehicle_id')->where('available_quantity','>',0);
    }

    public function itemReturnFreeQuantities(){
        return $this->hasMany(StoreItemReturn::class,'store_item_id')->whereNull('return_vehicle_id')->where('return_quantity','>',0);
    }


    public function itemReservedQuantities(){
        return $this->hasMany(StoreItemQuantity::class,'store_item_id')->whereNotNull('vehicle_id')->where('available_quantity','>',0);
    }


    public function itemCompQuantities(){
        return $this->hasMany(StoreItemCompQuantity::class,'store_item_id');
    }

    public function itemCompFreeQuantities(){
        return $this->hasMany(StoreItemCompQuantity::class,'store_item_id')->where('available_compQuantity','>',0);
    }

    public function itemCompReservedQuantities(){
        return $this->hasMany(StoreItemCompQuantity::class,'store_item_id')->whereNotNull('vehicle_id')->where('available_compQuantity','>',0);
    }


    public function invoiceItems(){
        return $this->hasMany(PurchaseInvoiceItem::class,'store_item_id');
    }

    public function invoiceItemsComp(){
        return $this->hasMany(PurchaseInvoiceItemComp::class,'store_item_id');
    }

    public function itemEntries(){
        return $this->hasMany(StoreItemEntry::class,'store_item_id');
    }

    public function itemCompEntries(){
        return $this->hasMany(StoreItemCompEntry::class,'store_item_id');
    }

    public function itemIssues(){

        return $this->hasMany(StoreItemIssue::class,'store_item_id');
    }

    public function itemReturns(){

        return $this->hasMany(StoreItemReturn::class,'store_item_id');
    }

    public function itemCompIssues(){
        return $this->hasMany(StoreItemCompIssue::class,'store_item_id');
    }

    public function itemTotalQuantity(){
        return doubleval($this->itemQuantities()->sum('available_quantity'));
    }
    public function itemCompTotalQuantity(){
        return doubleval($this->itemCompQuantities()->sum('available_compQuantity'));
    }

    public function itemFreeQuantity(){
        return doubleval($this->itemQuantities()->whereNull('vehicle_id')->sum('available_quantity'));
    }

//    public function itemReturnFreeQuantity(){
//        return doubleval($this->itemReturns()->whereNull('return_vehicle_id')->sum('return_quantity'));
//    }
    public function itemCompFreeQuantity(){
        return doubleval($this->itemCompQuantities()->sum('available_compQuantity'));
    }

    public function itemReservedQuantity(){
        return doubleval($this->itemQuantities()->whereNotNull('vehicle_id')->sum('available_quantity'));
    }
    public function itemCompReservedQuantity(){
        return doubleval($this->itemCompQuantities()->whereNotNull('vehicle_id')->sum('available_compQuantity'));
    }

    /* Defineing accessors */
    public function getItemDescriptionAttribute(){
        if(app()->getLocale() == 'en'){
            return $this->item_description_en;
        }else{
            return $this->item_description_ar;
        }
    }
    /* End Of Defineing accessors */

}
