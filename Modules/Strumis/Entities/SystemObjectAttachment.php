<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use MichaelAChrisco\ReadOnly\ReadOnlyTrait;

class SystemObjectAttachment extends Model
{
/*    use ReadOnlyTrait;
    protected $connection = 'sqlsrv';
    protected $table = 'SystemObjectAttachment';
    protected $primaryKey = 'AttachmentID';
//    public $timestamps = false;*/
    use SoftDeletes;
    protected $table = "SystemObjectAttachment";
    protected $primaryKey = "AttachmentID";
    const CREATED_AT = "CreatedOn";
    const UPDATED_AT = "UpdatedOn";
    protected $fillable = [
        'AttachmentID',
        'SystemObjectID',
        'SystemObjectKey',
        'Name',
        'FileImage',
        'System',
        'UpdatedOn',
        'UpdatedBy',
        'CreatedOn',
        'CreatedBy',
    ];

    public function systemObject(){
        return $this->belongsTo(SystemObject::class,'SystemObjectID','SystemObjectID');
    }
}
