<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentTerm extends Model
{
    use SoftDeletes;
    protected $table = "PaymentTerms";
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
