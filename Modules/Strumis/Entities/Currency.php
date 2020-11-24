<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Currency extends Model
{
    use SoftDeletes;
    protected $table = "Currency";
    protected $primaryKey = "CurrencyID";
    const CREATED_AT = "CreatedOn";
    const UPDATED_AT = "UpdatedOn";

    protected $fillable = [
        'CurrencyID',
        'Name',
        'Description',
        'UpdatedBy',
        'UpdatedOn',
        'CreatedBy',
        'CreatedOn',
        'Version',
        'System',
    ];
}
