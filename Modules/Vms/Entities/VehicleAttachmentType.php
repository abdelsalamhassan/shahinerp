<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DateTimeInterface;


class VehicleAttachmentType extends Model
{
    use SoftDeletes;
    protected $fillable = ['attachment_type_ar','attachment_type_en','added_by'];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function attachemnts(){
        return $this->hasMany(VehicleAttachment::class);
    }

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}