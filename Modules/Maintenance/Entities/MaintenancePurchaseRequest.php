<?php

namespace Modules\Maintenance\Entities;

use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaintenancePurchaseRequest extends Model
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
        'type',
        'type_id',
        'is_stores_approved',
        'stores_approved_by',
        'stores_approved_at',
        'is_purchases_approved',
        'purchases_approved_by',
        'purchases_approved_at',
        'is_finance_approved',
        'finance_approved_by',
        'finance_approved_at',
        'is_cfo_approved',
        'cfo_approved_by',
        'cfo_approved_at',
        'is_closed',
        'closed_by',
        'closed_at',
        'urgent',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function storeKeeper()
    {
        return $this->belongsTo(User::class, 'saved_by');
    }
    public function purchaseManager()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
    public function financeManager()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function items()
    {
        return $this->hasMany(MaintenancePurchaseRequestItem::class, 'request_id');
    }
    public function services()
    {
        return $this->hasMany(MaintenancePurchaseRequestService::class,'request_id');
    }

   

    
}
