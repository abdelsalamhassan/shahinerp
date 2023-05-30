<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DateTimeInterface;
class TeklaFile extends Model
{
    use SoftDeletes;
    protected $guarded = [];
    
    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function user(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function building()
    {
        return $this->belongsTo(Building::class);
    }
    

    public function pieces()
    {
        return $this->hasMany(Piece::class,'file_id');
    }
}