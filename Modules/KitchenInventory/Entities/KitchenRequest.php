<?php

namespace Modules\KitchenInventory\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;
use Modules\Vms\Entities\PurchaseRequestItem;
use Illuminate\Database\Eloquent\SoftDeletes;


class KitchenRequest extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'request_number',
        'request_date',
        'request_notes',
        'request_attachment',
        'is_saved',
        'saved_by',
        'saved_at',
        'is_approved',
        'approved_by',
        'approved_at',
        'added_by',
    ];


    public function user()
    {
        return $this->belongsTo(User::class,'added_by');
    }

    public function storeKeeper()
    {
        return $this->belongsTo(User::class,'saved_by');
    }

    public function financeManager()
    {
        return $this->belongsTo(User::class,'approved_by');
    }

    public function items()
    {
        return $this->hasMany(PurchaseRequestItem::class,'request_id');
    }
}
