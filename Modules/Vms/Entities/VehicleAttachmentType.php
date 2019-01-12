<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

class VehicleAttachmentType extends Model
{
    protected $fillable = ['attachment_type_ar','attachment_type_en','added_by'];

    public function attachemnts(){
        return $this->hasMany(VehicleAttachment::class);
    }

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
