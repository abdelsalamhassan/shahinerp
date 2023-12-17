<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class PieceMarkDrawing extends Model
{
    use HasFactory,SoftDeletes;

    protected $guarded = [];

}
