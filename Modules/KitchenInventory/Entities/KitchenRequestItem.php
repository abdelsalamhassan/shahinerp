<?php

namespace Modules\KitchenInventory\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;


class KitchenRequestItem extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'request_id',
        'item_id',
        'quantity',
        'stock_quantity',
        'item_notes',
        'added_by',
    ];

    public function user()
    {
        return $this->belongsTo(User::class,'added_by');
    }

    public function kitchenItem()
    {
        return $this->belongsTo(KitchenItem::class,'item_id');
    }

    public function kitchenRequest()
    {
        return $this->belongsTo(kitchenRequest::class,'request_id');
    }
}
