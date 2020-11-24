<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model
{
    use SoftDeletes;
    protected $table = "Contact";
    protected $primaryKey = "ContactID";
    const CREATED_AT = "CreatedOn";
    const UPDATED_AT = "UpdatedOn";
    protected $fillable = [
        'ContactID',
        'Name',
        'Title',
        'FirstName',
        'Surname',
        'JobTitle',
        'CompanyNumber',
        'HomeNumber',
        'MobileNumber',
        'Fax',
        'Email1',
        'Email2',
        'Notes',
        'UpdatedOn',
        'UpdatedBy',
        'CreatedOn',
        'CreatedBy',
        'Version',
        'System',
        'CompanyTypeID',
        'CompanyID',
        'IsDocumentManagementContact',
        'DefaultResponseDays',
        'DefaultAcknowledgement',
        'DocumentTransmittalReasonID',
        'Copies',
        'PriorityID',
        'MaxEmailSize',
        'Signature',
        'Password',
        'Login',
    ];
}
