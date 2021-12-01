@extends('layouts.main')

@section('pageContent')

    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">Add New Addrese</h6>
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
                                    <label>Choose Addressable</label>
                                    <select name="addressable_id" id="addressable_id" required class="select2"
                                        style="direction: ltr">
                                        <option value=""></option>

                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label>Choose Addrese Type</label>
                                    <select name="addressable_type" id="addressable_type" required class="select2"
                                        style="direction: ltr">
                                        <option value=""></option>

                                    </select>
                                </div>

                                <div class="form-group col-md-4">
                                    <label>Choose Country</label>
                                    <select name="country_id" id="country_id" required class="select2"
                                        style="direction: ltr">
                                        <option value=""></option>
                                        @foreach ($countries as $country) {}
                                            <option value="{{ $country->id }}"
                                                {{ old('country_id') == $country->id ? 'selected' : '' }}>
                                                {{ $country->en_country }}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                            <div class="row">


                                <div class="form-group col-md-4">
                                    <label>Choose City</label>
                                    <select name="city_id" id="city_id" required class="select2"
                                        style="direction: ltr">
                                        <option value=""></option>
                                        @foreach ($cities as $city) {}
                                            <option value="{{ $city->id }}"
                                                {{ old('country_id') == $city->id ? 'selected' : '' }}>
                                                {{ $country->city_name_en }}</option>
                                        @endforeach
                                    </select>
                                </div>


                                <div class="form-group col-md-4">
                                    <label for="district_name">District Name</label>
                                    <input type="text" name="district_name" class="form-control input-sm"
                                        value="{{ old('district_name') }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="street_name">Street Name</label>
                                    <input type="text" name="street_name" class="form-control input-sm"
                                        value="{{ old('street_name') }}">
                                </div>

                            </div>



                            <div class="row">
                                <div class="form-group col-md-4">
                                    <label for="building_number">Building Number</label>
                                    <input type="text" name="building_number" class="form-control input-sm"
                                        value="{{ old('building_number') }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="postal_code">Postal Code</label>
                                    <input type="text" name="postal_code" class="form-control input-sm"
                                        value="{{ old('postal_code') }}">
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="po_box_number ">Post Office Box Number </label>
                                    <input type="text" name="po_box_number " class="form-control input-sm"
                                        value="{{ old('po_box_number ') }}">
                                </div>

                            </div>
                            <div class="row">
                                <div class="form-group col-md-4">
                                    <label for="other_ref_id">Other Ref</label>
                                    <input type="text" name="other_ref_id" class="form-control input-sm"
                                        value="{{ old('other_ref_id') }}">
                                </div>

                                <div class="form-group pt-30 col-md-4">

                                    <button type="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button">
                                        Add
                                    </button>
                                </div>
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
                    <h6 class="panel-title txt-dark">Addrese </h6>
                </div>
                <div class="clearfix"></div>
            </div><br>

            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>Addressable</th>
                                    <th>Addrese Type</th>
                                    <th>Country</th>
                                    <th>City</th>
                                    <th>District Name</th>
                                    <th>Street Name</th>
                                    <th>Building Number</th>
                                    <th>Postal Code</th>
                                    <th>Post Office Box Number</th>
                                    <th>Other Ref</th>
                                    <th>Added By</th>
                                    <th>Options</th>
                                </tr>
                                </thead>

                                <tbody>
                                @forelse($addresses as $addrese)
                                    <tr>
                                        {{-- <td>{{$loop->iteration}}</td> --}}
                                        {{-- <td>{{$addrese-> }}</td>
                                        <td>{{$addrese-> }}</td>
                                        <td>{{$addrese-> }}</td>
                                        <td>{{$addrese-> }}</td>
                                        <td>{{$addrese-> }}</td>
                                        <td>{{$addrese-> }}</td>
                                        <td>{{$addrese-> }}</td>
                                        <td>{{$addrese-> }}</td>
                                        <td>{{$addrese-> }}</td>
                                        <td>{{$addrese-> }}</td> --}}


                                        <td>

                                            <a href="{{url('/einvoice')}}/addresses/{{$addrese->id}}/edit">
                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                    <i class="fa fa-pencil"></i>
                                                </button>
                                            </a>
                                            <form class="inline-block frm_del_vClassification" method="post" action="{{url('/einvoice')}}/addresses/{{$addrese->id}}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm destroy">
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
        $(document).ready(function(){

            $('body').on('click','button.destroy',function () {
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
    @stop
