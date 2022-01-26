<?php

namespace Modules\Einvoice\Entities;

use Illuminate\Database\Eloquent\Model;

class InvoiceMail extends Model
{
    protected $fillable = [
        'mailable_id',
        'mailable_type',
        'created_by',
        'recipient',
        'is_successful'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function mailable()
    {
        return $this->morphTo(__FUNCTION__);
    }
}
