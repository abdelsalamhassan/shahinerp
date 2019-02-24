<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

class StorePurchaseRequester extends Model
{
    protected $fillable = ['purchase_requester_ar', 'purchase_requester_en', 'added_by'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
