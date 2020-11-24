<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $table = "contacts";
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
