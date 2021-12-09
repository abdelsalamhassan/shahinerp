@extends('layouts.main')

@section('pageContent')



@if ( Auth::user()->hasPermission('Einvoice Addresses', 'Create'))
    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{__('einvoice::einvoice.addNewAddresses')}}</h6>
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
                        <form action="{{ url('/einvoice') }}/addresses" method="POST">
                            @csrf
                            @method('POST')

                            <div class="row">

                                <div class="form-group col-md-4">
                                    <label>{{__('einvoice::einvoice.addressable_type')}}</label>
                                    <select name="addressable_type" id="addressable_type"  class="optional"
                                        style="direction: ltr">
                                        <option value=""></option>
                                        <option value="1">{{__('einvoice::einvoice.Company')}}</option>
                                        <option value="0">{{__('einvoice::einvoice.Customer')}}</option>

                                    </select>
                                </div>

                                <div class="form-group col-md-4">
                                    <label>{{__('einvoice::einvoice.addressable_id')}}</label>
                                    <select name="addressable_id" id="addressable_id"  class="optional"
                                        style="direction: ltr">
                                        <option value=""></option>

                                    </select>
                                </div>

                                <div class="form-group col-md-4">
                                    <label>{{__('einvoice::einvoice.chooseCountry')}}</label>
                                    <select name="country_id" id="country_id" required class="optional"
                                        style="direction: ltr">
                                        <option value=""></option>
                                        @foreach ($countries as $country) {}
                                            <option value="{{ $country->id }}"
                                                {{ old('country_id') == $country->id ? 'selected' : '' }}>
                                                {{ $country->ar_country }}</option>
                                        @endforeach
                                    </select>
                                </div>


                                <div class="form-group col-md-4">
                                    <label>{{__('einvoice::einvoice.chooseCity')}}</label>
                                    <select name="city_id" id="city_id" required class="optional"
                                        style="direction: ltr">
                                        <option value=""></option>

                                    </select>
                                </div>


                                <div class="form-group col-md-4">
                                    <label for="district_name">{{__('einvoice::einvoice.district_name')}}</label>
                                    <input type="text" name="district_name" class="form-control input-sm"
                                        value="{{ old('district_name') }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="street_name">{{__('einvoice::einvoice.street_name')}}</label>
                                    <input type="text" name="street_name" class="form-control input-sm"
                                        value="{{ old('street_name') }}">
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="building_number">{{__('einvoice::einvoice.building_number')}}</label>
                                    <input type="text" name="building_number" class="form-control input-sm"
                                        value="{{ old('building_number') }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="postal_code">{{__('einvoice::einvoice.postal_code')}}</label>
                                    <input type="text" name="postal_code" class="form-control input-sm"
                                        value="{{ old('postal_code') }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="postal_code">{{__('الرقم الإضافى للعنوان')}}</label>
                                    <input type="text" name="additional_no" class="form-control input-sm"
                                        value="{{ old('additional_no') }}">
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="po_box_number ">{{__('einvoice::einvoice.po_box_number')}} </label>
                                    <input type="text" name="po_box_number" class="form-control input-sm"
                                        value="{{ old('po_box_number') }}">
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="other_ref_id">{{__('einvoice::einvoice.other_ref_id')}}</label>
                                    <input type="text" name="other_ref_id" class="form-control input-sm"
                                        value="{{ old('other_ref_id') }}">
                                </div>

                                <div class="form-group pt-20 col-md-4">

                                    <button type="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button">
                                      {{__('einvoice::einvoice.add')}}
                                    </button>
                                </div>
                            </div>

                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


@endif





    <div class="col-sm-12">

        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{__('einvoice::einvoice.addresses')}} </h6>
                </div>
                <div class="clearfix"></div>
            </div><br>

            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table id="datable_1"
                                class="table table-condensed table-hover table-bordered display txt-center">
                                <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>

                                        <th>
                                           {{__('einvoice::einvoice.Company')}}
                                       /   {{__('einvoice::einvoice.Customer')}}
                                        </th>
                                        <th> {{__('einvoice::einvoice.Country')}}</th>
                                        <th> {{__('einvoice::einvoice.City')}}</th>
                                        <th> {{__('einvoice::einvoice.district_name')}}</th>
                                        <th> {{__('einvoice::einvoice.street_name')}}</th>
                                        <th> {{__('einvoice::einvoice.building_number')}}</th>
                                        <th> {{__('einvoice::einvoice.postal_code')}}</th>
                                        <th> {{__('einvoice::einvoice.po_box_number')}}</th>
                                        <th> {{__('einvoice::einvoice.other_ref_id')}}</th>
                                        {{-- <th>Added By</th> --}}
                                        <th> {{__('einvoice::einvoice.options')}}</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($addresses as $addrese)
                                        <tr>
                                       <td>{{$loop->iteration}}</td>
                                       <td>{{$addrese->addressable->name_ar}}</td>
                                        <td>{{$addrese->country->ar_country}}</td>
                                        <td>{{$addrese->city->city_name_ar}}</td>
                                        <td>{{$addrese-> district_name}}</td>
                                        <td>{{$addrese-> street_name }}</td>
                                        <td>{{$addrese-> building_number}}</td>
                                        <td>{{$addrese-> postal_code}}</td>
                                        <td>{{$addrese-> po_box_number}}</td>
                                        <td>{{$addrese-> other_ref_id}}</td>
                                        {{-- <td>{{$addrese->user->name}}</td> --}}

                                            <td>

                                                <a href="{{ url('/einvoice') }}/addresses/{{ $addrese->id }}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vClassification" method="post"
                                                    action="{{ url('/einvoice') }}/addresses/{{ $addrese->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button"
                                                        class="btn btn-danger btn-icon-anim btn-square btn-xsm destroy">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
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



@stop



@section('addCustomScripts')
    <script>
        $(document).ready(function() {

            $('body').on('click', 'button.destroy', function() {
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
                }, function(isConfirmed) {
                    if (isConfirmed) {
                        clickedButton.closest('form').submit();
                    } else {
                        return false;
                    }
                });
            });
        });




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
                                text: value.name_ar,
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
