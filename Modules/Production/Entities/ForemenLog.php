<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\Area;
use Modules\Management\Entities\User;

class ForemenLog extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $guarded = [];

    protected $table = 'foremen_logs';


    public function completedBy(){
        return $this->belongsTo(User::class,'foremen_id');
    }
    public function area(){
        return $this->belongsTo(Area::class,'area_id');
    }
    public function pieces(){
        return $this->belongsTo(Piece::class,'item_id');
    }
}
