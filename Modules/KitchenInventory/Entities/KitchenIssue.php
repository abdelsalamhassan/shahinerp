<?php

namespace Modules\KitchenInventory\Entities;

use Illuminate\Database\Eloquent\Model;

class KitchenIssue extends Model
{
    protected $fillable = [
        'item_id',
        'issue_order_id',
        'total_secondary_quantity',
        'total_price',
        'issue_attachment',
        'issue_notes',
        'added_by'
    ];

    public function issueQuantities(){
        return $this->belongsToMany(KitchenQuantity::class,'kitchen_issue_quantities','issue_id','quantity_id')->withPivot(['primary_unit_quantity','secondary_unit_quantity','primary_unit_price','secondary_unit_price','total_price'])->withTimestamps();
    }

    public function item()
    {
        return $this->belongsTo(KitchenItem::class,'item_id');
    }
    
}
