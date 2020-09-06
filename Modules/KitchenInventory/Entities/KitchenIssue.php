<?php

namespace Modules\KitchenInventory\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KitchenIssue extends Model
{
    use SoftDeletes;

    protected $appends = [
        'order_date',
    ];

    protected $fillable = [
        'item_id',
        'issue_order_id',
        'total_secondary_quantity',
        'total_price',
        'issue_attachment',
        'issue_notes',
        'added_by',
    ];

    public function issueQuantities()
    {
        return $this->belongsToMany(KitchenQuantity::class, 'kitchen_issue_quantities', 'issue_id', 'quantity_id')->withPivot(['id', 'primary_unit_quantity', 'secondary_unit_quantity', 'primary_unit_price', 'secondary_unit_price', 'total_price'])->withTimestamps();
    }

    public function item()
    {
        return $this->belongsTo(KitchenItem::class, 'item_id');
    }

    public function issueOrder()
    {
        return $this->belongsTo(KitchenIssueOrder::class, 'issue_order_id');
    }

    public function getOrderDateAttribute()
    {
        return date($this->issueOrder()->first()->date);
    }
}
