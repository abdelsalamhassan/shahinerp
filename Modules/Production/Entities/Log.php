<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class log extends Model
{
    // use SoftDeletes;
    protected $guarded = [];
    public $timestamps =false;

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
