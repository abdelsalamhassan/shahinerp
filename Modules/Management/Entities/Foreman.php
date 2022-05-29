<?php

namespace Modules\Management\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Foreman extends Model
{
    use softDeletes;

    protected $guarded = [];
    protected $table = 'foremen';

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id');
    }

    public function creator(){
        return $this->belongsTo(User::class,'created_by','updated_by');
    }
}
