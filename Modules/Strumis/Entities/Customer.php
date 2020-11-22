<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $primaryKey = "CustomerID";
    const CREATED_AT = "CreatedOn";
    const UPDATED_AT = "UpdatedOn";
    protected $fillable = [];
}
