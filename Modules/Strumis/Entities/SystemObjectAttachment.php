<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;
use MichaelAChrisco\ReadOnly\ReadOnlyTrait;

class SystemObjectAttachment extends Model
{
    use ReadOnlyTrait;
    protected $connection = 'sqlsrv';
    protected $table = 'SystemObjectAttachment';
    protected $primaryKey = 'AttachmentID';
//    public $timestamps = false;
//    protected $fillable = [];

    public function SystemObject(){
        return $this->belongsTo(SystemObject::class,'SystemObjectID','SystemObjectID');
    }
}
