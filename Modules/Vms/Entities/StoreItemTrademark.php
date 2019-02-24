<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

class StoreItemTrademark extends Model
{
    protected $fillable = ['item_trademark_ar', 'item_trademark_en', 'added_by'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
