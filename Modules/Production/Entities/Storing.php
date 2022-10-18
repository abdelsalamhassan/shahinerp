<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Storing extends Model
{
    use HasFactory;

    protected $fillable = [];

    protected static function newFactory()
    {
        return \Modules\Production\Database\factories\StoringFactory::new();
    }
    public function packing()
    {
        return $this->hasMany(Packing::class , 'packing_id');
    }
}
