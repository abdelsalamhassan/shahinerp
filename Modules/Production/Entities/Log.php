<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class log extends Model
{
    // use SoftDeletes;
    protected $guarded = [];
    public $timestamps =false;
}
