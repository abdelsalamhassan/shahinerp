<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DateTimeInterface;

class PieceMark extends Model
{
    use SoftDeletes;
    protected $guarded = [];


    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function pieces()
    {
        return $this->hasMany(Piece::class,'mark_id');
    }

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class,'created_by');
    }

    public function profileName()
    {
        return $this->belongsTo(ProfileName::class);
    }

    public function profileSize()
    {
        return $this->belongsTo(ProfileSize::class);
    }

    public function length()
    {
        return $this->belongsTo(Length::class);
    }

    public function parts()
    {
        return $this->belongsToMany(BuildingPart::class,'mark_parts','mark_id','part_id')->withTimestamps()->withPivot('id')->wherePivot('deleted_at',null);
    }
}
