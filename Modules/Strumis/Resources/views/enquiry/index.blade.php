@extends('layouts.main')

@section('pageContent')

    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">Enquiry</h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1"
                       aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix"></div>
            </div>
            <div id="collapse_1" class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="form-wrap">

                        <form action="{{url('/strumis/enquiries')}}" method="POST">
                            @csrf
                            @method('POST')
                        <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="">Enquiry ID </label>
                                    <input type="number" name="enquiry_id" class="form-control input-sm"
                                        value="{{old('enquiry_id')}}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="">Status</label>
                                    <input type="text" name="status" class="form-control input-sm"
                                        value="{{old('status')}}">
                                </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="">Enquiry</label>
                                <input type="text" name="enquiry" class="form-control input-sm"
                                       value="{{old('enquiry')}}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Customers</label>
                                <select name="" id="" class="select2 " style="direction: ltr">
                                    {{--@foreach($enquirys as  $enquiry )--}}
                                    {{--<option value="{{$enquiry}}" >{{$enquiry}}</option>--}}
                                    {{--@endforeach--}}
                                </select>
                            </div>
                        </div>
                        <div class="row">    
                            <div class="form-group col-md-6">
                                <label for="">Contact</label>
                                <input type="text" name="contact" class="form-control input-sm"
                                       value="{{old('contact')}}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Address</label>
                                <select class="select2 form-control demoselect" id="" name="">
                                    <option value=""></option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="">Telephone</label>
                                <input type="number" name="telephone" class="form-control input-sm"
                                       value="{{old('telephone')}}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Fax</label>
                                <input type="text" name="fax" class="form-control input-sm" value="{{old('fax')}}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="">Cell/Mobile</label>
                                <input type="number" name="mobile" class="form-control input-sm"
                                       value="{{old('mobile')}}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Email</label>
                                <input type="email" name="email" class="form-control input-sm" value="{{old('email')}}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6" >
                                <label for="">Zip Code</label>
                                <input type="number" name="zip_code" class="form-control input-sm"
                                       value="{{old('zip_code')}}">
                            </div>
                            <div class="form-group col-md-6 ">
                                <label for="">Parent Enquiry</label>
                                <select class="select2 form-control demoselect" id="" name="">
                                    <option value=""></option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="">Parent Category</label>
                                <select class="select2 form-control demoselect" id="" name="">
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="form-group col-md-6 ">
                                <label for="">Link To Estimate</label>
                                <select class="select2 form-control demoselect" id="" name="">
                                    <option value=""></option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="">Project</label>
                                <input type="text" name="" class="form-control input-sm" value="">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Enquiry Received</label>
                                <div class="input-group datetimepicker1">
                                    <input type="text" name="" class="form-control" placeholder="">
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6 ">
                                <label for="">Sales Area</label>
                                <select class="select2 form-control demoselect" id="" name="">
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Tender Return Date</label>
                                <div class="input-group datetimepicker1">
                                    <input type="text" name="" class="form-control"
                                            placeholder="">
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6 ">
                                <label for="">Sales Area</label>
                                <select class="select2 form-control demoselect" id="" name="">
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Date Deadlined</label>
                                <div class="input-group datetimepicker1">
                                    <input type="text" name="" class="form-control" placeholder="">
                                    <span class="input-group-addon">
                                                        <span class="glyphicon glyphicon-calendar"></span>
                                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6 ">
                                <label for="">Building Type</label>
                                <select class="select2 form-control demoselect" id="" name="">
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">Order State Date</label>
                                <div class="input-group datetimepicker1">
                                    <input type="text" name="" class="form-control" placeholder="">
                                    <span class="input-group-addon">
                                                        <span class="glyphicon glyphicon-calendar"></span>
                                                    </span>

                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4 ">
                                <label for="">Enquiry Size</label>
                                <input type="number" name="" class="form-control" placeholder="" >
                            </div>
                            <div class="form-group col-md-4">
                                <label for="">Steel Start Date</label>
                                <div class="input-group datetimepicker1">
                                    <input type="text" name="" class="form-control" placeholder="">
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                </div>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="">Enquiry Weight</label>
                                <input type="number" name="" class="form-control" placeholder="" >
                            </div>
                        </div>
                        
                        <div class="row">
                          
                            <div class="form-group pt-15 col-md-2">
                                <button type="submit" class="glyphicon glyphicon-plus btn btn-primary"> Add</button>
                            </div>
                        </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">Enquiries</h6>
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
                                    <th> Enquiry ID </th>
                                    <th>Status  </th>
                                    <th> Enquiry </th>
                                    <th> Customers </th>
                                    <th> Contact </th>
                                    <th> Address </th>
                                    <th> Telephone </th>
                                    <th> Fax </th>
                                    <th> Cell/Mobile</th>
                                    <th> Email </th>
                                    <th> Zip Code </th>
                                    <th> Parent Enquiry </th>
                                    <th> Parent Category </th>
                                    <th> Link To Estimate </th>
                                    <th> Project </th>
                                    <th> Enquiry Received </th>
                                    <th> Sales Area </th>
                                    {{-- <th> Tender Return Date </th>
                                    <th> Sales Area </th>
                                    <th> Date Deadlined </th>
                                    <th> Building Type </th>
                                    <th> Order State Date </th>
                                    <th> Enquiry Size </th>
                                    <th> Steel Start Date </th>
                                    <th> Enquiry Weight </th> --}}

                                    <th>Options</th>
                                </tr>
                                </thead>

                                <tbody>
                                {{--@forelse($enquiries as $enquiry)--}}
                                    {{--<tr>--}}
                                        {{--<td>{{$loop->iteration}}</td>--}}
                                        {{--<td>{{$enquiry-> }}</td>--}}
                                        {{--<td>{{$enquiry-> }}</td>--}}
                                        {{--<td>{{$enquiry-> }}</td>--}}
                                        {{--<td>{{$enquiry-> }}</td>--}}
                                        {{--<td>{{$enquiry-> }}</td>--}}
                                        {{--<td>{{$enquiry-> }}</td>--}}
                                        {{--<td>{{$enquiry-> }}</td>--}}
                                        {{--<td>{{$enquiry-> }}</td>--}}
                                        {{--<td>{{$enquiry-> }}</td>--}}
                                        {{--<td>{{$enquiry-> }}</td>--}}
                                        {{--<td>{{$enquiry-> }}</td>--}}
                                        {{--<td>{{$enquiry-> }}</td>--}}

                                        {{--<td>--}}
                                            {{--<a href="{{url('/customers')}}/{{$enquiry->id}}/edit">--}}
                                                {{--<button class="btn btn-success btn-icon-anim btn-square btn-xsm"><i--}}
                                                            {{--class="fa fa-pencil"></i></button>--}}
                                            {{--</a>--}}
                                            {{--<form class="inline-block frm_del_vClassification" method="post"--}}
                                                  {{--action="{{url('/customers')}}/{{$enquiry->id}}">--}}
                                                {{--@csrf--}}
                                                {{--@method('DELETE')--}}
                                                {{--<button type="button"--}}
                                                        {{--class="btn btn-danger btn-icon-anim btn-square btn-xsm result">--}}
                                                    {{--<i class="fa fa-trash"></i>--}}
                                                {{--</button>--}}
                                            {{--</form>--}}
                                        {{--</td>--}}
                                    {{--</tr>--}}
                                {{--@empty--}}
                                {{--@endforelse--}}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>


@endsection

@section('addCustomScripts')
    <script>
        $(document).ready(function () {
            $('button.result').click(function () {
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
                }, function (isConfirmed) {
                    if (isConfirmed) {
                        clickedButton.closest('form').submit();
                    } else {
                        return false;
                    }
                });
            });
        });
    </script>
    <script>
        var today = new Date();
        today.setDate(today.getDate());
        $('div.datetimepicker1 input,div.datetimepickerDate input').datetimepicker({
            format: 'YYYY-MM-DD',
            maxDate: today
        });
        $(document).ready(function () {
            $('div.date').closest('div.row').hide();
            $('select.demoselect').change(function () {
                var demo = $(this).val();
                if (demo == 'date') {
                    $(this).siblings("div.row").show();
                } else {
                    $(this).siblings("div.row").hide();
                }
            });
        });
    </script>

@endsection

