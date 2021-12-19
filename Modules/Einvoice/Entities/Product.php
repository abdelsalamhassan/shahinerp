<?php

namespace Modules\Einvoice\Entities;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [];

    public function invoiceItems()
    {
        return $this->morphMany(InvoiceItem::class,'billable');
    }

}
