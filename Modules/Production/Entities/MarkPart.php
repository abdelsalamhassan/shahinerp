<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class MarkPart extends Model
{
    use SoftDeletes;
    protected $guarded = [];

    public function buildingPart()
    {
        return $this->belongsTo(BuildingPart::class,'part_id');
    }

    public function mark()
    {
        return $this->belongsTo(PieceMark::class,'mark_id');
    }

}
