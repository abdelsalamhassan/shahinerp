<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Attachment extends Model
{
    use SoftDeletes;
    protected $guard = [];
}
