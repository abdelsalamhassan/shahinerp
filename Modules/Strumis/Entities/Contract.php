<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contract extends Model
{
    use SoftDeletes;
    protected $table = "Contract";
    protected $primaryKey   = "ContractID";
    const CREATED_AT        = "CreatedOn";
    const UPDATED_AT        = "UpdatedOn";
    protected $appends      = ["expected_invoicing","actual_invoicing"];
    protected $fillable = [
        'ContractID',
        'Name',
        'Description',
        'ProjectID',
        'StatusID',
        'EnquiryID',
        'CustomerID',
        'Contact',
        'LocationID',
        'Telephone',
        'Fax',
        'Mobile',
        'Email',
        'AddressID',
        'ContractLine1',
        'ContractLine2',
        'ContractLine3',
        'ContractLine4',
        'ContractPostCode',
        'ContractCategoryID',
        'DefaultGradeID',
        'DefaultPaintFinish',
        'Weight',
        'Area',
        'ProductionStartDate',
        'ProductionDispatchDate',
        'SiteDeliveryDate',
        'CompletionDate',
        'CadPath',
        'CamPath',
        'StruWalkerPath',
        'AddOffcutValue',
        'AddScrapValue',
        'OffcutAllocationToContract',
        'StruCADPhaseAttributeName',
        'StruCADLotAttributeName',
        'StruCADDescriptionAttributeName',
        'StruCADPaintFinishAttributeName',
        'StruCADPrelimAttributeName',
        'PhaseSource',
        'LotSource',
        'Notes',
        'CreatedBy',
        'CreatedOn',
        'UpdatedBy',
        'UpdatedOn',
        'Version',
        'IndividualMarkTracking',
        'IndividualMarkItemTracking',
        'CustomerReference',
        'ContractTypeID',
        'CurrencyID',
        'ExchangeRateDate',
        'ExchangeRate',
        'ContractValue',
        'ContractOriginalValue',
        'ContractInvoicedValue',
        'ContractOriginalInvoicedValue',
        'CadUseDocumentManagement',
        'CamUseDocumentManagement',
        'StruWalkerUseDocumentManagement',
        'Priority',
    ];



    public function attachments(){
        return $this->hasMany(SystemObjectAttachment::class,'SystemObjectKey','ContractID')->whereHas('systemObject',function ($query){
            $query->where('Name','=','Contract');
        });
    }

    public function enquiry(){
        return $this->belongsTo(Enquiry::class,'EnquiryID','EnquiryID');
    }

    public function customer(){
        return $this->belongsTo(Customer::class,'CustomerID','CustomerID');
    }

    public function project(){
        return $this->belongsTo(Project::class,'ProjectID','ProjectID');
    }

/*    public function siteDetails(){
//        return $this->hasOne(Address::class,'Name','Name');
        if($this->itemLocation){
            return $this->itemLocation->address;
        }
        return $this->itemLocation()->address();
    }*/

    public function invoicingDetails(){
        return $this->hasMany(ContractInvoiceSchedule::class,'ContractID','ContractID');
    }

    public function status(){
        return $this->belongsTo(LookupValue::class,'StatusID','LookupValueKey')->whereHas('lookup',function ($query){
            $query->where('Name','=','ENQUIRYOPENCLOSED');
        });
    }

    public function phaseSource(){
        return $this->belongsTo(LookupValue::class,'PhaseSource','LookupValueKey')->whereHas('lookup',function ($query){
            $query->where('Name','=','PHASELOTSOURCE');
        });
    }

    public function lotSource(){
        return $this->belongsTo(LookupValue::class,'LotSource','LookupValueKey')->whereHas('lookup',function ($query){
            $query->where('Name','=','PHASELOTSOURCE');
        });
    }

    public static function nextName(){
        return 'Contract_'.(self::withTrashed()->count()+1);
    }

    public function itemLocation(){
        return $this->hasOne(ItemLocation::class,'Name','Name')->where('ItemLocationTypeID','=',4);
    }

    public function getExpectedInvoicingAttribute(){
        return $this->invoicingDetails()->sum('ExpectedInvoiceValue');
    }

    public function getActualInvoicingAttribute(){
        return $this->invoicingDetails()->sum('ActualInvoiceValue');
    }


}
