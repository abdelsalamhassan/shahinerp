<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

class VehicleAttachment extends Model
{
    protected $fillable = [
        'attachment_type_id',
        'attachment_path',
        'notes',
        'added_by'
    ];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
