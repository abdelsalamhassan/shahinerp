<?php

namespace Modules\Einvoice\Entities;

use Illuminate\Database\Eloquent\Model;

class InvoiceMail extends Model
{
    protected $fillable = [
        'invoice_id',
        'created_by',
        'recipient',
        'is_successful'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
