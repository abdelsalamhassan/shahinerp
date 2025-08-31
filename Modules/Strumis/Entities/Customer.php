<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use SoftDeletes;
    protected $table = "Customer";
    protected $primaryKey = "CustomerID";
    const CREATED_AT = "CreatedOn";
    const UPDATED_AT = "UpdatedOn";
    protected $fillable = [
        'CustomerID',
        'Name',
        'CustomerTypeID',
        'Contact',
        'Telephone',
        'Fax',
        'Mobile',
        'Email',
        'UpdatedOn',
        'UpdatedBy',
        'CreatedOn',
        'CreatedBy',
        'Version',
        'ExternalReference',
        'CurrencyID',
        'TaxCodeID',
        'PaymentTermsID',
        'EDIFileFormat',
        'EDIReference',
        'EDIEMail',
        'EDISubjectHeaderSuffix',
        'cr_number',
        'vat_no'
    ];

    public function addresses(){

        return $this->hasMany(Address::class,'SourceKey','CustomerID')->where('AddressSourceTypeID','=',2);
    }

    public function contacts(){

    }

    public function enquiries(){
        return $this->hasMany(Enquiry::class,'CustomerID','CustomerID');
    }

    public function contracts(){
        return $this->hasMany(Contract::class,'CustomerID','CustomerID');
    }

    public function currency(){
        return $this->belongsTo(Currency::class,'CurrencyID','CurrencyID');
    }

    public function paymentTerms(){
        return $this->belongsTo(PaymentTerm::class,'PaymentTermsID','PaymentTermsID');
    }

    public function taxCode(){
        return $this->belongsTo(TaxCode::class,'TaxCodeID','TaxCodeID');
    }

    public function attachments(){
        return $this->hasMany(SystemObjectAttachment::class,'SystemObjectKey','CustomerID')->whereHas('systemObject',function ($query){
            $query->where('Name','=','Customer');
        });
    }

    public function customerType(){
        return $this->belongsTo(LookupValue::class,'CustomerTypeID','LookupValueKey')->whereHas('lookup',function ($query){
            $query->where('Name','=','CUSTOMERTYPE');
        });
    }
}
