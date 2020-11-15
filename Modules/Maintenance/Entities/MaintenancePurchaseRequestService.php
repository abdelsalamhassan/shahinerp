<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class MaintenancePurchaseRequestService extends Model
{
    use SoftDeletes;
    protected $fillable = [];
}
