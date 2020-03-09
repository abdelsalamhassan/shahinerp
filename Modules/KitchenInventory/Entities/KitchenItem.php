<?php

namespace Modules\KitchenInventory\Entities;

use function doubleval;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DB;
use Modules\KitchenInventory\Entities\KitchenQuantity;


class KitchenItem extends Model
{
    use SoftDeletes;

    protected $appends = [
        'secondary_quantity',
        'price',
        'total_issue_price',
        'total_entry_price'
    ];

    protected $fillable =
        [
            'item_primary_unit_id',
            'item_secondary_unit_id',
            'item_description_ar',
            'item_description_en',
            'minimum_quantity',
            'maximum_quantity',
            'alpha_code',
            'added_by'
        ];

    public function user()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function itemPrimaryUnit()
    {
        return $this->belongsTo(KitchenItemUnit::class, 'item_primary_unit_id');
    }

    public function itemSecondaryUnit()
    {
        return $this->belongsTo(KitchenItemUnit::class, 'item_secondary_unit_id');
    }

    public function itemsEntries()
    {
        return $this->hasMany(KitchenEntry::class, 'item_id');
    }

    public function itemsIssues()
    {
        return $this->hasMany(KitchenIssue::class, 'item_id');
    }

    public function itemsQuantity()
    {
        return $this->hasMany(KitchenQuantity::class, 'item_id');
    }

    public function getSecondaryQuantityAttribute()
    {
        return doubleval($this->itemsQuantity()->sum('available_secondary_quantity'));
    }

    public function getPriceAttribute()
    {
        $items = $this->itemsQuantity()
                ->join('kitchen_entries', 'kitchen_entries.id', '=', 'kitchen_quantities.entry_id')
                ->selectRaw('SUM(available_secondary_quantity * secondary_unit_price) as available_price')
                ->get();

        return $items[0]->available_price;
    }


    public function getTotalIssuePriceAttribute()
    {
        return doubleval($this->itemsIssues()->sum('total_price'));

    }
    public function getTotalEntryPriceAttribute()
    {
        return doubleval($this->itemsEntries()->sum('total_price'));

    }

}
