<?php

namespace Modules\Finance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class CustodyInvoice extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'custody_id',
        'invoice_number',
        'invoice_description',
        'invoice_date',
        'supplier',
        'total_price',
        'invoice_attachment',
        'invoice_notes',
        'added_by ',
    ];

    public function custody(){
        return $this->belongsTo(Custody::class, 'custody_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class,'added_by');
    }
}
