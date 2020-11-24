<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Enquiry extends Model
{
    use SoftDeletes;
    protected $table = "Enquiry";
    protected $primaryKey = "EnquiryID";
    const CREATED_AT = "CreatedOn";
    const UPDATED_AT = "UpdatedOn";
    protected $fillable = [
        'EnquiryID',
        'Name',
        'CustomerID',
        'Contact',
        'Telephone',
        'Fax',
        'Mobile',
        'Email',
        'AddressID',
        'Line1',
        'Line2',
        'Line3',
        'Line4',
        'Postcode',
        'EnquiryCategoryID',
        'AsQuoteID',
        'EstimateID',
        'Project',
        'Location',
        'SalesAreaID',
        'BuildingTypeID',
        'EnquirySize',
        'EnquiryWeight',
        'DesignTypeID',
        'DesignerID',
        'ArchitectID',
        'EngineerID',
        'QuantitySurveyorID',
        'DesignStartDate',
        'DesignFinishDate',
        'StatusID',
        'BidDate',
        'DateWon',
        'ContractID',
        'FinalWeight',
        'FinalArea',
        'FinalValue',
        'PercentReturn',
        'EnquiryReceived',
        'TenderReturnDate',
        'DeclinedDate',
        'OrderStartDate',
        'SteelStartDate',
        'Notes',
        'UpdatedOn',
        'UpdatedBy',
        'CreatedOn',
        'CreatedBy',
        'Version',
        'System',
        'EnquiryStatusID',
        'TermsAndConditions',
        'IncludeTermsAndConditions',
        'ScopeOfWork',
        'IncludeScopeOfWork',
        'Includes',
        'IncludeIncludes',
        'Excludes',
        'IncludeExcludes',
        'UseFinalWeight',
        'AdjustedWeight',
        'UseFinalValue',
        'AdjustedValue',
        'ContactID',
        'IncludeBreakdown',
    ];

    public function customer(){
        return $this->belongsTo(Customer::class,'CustomerID','CustomerID');
    }

    public function contracts(){
        return $this->hasMany(Contract::class,'EnquiryID','EnquiryID');
    }

    public function address(){
        return $this->hasOne(Address::class,'AddressID','AddressID');
    }


}
