<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class MaintenancePurchaseRequestItem extends Model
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
        return $this->belongsTo(User::class, 'added_by');
    }

    public function MaintenanceItem()
    {
        return $this->belongsTo(MaintenanceItem::class, 'item_id');
    }

    public function purchaseRequest()
    {
        return $this->belongsTo(MaintenancePurchaseRequest::class, 'request_id');
    }

    public function entryItems()
    {
        return $this->hasMany(MaintenanceEntry::class, 'item_id','item_id')->whereHas('MaintenanceInvoice', function ($query) {
            $query->where('is_finance_approved', 1);
        })->orderBy("id", "desc")->take(3);
    }
}
