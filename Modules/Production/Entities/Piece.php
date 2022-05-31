<?php

namespace Modules\Production\Entities;

use Modules\Management\Entities\Area;
use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Modules\Production\Entities\Status;
use Modules\Production\Entities\QcStatus;
use Illuminate\Database\Eloquent\SoftDeletes;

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
    public function fitupUser()
    {
        return $this->belongsTo(User::class,'fit_up_complete_by');
    }

    public function file()
    {
        return $this->belongsTo(TeklaFile::class,'file_id');
    }
    public function status()
    {
        return $this->belongsTo(Status::class);
    }
    public function QcStatus()
    {
        return $this->belongsTo(QcStatus::class);
    }
    public function fitupArea()
    {
        return $this->belongsTo(Area::class , 'fitup_area_id');
    }
    public function weldingArea()
    {
        return $this->belongsTo(Area::class,'welding_area_id');
    }
   
}
