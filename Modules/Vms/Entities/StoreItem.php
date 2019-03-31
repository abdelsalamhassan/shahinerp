<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

class StoreItem extends Model
{
    protected $fillable = [ 'item_type_id', 'item_trademark_id', 'item_specifications','item_unit_id', 'maximum_quantity', 'added_by' ];//, 'item_current_cost'

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    public function itemType(){
        return $this->belongsTo(StoreItemType::class,'item_type_id');
    }

    public function itemTrademark(){
        return $this->belongsTo(StoreItemTrademark::class,'item_trademark_id');
    }

    public function itemUnit(){
        return $this->belongsTo(StoreItemUnit::class,'item_unit_id');
    }
}
