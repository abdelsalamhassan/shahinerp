<?php

namespace Modules\Management\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DateTimeInterface;


class Foreman extends Model
{
    use softDeletes;

    protected $guarded = [];
    protected $table = 'foremen';


    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function areas()
    {
        return $this->belongsToMany(Area::class)->withTimestamps();
    }

    public function creator(){
        return $this->belongsTo(User::class,'created_by');
    }
}
