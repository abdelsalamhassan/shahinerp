<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;

class PaymentTerm extends Model
{
    protected $table = "payment_terms";
    protected $primaryKey = "PaymentTermsID";
    const CREATED_AT = "CreatedOn";
    const UPDATED_AT = "UpdatedOn";

    protected $fillable = [
        'PaymentTermsID',
        'Name',
        'Description',
        'CreatedBy',
        'Notes',
        'CreatedOn',
        'UpdatedBy',
        'UpdatedOn',
        'Version',
    ];
}
