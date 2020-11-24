<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;
use MichaelAChrisco\ReadOnly\ReadOnlyTrait;

class SystemObjectAttachment extends Model
{
/*    use ReadOnlyTrait;
    protected $connection = 'sqlsrv';
    protected $table = 'SystemObjectAttachment';
    protected $primaryKey = 'AttachmentID';
//    public $timestamps = false;*/
    protected $table = "system_object_attachments";
    protected $primaryKey = "AttachmentID";
    protected $fillable = [
        'AttachmentID',
        'SystemObjectID',
        'SystemObjectKey',
        'Name',
        'FileImage',
        'System',
    ];

    /*public function SystemObject(){
        return $this->belongsTo(SystemObject::class,'SystemObjectID','SystemObjectID');
    }*/
}
