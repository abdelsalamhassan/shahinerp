<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class StoreItemTrademark extends Model
{
    use SoftDeletes;
    protected $fillable = ['item_trademark_ar', 'item_trademark_en', 'added_by'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
