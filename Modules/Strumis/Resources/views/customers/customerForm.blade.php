<div class="row">
    <div class="form-group col-md-6">
        <label for="">Customer Name</label>
        <input type="text" name="Name"  class="form-control input-sm" value="{{old('Name',(isset($customer)?$customer->Name:''))}}" required>
    </div>
    <div class="form-group col-md-6">
        <label for="">Customer Type</label>

        <select class="optional form-control demoselect" name="CustomerTypeID" id="CustomerTypeID">
            <option></option>
            @forelse($customerTypes as $customerType)
                <option value="{{$customerType->LookupValueKey}}" @if(old('CustomerTypeID',(isset($customer)?$customer->CustomerTypeID:'')) == $customerType->LookupValueKey || $customerType->default) selected @endif>{{$customerType->Name}}</option>
            @empty
            @endforelse
        </select>
    </div>
</div>
@if ( Auth::user()->groups()->where('group_name', 'Strumis Customer CRL')->count() || Auth::user()->groups()->where('group_name', 'System Administrator')->count())

    <div class="row">
        <div class="form-group col-md-6">
            <label for="">Commercial Registration Number</label>
            <input type="text" name="cr_number"  class="form-control input-sm" value="{{old('cr_number',(isset($customer)?$customer->cr_number:''))}}" >
        </div>
        <div class="form-group col-md-6">
            <label for="">VAT Number </label>
            <input type="text" name="vat_no"  class="form-control input-sm" value="{{old('vat_no',(isset($customer)?$customer->vat_no:''))}}">

        </div>
    </div>

@endif

<div class="row">
    <div class="form-group col-md-6">
        <label for="">Customer Currency</label>
        <select class="optional form-control demoselect" name="CurrencyID" id="CurrencyID" required>
            <option></option>
            @forelse($currencies as $currency)
                <option value="{{$currency->CurrencyID}}" @if($currency->CurrencyID == old('CurrencyID',(isset($customer)?$customer->CurrencyID:'')) || $currency->Name =="SAR") selected @endif>{{$currency->Name}}</option>
            @empty
            @endforelse
        </select>
    </div>
    <div class="form-group col-md-6">
        <label for=""> External Reference</label>
        <input type="text" name="ExternalReference"  class="form-control input-sm" value="{{old('ExternalReference',(isset($customer)?$customer->ExternalReference:''))}}">
    </div>
</div>
<div class="row">
    <div class="form-group col-md-6">
        <label for="">Default Payment Terms</label>
        <select class="optional form-control demoselect" name="PaymentTermsID" id="PaymentTermsID">
            <option></option>
            @forelse($paymentTerms as $paymentTerm)
                <option value="{{$paymentTerm->PaymentTermsID}}" @if($paymentTerm->PaymentTermsID == old('PaymentTermsID',(isset($customer)?$customer->PaymentTermsID:''))) selected @endif>{{$paymentTerm->Name}}</option>
            @empty
            @endforelse
        </select>
    </div>
    <div class="form-group col-md-6">
        <label for="">Default Tax Code</label>
        <select class="optional form-control demoselect" name="TaxCodeID" id="TaxCodeID">
            <option></option>
            @forelse($taxCodes as $taxCode)
                <option value="{{$taxCode->TaxCodeID}}" @if($taxCode->TaxCodeID == old('TaxCodeID',(isset($customer)?$customer->TaxCodeID:''))) selected @endif>{{$taxCode->Name}}</option>
            @empty
            @endforelse
        </select>
    </div>
</div>
<div class="row">
    <div class="form-group col-md-6">
        <label for="">Contact</label>
        <input type="text" name="Contact"  class="form-control input-sm" value="{{old('Contact',(isset($customer)?$customer->Contact:''))}}" required>
    </div>
    <div class="form-group col-md-6">
        <label for="">Telephone</label>
        <input type="number" name="Telephone"  class="form-control input-sm" value="{{old('Telephone',(isset($customer)?$customer->Telephone:''))}}">
    </div>
</div>
<div class="row">
    <div class="form-group col-md-4">
        <label for="">Fax</label>
        <input type="text" name="Fax"  class="form-control input-sm" value="{{old('Fax',(isset($customer)?$customer->Fax:''))}}">
    </div>
    <div class="form-group col-md-4">
        <label for="">Cell/Mobile</label>
        <input type="number" name="Mobile"  class="form-control input-sm" value="{{old('Mobile',(isset($customer)?$customer->Mobile:''))}}">
    </div>
    <div class="form-group col-md-4">
        <label for="">Email</label>
        <input type="email" name="Email"  class="form-control input-sm" value="{{old('Email',(isset($customer)?$customer->Email:''))}}">
    </div>
</div>
<div class="row">
    <div class="form-group pt-30 col-md-2">
        <button type="submit" class="btn btn-primary btn-icon-anim"><i class="fa fa-floppy-o"></i> Save Customer</button>
    </div>
</div>
