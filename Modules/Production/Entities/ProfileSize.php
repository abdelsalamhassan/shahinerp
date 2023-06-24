<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DateTimeInterface;

class ProfileSize extends Model
{
    use SoftDeletes;
    protected $table ='profile_sizes';
    protected $guarded = [];
    
    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }
    

    public function user()
    {
        return $this->belongsTo(User::class,'created_by');
    }

    public function buildingParts()
    {
        return $this->hasMany(BuildingPart::class);
    }
}