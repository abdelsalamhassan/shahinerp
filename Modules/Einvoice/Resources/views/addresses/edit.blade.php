@extends('layouts.main')

@section('pageContent')

    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">تعديل بيانات العنوان</h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix"></div>
            </div>
            <div id="collapse_1" class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="form-wrap">
                        <form action="{{ url('/einvoice') }}/addresses/ {{ $addresse->id }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="form-group col-md-4">
                                    <label>{{ __('einvoice::einvoice.addressable_type') }}</label>
                                    <select name="addressable_type" id="addressable_type" class="optional"
                                        style="direction: ltr">
                                        <option value=""></option>
                                        @if (Auth::user()->groups()->where('group_name', 'System Administrator')->count())
                                            <option value="Company" {{ $addresse->addressable_type == 'Company' ? ' selected':''}}>{{ __('einvoice::einvoice.Company') }}</option>
                                            <option value="Customer" {{ $addresse->addressable_type == 'Customer' ? ' selected':''}}>{{ __('einvoice::einvoice.Customer') }}</option>
                                        @elseif(Auth::user()->invoicedCompanies)
                                            <option value="Customer" {{ $addresse->addressable_type == 'Customer' ? ' selected':''}}>{{ __('einvoice::einvoice.Customer') }}</option>
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label>{{ __('الجهة المعنونة') }}</label>
                                    <select name="addressable_id" id="addressable_id" class="optional"
                                        style="direction: ltr">
                                        <option value="{{$addresse->addressable_id}}">{{$addresse->addressable->name_ar}}</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label>{{ __('einvoice::einvoice.chooseCountry') }}</label>
                                    <select name="country_id" id="country_id" required class="optional"
                                        style="direction: ltr">
                                        <option value=""></option>
                                        @foreach ($countries as $country) {}
                                            <option value="{{ $country->id }}" @if ($country->id == $addresse->country_id) selected @endif') }}>
                                                {{ $country->ar_country }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label>{{ __('einvoice::einvoice.chooseCity') }}</label>
                                    <select name="city_id" id="city_id" required class="optional"
                                        style="direction: ltr">
                                        <option value="{{ $addresse->city_id }}">{{ $addresse->city->city_name_ar }}
                                        </option>

                                    </select>
                                </div>


                                <div class="form-group col-md-4">
                                    <label for="district_name">{{ __('einvoice::einvoice.district_name') }}</label>
                                    <input type="text" name="district_name" class="form-control input-sm"
                                        value="{{ $addresse->district_name }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="street_name">{{ __('einvoice::einvoice.street_name') }}</label>
                                    <input type="text" name="street_name" class="form-control input-sm"
                                        value="{{ $addresse->street_name }}">
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="building_number">{{ __('einvoice::einvoice.building_number') }}</label>
                                    <input type="text" name="building_number" class="form-control input-sm"
                                        value="{{ $addresse->building_number }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="postal_code">{{ __('einvoice::einvoice.postal_code') }}</label>
                                    <input type="text" name="postal_code" class="form-control input-sm"
                                        value="{{ $addresse->postal_code }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="postal_code">{{ __('الرقم الإضافى للعنوان') }}</label>
                                    <input type="text" name="additional_no" class="form-control input-sm"
                                        value="{{ $addresse->additional_no }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="po_box_number ">{{ __('einvoice::einvoice.po_box_number') }} </label>
                                    <input type="text" name="po_box_number" class="form-control input-sm"
                                        value="{{ $addresse->po_box_number }}">
                                </div>
                                <div class="form-group pt-20 col-md-4">
                                    <button type="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button">
                                        تعديل
                                    </button>
                                </div>
                            </div>

                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@stop

@section('addCustomScripts')
    <script>
        $(document).ready(function() {

            $(document).on('change', '#addressable_type', function() {
                var addressable_type = $("#addressable_type").val();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ url('/einvoice') }}/addresses/type",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        addressable_type: addressable_type,
                    },
                    success: function(res) {
                        $("#addressable_id").empty();
                        $.each(res, function(key, value) {
                            $('#addressable_id').append($("<option/>", {
                                value: value.id,
                                text: value.name_ar + (typeof(value
                                        .customer_type) !==
                                    "undefined" ? '(عميل ل : ' + value
                                    .customer_type.company.name_ar +
                                    ')' : ''),
                            }));
                        });
                    },
                    error: function() {

                    }
                });
            });

        });


        $(document).ready(function() {

            $(document).on('change', '#country_id', function() {
                var country_id = $("#country_id").val();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ url('/einvoice') }}/addresses/city/by/country",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        country_id: country_id,
                    },
                    success: function(res) {
                        $("#city_id").empty();
                        $.each(res, function(key, value) {
                            $('#city_id').append($("<option/>", {
                                value: value.id,
                                text: value.city_name_ar,
                            }));
                        });
                    },
                    error: function() {

                    }
                });
            });

        });
    </script>
@stop
