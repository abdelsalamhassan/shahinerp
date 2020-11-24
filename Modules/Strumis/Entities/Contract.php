<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    protected $table = "contracts";
    protected $primaryKey = "ContractID";
    const CREATED_AT = "CreatedOn";
    const UPDATED_AT = "UpdatedOn";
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



    public function enquiry(){

    }

    public function customer(){

    }

    public function project(){

    }

    public function address(){

    }
}
