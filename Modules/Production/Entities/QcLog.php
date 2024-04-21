<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class QcLog extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $guarded = [];
    protected $table = 'qc_logs';


    public function qcBy(){
        return $this->belongsTo(User::class,'qc_by_id');
    }
    public function qcStatus(){
        return $this->belongsTo(QcStatus::class,'qc_status_id');
    }
    public function pieces(){
        return $this->belongsTo(Piece::class,'item_id');
    }

}
