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

    public function itemReservedQuantities(){
        return $this->hasMany(StoreItemQuantity::class,'store_item_id')->whereNotNull('vehicle_id')->where('available_quantity','>',0);
    }

    public function itemEntries(){
        return $this->hasMany(StoreItemEntry::class,'store_item_id');
    }

    public function itemIssues(){
        return $this->hasMany(StoreItemIssue::class,'store_item_id');
    }

    public function itemTotalQuantity(){
//        return StoreItemQuantity::where('store_item_id',$this->id)->whereNull('vehicle_id')->sum('quantity');
        return doubleval($this->itemQuantities()->sum('available_quantity'));
    }

    public function itemFreeQuantity(){
//        return StoreItemQuantity::where('store_item_id',$this->id)->whereNull('vehicle_id')->sum('quantity');
        return doubleval($this->itemQuantities()->whereNull('vehicle_id')->sum('available_quantity'));
    }

    public function itemReservedQuantity(){
        return doubleval($this->itemQuantities()->whereNotNull('vehicle_id')->sum('available_quantity'));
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

//    public function itemFreeQuantity(){
//
//        return $this->hasMany(StoreItemQuantity::class,'store_item_id')
//            ->selectRaw('store_item_id, sum(quantity) as free')->whereNull('vehicle_id')->groupBy('store_item_id');
//        /*return self::with(['StoreItemQuantity'=>function($query){
//            $query->whereNull('vehicle_id');
//        }])->sum('quantity');*/
//    }
//
//    public function itemReservedQuantity(){
//        return $this->hasMany(StoreItemQuantity::class,'store_item_id')
//            ->selectRaw('store_item_id, sum(quantity) as reserved')->whereNotNull('vehicle_id')->groupBy('store_item_id');
//        /*return self::with(['StoreItemQuantity'=>function($query){
//            $query->whereNotNull('vehicle_id');
//        }])->sum('quantity');*/
//    }


}