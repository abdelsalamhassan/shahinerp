<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PieceMark extends Model
{
    use SoftDeletes;
    protected $fillable = [];
}
