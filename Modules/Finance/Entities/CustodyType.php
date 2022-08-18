<?php

namespace Modules\Finance\Entities;

use Illuminate\Database\Eloquent\Model;

class CustodyType extends Model
{
    protected $fillable = [
        'custody_type_name_ar',
        'custody_type_name_en',
    ];

    public function custody()
    {
        return $this->hasMany(Custody::class , 'custody_type_id');
    }
}
