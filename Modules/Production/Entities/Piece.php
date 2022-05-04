<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class Piece extends Model
{
    use SoftDeletes;
    protected $guarded = [];

    public function mark()
    {
        return $this->belongsTo(PieceMark::class,'mark_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class,'created_by');
    }

    public function file()
    {
        return $this->belongsTo(TeklaFile::class,'file_id');
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }
}
