@extends('layouts.main')

@section('pageContent')
            <div class="col-md-12">
                <div class="panel panel-default card-view border-panel">
                    <div class="refresh-container">
                        <div class="la-anim-1"></div>
                    </div>
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">Add New Customer</h6>
                        </div>
                        <div class="pull-right">
                            <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                                <i class="zmdi zmdi-chevron-down"></i>
                                <i class="zmdi zmdi-chevron-up"></i>
                            </a>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div  id="collapse_1" class="panel-wrapper collapse in">
                        <div  class="panel-body">
                            <div class="form-wrap">
                                <form action="{{url('/industrySales/customer')}}" method="POST" >
                                    @csrf
                                    @method('POST')
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="">Customer Name</label>
                                            <input type="text" name="Name"  class="form-control input-sm" value="{{old('Name')}}" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="">Customer Type</label>

                                            <select class="optional form-control demoselect" name="CustomerTypeID" id="CustomerTypeID">
                                                <option></option>
                                                @forelse($customerTypes as $customerType)
                                                    <option value="{{$customerType->LookupValueKey}}" @if(old('CustomerTypeID') == $customerType->LookupValueKey || $customerType->default) selected @endif>{{$customerType->Name}}</option>
                                                    @empty
                                                @endforelse
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="">Customer Currency</label>
                                            <select class="optional form-control demoselect" name="CurrencyID" id="CurrencyID" required>
                                                <option></option>
                                                @forelse($currencies as $currency)
                                                    <option value="{{$currency->CurrencyID}}" @if($currency->CurrencyID == old('CurrencyID') || $currency->Name =="SAR") selected @endif>{{$currency->Name}}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for=""> External Reference</label>
                                            <input type="text" name="ExternalReference"  class="form-control input-sm" value="{{old('ExternalReference')}}">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="">Default Payment Terms</label>
                                            <select class="optional form-control demoselect" name="PaymentTermsID" id="PaymentTermsID">
                                                <option></option>
                                                @forelse($paymentTerms as $paymentTerm)
                                                    <option value="{{$paymentTerm->PaymentTermsID}}" @if($paymentTerm->PaymentTermsID == old('PaymentTermsID')) selected @endif>{{$paymentTerm->Name}}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="">Default Tax Code</label>
                                            <select class="optional form-control demoselect" name="TaxCodeID" id="TaxCodeID">
                                                <option></option>
                                                @forelse($taxCodes as $taxCode)
                                                    <option value="{{$taxCode->TaxCodeID}}" @if($taxCode->TaxCodeID == old('TaxCodeID')) selected @endif>{{$taxCode->Name}}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="">Contact</label>
                                            <input type="text" name="Contact"  class="form-control input-sm" value="{{old('Contact')}}" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="">Telephone</label>
                                            <input type="number" name="Telephone"  class="form-control input-sm" value="{{old('Telephone')}}">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label for="">Fax</label>
                                            <input type="text" name="Fax"  class="form-control input-sm" value="{{old('Fax')}}">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Cell/Mobile</label>
                                            <input type="number" name="Mobile"  class="form-control input-sm" value="{{old('Mobile')}}">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="">Email</label>
                                            <input type="email" name="Email"  class="form-control input-sm" value="{{old('Email')}}">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group pt-30 col-md-2">
                                            <button type="submit" class="glyphicon glyphicon-plus btn btn-primary ">Add</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-12">
                <div class="panel panel-default border-panel card-view">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">Customers</h6>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <br>
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body">
                            <div class="table-wrap">
                                <div class="table-responsive">
                                    <table id="datable_1"
                                           class="table table-condensed table-hover table-bordered display txt-center">
                                        <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Customer Name</th>
                                            <th>Customer Type</th>
                                            <th>Customer Currency</th>
                                            {{--<th>External Reference </th>--}}
                                            {{-- <th>Default Payment Terms </th> --}}
                                            {{-- <th>Default Tax Code </th> --}}
                                            <th>Contact</th>
                                            <th>Telephone </th>
                                            {{-- <th>Fax </th> --}}
                                            <th>Cell/Mobile </th>
                                            <th>Email </th>
                                            <th>Options</th>
                                        </tr>
                                        </thead>

                                        <tbody>
                                        @forelse($customers as $customer)
                                            <tr>
                                                <td>{{$loop->iteration}}</td>
                                                {{--<td>{{$customer->customer_id }}</td>--}}
                                                <td>{{$customer->Name}}</td>
                                                <td>@if($customer->customerType){{$customer->customerType->Name}}@endif</td>
                                                <td>@if($customer->currency){{$customer->currency->Name}}@endif</td>
                                                {{--<td>@if($customer->currency){{$customer->currency->Name}}@endif</td>--}}
                                                {{--<td>{{$customer->customer_currency }}</td>
                                                <td>{{$customer->external_reference }}</td>
                                                <td>{{$customer-> default_payment_terms}}</td>
                                                <td>{{$customer->default_tax_code }}</td>--}}
                                                <td>{{$customer->Contact}}</td>
                                                <td>{{$customer->Telephone}}</td>
                                                {{--<td>{{$customer-> fax}}</td>--}}
                                                <td>{{$customer->Mobile}}</td>
                                                <td>{{$customer->Email}}</td>
                                                <td>
                                                    <a href="{{url('/industrySales/customer')}}/{{$customer->CustomerID}}">
                                                        <button class="btn btn-primary btn-icon-anim btn-square btn-xsm"><i class="fa fa-folder-open"></i></button>
                                                    </a>
                                                    <form class="inline-block" method="post"
                                                          action="{{url('/industrySales/customer')}}/{{$customer->CustomerID}}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button"
                                                                class="btn btn-danger btn-icon-anim btn-square btn-xsm result btn-delete-item">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                   {{-- <a href="{{url('/customers')}}/{{$customer->id}}/edit">
                                                        <button class="btn btn-success btn-icon-anim btn-square btn-xsm"><i class="fa fa-pencil"></i></button>
                                                    </a>--}}
                                                </td>
                                            </tr>
                                        @empty
                                        @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>







@endsection

@section('addCustomScripts')
    <script>
        $(document).ready(function(){
            $('button.result').click(function(){
                var clickedButton = $(this);
                swal({
                    title: "هل تريد حقا حذف العنصر ؟",
                    text: "سيتم حذف العنصر نهائيا من النظام",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "حذف العنصر",
                    cancelButtonText: "إلغاء",
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        clickedButton.closest('form').submit();
                    }else{
                        return false;
                    }
                });
            });
        });
    </script>
@endsection
