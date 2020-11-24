<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use MichaelAChrisco\ReadOnly\ReadOnlyTrait;

class SystemObject extends Model
{
/*    protected $connection = 'sqlsrv';
    protected $table = 'SystemObject';
    protected $primaryKey = 'SystemObjectID';
//    public $timestamps = false;*/
    use SoftDeletes;
    protected $table = "SystemObject";
    protected $primaryKey = "SystemObjectID";
    const CREATED_AT = "CreatedOn";
    const UPDATED_AT = "UpdatedOn";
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
        'UpdatedOn',
        'UpdatedBy',
        'CreatedOn',
        'CreatedBy',
    ];

/*    public function attachments(){
        return $this->hasMany(SystemObjectAttachment::class,'SystemObjectID','SystemObjectID');
    }*/
}
