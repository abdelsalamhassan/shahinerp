<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PieceMark extends Model
{
    use SoftDeletes;
    protected $guarded = [];

    public function pieces()
    {
        return $this->hasMany(Piece::class);
    }

    public function status()
    {
        return $this->belongsTo(status::class);
    }
}
