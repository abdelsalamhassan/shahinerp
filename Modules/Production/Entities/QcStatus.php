<?php

namespace Modules\Production\Entities;

use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Production\Entities\Piece;
use Illuminate\Database\Eloquent\Model;

class QcStatus extends Model
{
    //protected $fillable = [];
    use SoftDeletes;
    protected $guarded = [];

    public function creator(){
        return $this->belongsTo(User::class,'created_by');
    }
    
    public function pieces(){
        return $this->hasMany(Piece::class);
    }
}
