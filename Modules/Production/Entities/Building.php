<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DateTimeInterface;

class Building extends Model
{
    use SoftDeletes;
    protected $guarded = [];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }

    public function teklaFiles()
    {
        return $this->hasMany(TeklaFile::class);
    }

    public function partFiles()
    {
        return $this->hasMany(PartListFile::class);
    }

    public function user(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function pieceMarks()
    {
        return $this->hasMany(PieceMark::class);
    }

    public function buildingParts()
    {
        return $this->hasMany(BuildingPart::class,'building_id');
    }
}
