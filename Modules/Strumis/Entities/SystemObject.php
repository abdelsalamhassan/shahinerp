<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;
use MichaelAChrisco\ReadOnly\ReadOnlyTrait;

class SystemObject extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'SystemObject';
    protected $primaryKey = 'SystemObjectID';
//    public $timestamps = false;
//    protected $fillable = [];

    public function attachments(){
        return $this->hasMany(SystemObjectAttachment::class,'SystemObjectID','SystemObjectID');
    }
}
