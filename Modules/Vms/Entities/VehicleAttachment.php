<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DateTimeInterface;

class VehicleAttachment extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'vehicle_id',
        'attachment_type_id',
        'attachment_path',
        'notes',
        'added_by'
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function attachmentType(){
        return $this->belongsTo(VehicleAttachmentType::class,'attachment_type_id');
    }
    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
