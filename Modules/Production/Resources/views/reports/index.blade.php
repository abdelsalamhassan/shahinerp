@extends('layouts.main')
@section('addStyles')
    <style>
        button.btn_create_new_request span i {
            color: #ffffff;
        }
        button.btn_create_new_request:hover > span i {
            color: #d2252b;
        }
        div.panel-body {
            min-height: 415px;
            height: 415px;
        }
    </style>
@endsection
@section('pageContent')
    <div class="pills-struct vertical-pills mt-40 nav nav-tabs " id="myTab">
        <ul role="tablist" @if(App::getLocale() == 'en') class="nav nav-pills ver-nav-pills  pull-left col-sm-2"
            @else class="nav nav-pills ver-nav-pills  pull-left col-sm-2" @endif  id="myTabs_10">
            <li class="active" role="presentation">
                <a aria-expanded="true" class="nav-link active" data-toggle="tab" role="tab" id="qc_tab" href="#qc">QC Report</a>
            </li>
            <li role="presentation" class="nav-item">
                <a data-toggle="tab" id="foremen_tab" class="nav-link" role="tab" href="#foremen" aria-expanded="false"> Foremen </a>
            </li>

        </ul>
        <div class="row">
            <div class="tab-content" id="myTabContent_10">
                <div id="qc" class="tab-pane fade active in" role="tabpanel">
                    <div class="col-md-12">
                        <div class="panel panel-default border-panel card-view">
                            <div class="panel-heading">
                                <div class="pull-left">
                                    <h6 class="panel-title txt-dark"> QC </h6>
                                </div>
                                <div class="pull-right">
                                    <a class="pull-left inline-block mr-15" data-toggle="" href=""
                                       aria-expanded="true">
                                        <i class="zmdi zmdi-chevron-down"></i>
                                        <i class="zmdi zmdi-chevron-up"></i>
                                    </a>
                                </div>
                                <div class="clearfix"></div>

                            </div>
                            <br>
                            <div class="panel-wrapper " id="">
                                <div class="panel-body">
                                    <div align="center">
                                        <form class="form-inline" method="post" action="{{route('report.qc')}}">
                                            @csrf
                                            <div class="row">
                                                <div class="col-sm-4">
                                                    <select name="qc_engineer_id" class="select2 form-control">
                                                        <option value="all">All QC</option>
                                                        @foreach($qc_engineers as $qc)
                                                            <option value="{{$qc->id}}">{{$qc->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class='col-sm-4'>
                                                    <div class="form-group">
                                                        <div class='input-group  datetimepicker1'>
                                                            <input type='text' name="start_date" class="form-control"
                                                                   placeholder="{{__('maintenance::maintenance.report_start_date')}}"
                                                                   required/>
                                                            <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <br>
                                            <div class="row">
                                                <div class="col-sm-4">
                                                    <select name="status_id" class="select2 form-control">
                                                        <option value="all">All Status</option>
                                                        @foreach($statuses as $status)
                                                            <option value="{{$status->id}}">{{$status->name}}</option>
                                                        @endforeach
                                                        <option value="return">Retrieve Pieces</option>
                                                    </select>
                                                </div>

                                                <div class='col-sm-4'>
                                                    <div class="form-group">
                                                        <div class='input-group  datetimepicker1'>
                                                            <input type='text' name="end_date" class="form-control"
                                                                   placeholder="{{__('maintenance::maintenance.report_end_date')}}"
                                                                   required/>
                                                            <span class="input-group-addon"><span
                                                                    class="glyphicon glyphicon-calendar"></span></span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-sm-2">
                                                    <div class="form-group">
                                                        <button
                                                            class="btn btn-primary  btn-lable-wrap left-label btn-icon-anim btn_create_new_request">
                                                            <span class="btn-text"> QC Report</span>
                                                            <span class="fa fa-file-text"></span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <br/>
                                            <div class="row">
                                                {{--                                                <div class='col-sm-12'>--}}
                                                {{--                                                    <div class="form-group">--}}
                                                {{--                                                        <div class="checkbox checkbox-danger">--}}
                                                {{--                                                            <input type="checkbox" name="export_xls" value='true'>--}}
                                                {{--                                                            <label for="checkbox_1"><span class="fa fa-file-excel-o"> {{__('maintenance::maintenance.excel')}}</span></label>--}}
                                                {{--                                                        </div>--}}
                                                {{--                                                    </div>--}}
                                                {{--                                                    <div class="form-group">--}}
                                                {{--                                                        <div class="checkbox checkbox-danger">--}}
                                                {{--                                                            <input type="checkbox" id="check_total_qc"--}}
                                                {{--                                                                   name="check_total_qc"--}}
                                                {{--                                                                   value="1">--}}
                                                {{--                                                            <label for="check_total_qc"> {{__('maintenance::maintenance.total_report')}} </label>--}}
                                                {{--                                                        </div>--}}
                                                {{--                                                    </div>--}}
                                                {{--                                                </div>--}}
                                            </div>
                                            <br>
                                            <!--------------------------------------------------------------------------------->

                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="foremen" class="tab-pane fade" role="tabpanel">
                    <div class="col-md-12">
                        <div class="panel panel-default border-panel card-view">
                            <div class="panel-heading">
                                <div class="pull-left">
                                    <h6 class="panel-title txt-dark"> Foremen </h6>
                                </div>
                                <div class="pull-right">
                                    <a class="pull-left inline-block mr-15" data-toggle="" href=""
                                       aria-expanded="true">
                                        <i class="zmdi zmdi-chevron-down"></i>
                                        <i class="zmdi zmdi-chevron-up"></i>
                                    </a>
                                </div>
                                <div class="clearfix"></div>

                            </div>
                            <br>
                            <div class="panel-wrapper " id="">
                                <div class="panel-body">
                                    <div align="center">
                                        <form class="form-inline" method="post" action="{{route('report.foremen')}}">
                                            @csrf
                                            <div class="row">
                                                <div class="col-sm-3">
                                                    <select name="foremen_id" class="select2 form-control">
                                                        <option value="all">All Foremen</option>
                                                        @foreach($foremans as $foremen)
                                                            <option value="{{$foremen->id}}">{{$foremen->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class='col-sm-3'>
                                                    <div class="form-group">
                                                        <div class='input-group  datetimepicker1'>
                                                            <input type='text' name="start_date" class="form-control"
                                                                   placeholder="{{__('maintenance::maintenance.report_start_date')}}"
                                                                   required/>
                                                            <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class='col-sm-3'>
                                                    <div class="form-group">
                                                        <div class='input-group  datetimepicker1'>
                                                            <input type='text' name="end_date" class="form-control"
                                                                   placeholder="{{__('maintenance::maintenance.report_end_date')}}"
                                                                   required/>
                                                            <span class="input-group-addon"><span
                                                                    class="glyphicon glyphicon-calendar"></span></span>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{--                                            </div>--}}
                                                {{--                                            <br>--}}
                                                {{--                                            <div class="row">--}}

                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <button
                                                            class="btn btn-primary  btn-lable-wrap left-label btn-icon-anim btn_create_new_request">
                                                            <span class="btn-text"> Foremen Report</span>
                                                            <span class="fa fa-file-text"></span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <br/>
                                            <div class="row">
                                                {{--                                                <div class='col-sm-12'>--}}
                                                {{--                                                    <div class="form-group">--}}
                                                {{--                                                        <div class="checkbox checkbox-danger">--}}
                                                {{--                                                            <input type="checkbox" name="export_xls" value='true'>--}}
                                                {{--                                                            <label for="checkbox_1"><span class="fa fa-file-excel-o"> {{__('maintenance::maintenance.excel')}}</span></label>--}}
                                                {{--                                                        </div>--}}
                                                {{--                                                    </div>--}}
                                                {{--                                                    <div class="form-group">--}}
                                                {{--                                                        <div class="checkbox checkbox-danger">--}}
                                                {{--                                                            <input type="checkbox" id="check_total_qc"--}}
                                                {{--                                                                   name="check_total_qc"--}}
                                                {{--                                                                   value="1">--}}
                                                {{--                                                            <label for="check_total_qc"> {{__('maintenance::maintenance.total_report')}} </label>--}}
                                                {{--                                                        </div>--}}
                                                {{--                                                    </div>--}}
                                                {{--                                                </div>--}}
                                            </div>
                                            <br>
                     {{-- ---------------------------------------------------------------------------------  --}}
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('addScripts')
    <script>
        $(document).ready(function () {
            $('a[data-toggle="tab"]').on('show.bs.tab', function (e) {
                localStorage.setItem('activeTab', $(e.target).attr('href'));
            });
            var activeTab = localStorage.getItem('activeTab');
            if (activeTab) {
                $('#myTab a[href="' + activeTab + '"]').tab('show');
            }

            var today = new Date();
            today.setDate(today.getDate());

            $('div.datetimepicker1 input,div.datetimepickerDate input').datetimepicker({
                format: 'YYYY-MM-DD',
                maxDate: today
            });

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
