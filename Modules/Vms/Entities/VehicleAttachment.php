<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

class VehicleAttachment extends Model
{
    protected $fillable = [
        'vehicle_id',
        'attachment_type_id',
        'attachment_path',
        'notes',
        'added_by'
    ];

    public function attachmentType(){
        return $this->belongsTo(VehicleAttachmentType::class,'attachment_type_id');
    }
    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
