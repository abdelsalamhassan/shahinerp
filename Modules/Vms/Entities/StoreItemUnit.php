<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DateTimeInterface;


class StoreItemUnit extends Model
{
    use SoftDeletes;
    protected $fillable = ['item_unit_ar', 'item_unit_en', 'added_by'];
    protected $appends = ['item_unit_name'];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    public function storeItem(){
        return $this->hasMany(StoreItem::class,'item_unit_id');
    }

    /* Defineing accessors */
    public function getItemUnitNameAttribute(){
        if(app()->getLocale() == 'en'){
            return $this->item_unit_en;
        }else{
            return $this->item_unit_ar;
        }
    }
    /* End Of Defineing accessors */
}