<?php

namespace Modules\Einvoice\Entities;

use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\Model;

class Identifier extends Model
{
    protected $fillable = [
        'identifier_type_id',
        'identifirable_id',
        'identifirable_type',
        'value',
        'created_by',
        'updated_by'
    ];

    public function creator(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function updater(){
        return $this->belongsTo(User::class,'updated_by');
    }

    public function identifierType(){
        return $this->belongsTo(IdentifierType::class);
    }

    public function identifirable()
    {
        return $this->morphTo(__FUNCTION__, 'identifirable_type', 'identifirable_id');
    }
}
