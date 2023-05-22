<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class ProfileSize extends Model
{
    use SoftDeletes;
    protected $table ='profile_sizes';
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class,'created_by');
    }
}
