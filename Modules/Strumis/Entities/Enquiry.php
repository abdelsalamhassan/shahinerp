<?php

namespace Modules\Strumis\Entities;

use function dd;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use function intval;
use function substr;
use Modules\Strumis\Entities\SalesQuotationReport;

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


    public function attachments(){
        return $this->hasMany(SystemObjectAttachment::class,'SystemObjectKey','EnquiryID')->whereHas('systemObject',function ($query){
            $query->where('Name','=','Enquiry');
        });
    }

    public function estimate(){
        return false;
    }

    public function customer(){
        return $this->belongsTo(Customer::class,'CustomerID','CustomerID');
    }

    public function contracts(){
        return $this->hasMany(Contract::class,'EnquiryID','EnquiryID');
    }

    public function address(){
        return $this->hasOne(Address::class,'AddressID','AddressID');
    }

    public static function nextName(){///*'B6238-00'*/
        $last = self::withTrashed()->latest()->first();
        if($last){
            return 'B'.(intval(substr($last->Name,1))+1);
        }
        return 'B5000';
    }

    public function category(){
        return $this->belongsTo(LookupValue::class,'EnquiryCategoryID','LookupValueKey')->whereHas('lookup',function ($query){
            $query->where('Name','=','ENQUIRYCATEGORY');
        });
    }

    public function bidStatus(){
        return $this->belongsTo(LookupValue::class,'StatusID','LookupValueKey')->whereHas('lookup',function ($query){
            $query->where('Name','=','ENQUIRYSTATUS');
        });
    }

    public function status(){
        return $this->belongsTo(LookupValue::class,'EnquiryStatusID','LookupValueKey')->whereHas('lookup',function ($query){
            $query->where('Name','=','ENQUIRYOPENCLOSED');
        });
    }

    public function salesArea(){
        return $this->belongsTo(LookupValue::class,'SalesAreaID','LookupValueKey')->whereHas('lookup',function ($query){
            $query->where('Name','=','SALESAREA');
        });
    }

    public function buildingType(){
        return $this->belongsTo(LookupValue::class,'BuildingTypeID','LookupValueKey')->whereHas('lookup',function ($query){
            $query->where('Name','=','BUILDINGTYPE');
        });
    }

    public function salesQuotationReports()
    {
        return $this->hasMany(SalesQuotationReport::class, 'EnquiryID', 'EnquiryID');
    }
}
