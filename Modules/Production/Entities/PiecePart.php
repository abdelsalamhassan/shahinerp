<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class PiecePart extends Model
{
    use SoftDeletes;
    protected $guarded = [];

    public function buildingPart()
    {
        return $this->belongsTo(BuildingPart::class,'part_id');
    }

    public function piece()
    {
        return $this->belongsTo(Piece::class);
    }

    public function preparedPart()
    {
        return $this->belongsTo(PreparedPart::class);
    }
}
