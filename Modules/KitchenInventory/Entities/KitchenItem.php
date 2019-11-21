<?php

namespace Modules\KitchenInventory\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;


class KitchenItem extends Model
{
    use SoftDeletes;

    protected $appends = [
        'quantity',
        'price'
    ];


    protected $fillable =
    [
        'item_primary_unit_id',
        'item_secondary_unit_id',
        'item_description_ar',
        'item_description_en',
        'minimum_quantity',
        'maximum_quantity',
        'added_by'
    ];

    public function user()
    {
        return $this->belongsTo(User::class,'added_by');
    }
    public function itemPrimaryUnit()
    {
        return $this->belongsTo(KitchenItemUnit::class,'item_primary_unit_id');
    }
    public function itemSecondaryUnit()
    {
        return $this->belongsTo(KitchenItemUnit::class,'item_secondary_unit_id');
    }
    public function itemsEntries()
    {
        return $this->hasMany(KitchenEntry::class,'item_id');
    }
    public function getQuantityAttribute()
    {
        return intval($this->itemsEntries()
            ->sum('secondary_unit_quantity')
        )
            ;
    }


}
