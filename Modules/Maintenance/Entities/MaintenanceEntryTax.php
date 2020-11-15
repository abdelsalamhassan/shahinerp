<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class MaintenanceEntryTax extends Model
{
    use SoftDeletes;
    protected $fillable = [];
}
