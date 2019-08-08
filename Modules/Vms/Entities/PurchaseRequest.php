<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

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


        'is_approved',
        'approved_by',
        'approved_at',
        'added_by',
    ];


    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    public function approvedBy(){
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
