<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DateTimeInterface;

class StoreSupplier extends Model
{
    use SoftDeletes;
    protected $fillable = ['supplier_name_ar', 'supplier_name_en', 'supplier_address', 'supplier_phone', 'added_by'];
    protected $appends = ['supplier_name'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    /* Defineing accessors */
    public function getSupplierNameAttribute(){
        if(app()->getLocale() == 'en'){
            return $this->supplier_name_en;
        }else{
            return $this->supplier_name_ar;
        }
    }
    /* End Of Defineing accessors */

    public function invoices()
    {
        return $this->hasMany(PurchaseInvoice::class,'supplier_id');
    }
}
