<?php

namespace Modules\Strumis\Entities;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = "customers";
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
}
