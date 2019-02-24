<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

class StoreItemUnit extends Model
{
    protected $fillable = ['item_unit_ar', 'item_unit_en', 'added_by'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
