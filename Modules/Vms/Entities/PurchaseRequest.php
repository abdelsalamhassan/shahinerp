<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DateTimeInterface;

class PurchaseRequest extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'request_number',
        'request_date',
        'request_notes',
        'request_attachment',
        'is_saved',
        'saved_at',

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

        'is_approved',
        'approved_by',
        'approved_at',
        'added_by',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }



    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    public function storeManager(){
        return $this->belongsTo(User::class,'stores_approved_by');
    }
    public function purchaseManager(){
        return $this->belongsTo(User::class,'purchases_approved_by');
    }
    public function financeManager(){
        return $this->belongsTo(User::class,'finance_approved_by');
    }
    public function cfo(){
        return $this->belongsTo(User::class,'cfo_approved_by');
    }
    public function topManagement(){
        return $this->belongsTo(User::class,'approved_by');
    }

    public function items()
    {
        return $this->hasMany(PurchaseRequestItem::class,'request_id');
    }

    public function services()
    {
        return $this->hasMany(PurchaseRequestService::class,'request_id');
    }

}