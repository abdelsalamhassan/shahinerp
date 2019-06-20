<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

class StoreItem extends Model
{
    protected $fillable = [
        'item_type_id',
        'item_trademark_id',
        'item_specifications',
        'item_unit_id',
        'maximum_quantity',
        'avg_unit_price',
        'added_by'
    ];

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

    public function itemEntries(){
        return $this->hasMany(StoreItemEntry::class,'store_item_id');
    }

    public function itemIssues(){
        return $this->hasMany(StoreItemIssue::class,'store_item_id');
    }

    public function itemFreeQuantity(){
//        return StoreItemQuantity::where('store_item_id',$this->id)->whereNull('vehicle_id')->sum('quantity');
        return $this->itemQuantities()->whereNull('vehicle_id')->sum('available_quantity');
    }

    public function itemReservedQuantity(){
        return $this->itemQuantities()->whereNotNull('vehicle_id')->sum('available_quantity');
    }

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
