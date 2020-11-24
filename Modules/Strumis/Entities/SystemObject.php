<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;
use MichaelAChrisco\ReadOnly\ReadOnlyTrait;

class SystemObject extends Model
{
/*    protected $connection = 'sqlsrv';
    protected $table = 'SystemObject';
    protected $primaryKey = 'SystemObjectID';
//    public $timestamps = false;*/

    protected $table = "system_objects";
    protected $primaryKey = "SystemObjectID";
    protected $fillable = [
        'SystemObjectID',
        'Name',
        'Active',
        'MenuName',
        'SearchFormName',
        'DialogFormName',
        'Searchable',
        'Sort',
        'System',
        'IsNavigationFormTask',
        'IsNavigationFormSearch',
        'NavigationFormCaption',
        'ParentSystemObjectID',
        'NotificationOnInsert',
        'NotificationOnUpdate',
        'NotificationOnDelete',
    ];

/*    public function attachments(){
        return $this->hasMany(SystemObjectAttachment::class,'SystemObjectID','SystemObjectID');
    }*/
}
