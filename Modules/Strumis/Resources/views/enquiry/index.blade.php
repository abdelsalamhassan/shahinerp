@extends('layouts.main')

@section('pageContent')


    <div class="col-md-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <form action="{{url('/industrySales/enquiry')}}" method="POST" >
                    @csrf
                    @method('POST')
                        <button type="submit" class="glyphicon glyphicon-plus btn btn-primary ">Create Enquiry</button>

                </form>
                <div class="pull-left">
                    <h6 class="panel-title txt-dark"></h6>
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

