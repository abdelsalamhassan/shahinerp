<?php

namespace Modules\KitchenInventory\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class KitchenItemUnit extends Model
{
    use SoftDeletes;
    protected $fillable = ['item_unit_ar', 'item_unit_en', 'added_by'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }


}
