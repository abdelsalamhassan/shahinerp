<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DateTimeInterface;

class StoreItemTrademark extends Model
{
    use SoftDeletes;
    protected $fillable = ['item_trademark_ar', 'item_trademark_en', 'added_by'];
    protected $appends = ['trademark_name'];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    /* Defineing accessors */
    public function getTrademarkNameAttribute(){
        if(app()->getLocale() == 'en'){
            return $this->item_trademark_en;
        }else{
            return $this->item_trademark_ar;
        }
    }
    /* End Of Defineing accessors */
}