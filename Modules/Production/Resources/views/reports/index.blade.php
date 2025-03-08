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
{{--            @if (!Auth::user()->hasPermission('Pieces Summary Reports', 'Read'))--}}
{{--            <li role="presentation" class="nav-item">--}}
{{--                <a data-toggle="tab" id="pieces_summary_tab" class="nav-link" role="tab" href="#pieces_summary" aria-expanded="false"> Pieces </a>--}}
{{--            </li>--}}

            <li role="presentation" class="nav-item">
                <a data-toggle="tab" id="pieces_summary_details_tab" class="nav-link" role="tab" href="#pieces_summary_details" aria-expanded="false"> Pieces Summary </a>
            </li>

            <li role="presentation" class="nav-item">
                <a data-toggle="tab" id="technical_tab" class="nav-link" role="tab" href="#technical" aria-expanded="false"> Technical Report </a>
            </li>

{{--            <li role="presentation" class="nav-item">--}}
{{--                <a data-toggle="tab" id="technical_all_jobs_tab" class="nav-link" role="tab" href="#technicalAllJobs" aria-expanded="false"> Technical All Jobs Report </a>--}}
{{--            </li>--}}
{{--            @endif--}}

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
                                                            <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="col-sm-4">
                                                    <div class='col-sm-4'>
                                                        <div class="form-group">
                                                            <div class="checkbox checkbox-success">
                                                                <input id="checkbox3" type="checkbox" name="export_xls">
                                                                <label for="checkbox3">
                                                                    <span class="fa fa-file-excel-o" style="font-size: larger;color: chocolate">
                                                                        {{__('maintenance::maintenance.excel')}}
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>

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
                                                <div class="col-sm-4">
                                                    <select name="foremen_id" class="select2 form-control">
                                                        <option value="all">All Foremen</option>
                                                        @foreach ($foremans as $foreman)
                                                            <option
                                                                value="{{ $foreman->id }}" {{ old('foremen_id') == $foreman->id ? 'selected' : '' }}>
                                                                {{ $foreman->name }}</option>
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
{{--                                                        <option value="preparation">Preparation Only</option>--}}
{{--                                                        <option value="fitUp">Fit-Up Only</option>--}}
                                                        <option value="return">Retrieve</option>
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
                                                <div class="col-sm-4">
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
                                        </form>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
{{--              @if (!Auth::user()->hasPermission('Pieces Summary Reports', 'Read'))--}}
{{--                <div id="pieces_summary" class="tab-pane fade" role="tabpanel">--}}
{{--                    <div class="col-md-12">--}}
{{--                        <div class="panel panel-default border-panel card-view">--}}
{{--                            <div class="panel-heading">--}}
{{--                                <div class="pull-left">--}}
{{--                                    <h6 class="panel-title txt-dark"> Pieces Summary </h6>--}}
{{--                                </div>--}}
{{--                                <div class="pull-right">--}}
{{--                                    <a class="pull-left inline-block mr-15" data-toggle="" href=""--}}
{{--                                       aria-expanded="true">--}}
{{--                                        <i class="zmdi zmdi-chevron-down"></i>--}}
{{--                                        <i class="zmdi zmdi-chevron-up"></i>--}}
{{--                                    </a>--}}
{{--                                </div>--}}
{{--                                <div class="clearfix"></div>--}}

{{--                            </div>--}}
{{--                            <br>--}}
{{--                            <div class="panel-wrapper " id="">--}}
{{--                                <div class="panel-body">--}}
{{--                                    <div align="center">--}}
{{--                                        <form class="form-inline" method="post" action="{{route('report.pieces')}}">--}}
{{--                                            @csrf--}}
{{--                                            <div class="row">--}}
{{--                                                <div class="form-group col-md-3">--}}
{{--                                                    <label class="control-label mb-10 text-left">{{__('ScsJob Number')}}</label>--}}
{{--                                                    <select name="job_id" id="job_id" class="optional" required>--}}
{{--                                                        <option value=""></option>--}}
{{--                                                        @forelse($jobs as $job)--}}
{{--                                                            <option value="{{$job->id}}">{{$job->contract->Name}}</option>--}}
{{--                                                        @empty--}}
{{--                                                        @endforelse--}}
{{--                                                    </select>--}}
{{--                                                </div>--}}
{{--                                                <div class="form-group col-md-3">--}}
{{--                                                    <label class="control-label mb-10 text-left">{{__('Zone Name')}}</label>--}}
{{--                                                    <select name="zone_id" id="zone_id" class="optional" >--}}
{{--                                                        <option value=""></option>--}}
{{--                                                    </select>--}}
{{--                                                </div>--}}
{{--                                                <div class="form-group  col-md-3">--}}
{{--                                                    <label class="control-label mb-10 text-left">{{__('Building Name')}}</label>--}}
{{--                                                    <select name="building_id" id="building_id" class="optional" >--}}
{{--                                                        <option value=""></option>--}}
{{--                                                    </select>--}}
{{--                                                </div>--}}

{{--                                                <div class="form-group  col-md-3">--}}
{{--                                                    <label class="control-label mb-10 text-left">{{__('Mark Name')}}</label>--}}
{{--                                                    <select name="mark_id" id="mark_id" class="optional" >--}}
{{--                                                        <option value=""></option>--}}
{{--                                                    </select>--}}
{{--                                                </div>--}}
{{--                                                <div class='form-group  col-md-3'>--}}

{{--                                                    <div class='input-group  datetimepicker1'>--}}
{{--                                                        <label class="control-label mb-10 text-lef">Start Date</label>--}}
{{--                                                        <input type='text' name="start_date" class="form-control"--}}
{{--                                                               placeholder="{{__('maintenance::maintenance.report_start_date')}}"--}}
{{--                                                               />--}}
{{--                                                    </div>--}}

{{--                                                </div>--}}
{{--                                                <div class='form-group  col-md-3'>--}}
{{--                                                    <div class='input-group  datetimepicker1'>--}}
{{--                                                        <label class="control-label mb-10 text-lef">End Date</label>--}}
{{--                                                        <input type='text' name="end_date" class="form-control"--}}
{{--                                                               placeholder="{{__('maintenance::maintenance.report_end_date')}}"--}}
{{--                                                               />--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}

{{--                                            </div>--}}
{{--                                            <br>--}}
{{--                                            <br>--}}
{{--                                            <div class="row">--}}

{{--                                                <div class="form-group  col-md-3">--}}
{{--                                                    <div class="checkbox checkbox-success">--}}
{{--                                                        <input id="checkbox3" type="checkbox" name="export_xls">--}}
{{--                                                        <label for="checkbox3">--}}
{{--                                                                    <span class="fa fa-file-excel-o"--}}
{{--                                                                          style="font-size: larger;color: chocolate">--}}
{{--                                                                        {{__('maintenance::maintenance.excel')}}--}}
{{--                                                                    </span>--}}
{{--                                                        </label>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}

{{--                                                <div class="form-group col-md-3">--}}
{{--                                                    <button class="btn btn-primary  btn-lable-wrap left-label btn-icon-anim ">--}}
{{--                                                        <span class="btn-text"> Pieces Summary</span>--}}
{{--                                                        <span class="fa fa-file-text"></span>--}}
{{--                                                    </button>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                            <br/>--}}
{{--                                            <br>--}}

{{--                                        </form>--}}
{{--                                    </div>--}}

{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}

                <div id="pieces_summary_details" class="tab-pane fade" role="tabpanel">
                    <div class="col-md-12">
                        <div class="panel panel-default border-panel card-view">
                            <div class="panel-heading">
                                <div class="pull-left">
                                    <h6 class="panel-title txt-dark"> Pieces Summary Details</h6>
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
                                        <form class="form-inline" method="post" action="{{route('report.piecesSummaryDetails')}}">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-3">
                                                    <label class="control-label mb-10 text-left">{{__('ScsJob Number')}}</label>
                                                    <select name="job_id" id="job_id" class="optional" required>
                                                        <option value=""></option>
                                                        @forelse($jobs as $job)
                                                            <option value="{{$job->id}}">{{$job->contract->Name}}</option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-3">
                                                    <label class="control-label mb-10 text-left">{{__('Zone Name')}}</label>
                                                    <select name="zone_id" id="zone_id" class="optional" >
                                                        <option value=""></option>
                                                    </select>
                                                </div>
                                                <div class="form-group  col-md-3">
                                                    <label class="control-label mb-10 text-left">{{__('Building Name')}}</label>
                                                    <select name="building_id" id="building_id" class="optional" >
                                                        <option value=""></option>
                                                    </select>
                                                </div>

                                                <div class="form-group  col-md-3">
                                                    <label class="control-label mb-10 text-left">{{__('Mark Name')}}</label>
                                                    <select name="mark_id" id="mark_id" class="optional" >
                                                        <option value=""></option>
                                                    </select>
                                                </div>
{{--                                                <div class='form-group  col-md-3'>--}}

{{--                                                    <div class='input-group  datetimepicker1'>--}}
{{--                                                        <label class="control-label mb-10 text-lef">Start Date</label>--}}
{{--                                                        <input type='text' name="start_date" class="form-control"--}}
{{--                                                               placeholder="{{__('maintenance::maintenance.report_start_date')}}"--}}
{{--                                                               />--}}
{{--                                                    </div>--}}

{{--                                                </div>--}}
{{--                                                <div class='form-group  col-md-3'>--}}
{{--                                                    <div class='input-group  datetimepicker1'>--}}
{{--                                                        <label class="control-label mb-10 text-lef">End Date</label>--}}
{{--                                                        <input type='text' name="end_date" class="form-control"--}}
{{--                                                               placeholder="{{__('maintenance::maintenance.report_end_date')}}"--}}
{{--                                                               />--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}

                                            </div>
                                            <br>
                                            <br>
                                            <div class="row text-center">


{{--                                                <div class='col-sm-2 '>--}}
{{--                                                    <div class="form-group">--}}
{{--                                                        <div class="checkbox checkbox-success">--}}
{{--                                                            <input id="piecesSummary" type="checkbox" name="exportSummary_xls">--}}
{{--                                                            <label for="piecesSummary">--}}
{{--                                                                    <span class="fa fa-file-excel-o" style="font-size: larger;color: chocolate">--}}
{{--                                                                        {{__('maintenance::maintenance.excel')}}--}}
{{--                                                                    </span>--}}
{{--                                                            </label>--}}
{{--                                                        </div>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}

                                                <div class="form-group col-md-4 ">
                                                    <button class="btn btn-primary  btn-lable-wrap left-label btn-icon-anim ">
                                                        <span class="fa fa-file-text"></span>
                                                        <span class="btn-text"> Pieces Summary</span>

                                                    </button>
                                                </div>
                                            </div>
                                            <br/>
                                            <br>

                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="technical" class="tab-pane fade" role="tabpanel">
                    <div class="col-md-12">
                        <div class="panel panel-default border-panel card-view">
                            <div class="panel-heading">
                                <div class="pull-left">
                                    <h6 class="panel-title txt-dark"> Technicals</h6>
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
                                        <form class="form-inline" method="post" action="{{route('report.technical')}}">
                                            @csrf
<!--                                            <div class="row">
                                                <div class="form-group col-md-3">
                                                    <label class="control-label mb-10 text-left">{{__('ScsJob Number')}}</label>
                                                    <select name="job_id" id="job_id" class="optional" required>
                                                        <option value=""></option>
                                                        @forelse($jobs as $job)
                                                            <option value="{{$job->id}}">{{$job->contract->Name}}</option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-3">
                                                    <label class="control-label mb-10 text-left">{{__('Zone Name')}}</label>
                                                    <select name="zone_id" id="zone_id" class="optional" >
                                                        <option value=""></option>
                                                    </select>
                                                </div>
                                                <div class="form-group  col-md-3">
                                                    <label class="control-label mb-10 text-left">{{__('Building Name')}}</label>
                                                    <select name="building_id" id="building_id" class="optional" >
                                                        <option value=""></option>
                                                    </select>
                                                </div>

                                                <div class="form-group  col-md-3">
                                                    <label class="control-label mb-10 text-left">{{__('Mark Name')}}</label>
                                                    <select name="mark_id" id="mark_id" class="optional" >
                                                        <option value=""></option>
                                                    </select>
                                                </div>
                                            </div>

                                                <br/>
                                                <br>-->
                                            <div class="row">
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
                                                <div class="row text-center">
                                                    <div class="form-group col-md-3">
                                                        <button class="btn btn-primary  btn-lable-wrap left-label btn-icon-anim ">
                                                            <span class="fa fa-file-text"></span>
                                                            <span class="btn-text">Technical Report</span>

                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <br/>
                                            <br>

                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="technicalAllJobs" class="tab-pane fade" role="tabpanel">
                    <div class="col-md-12">
                        <div class="panel panel-default border-panel card-view">
                            <div class="panel-heading">
                                <div class="pull-left">
                                    <h6 class="panel-title txt-dark"> Technical All Jobs</h6>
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
                                        <form class="form-inline" method="post" action="{{route('report.technicalAllJobs')}}">
                                            @csrf
                                            <div class="row">

                                                <div class="row text-center">
                                                    <div class="form-group col-md-3">
                                                        <button class="btn btn-primary  btn-lable-wrap left-label btn-icon-anim ">
                                                            <span class="fa fa-file-text"></span>
                                                            <span class="btn-text">Technical All Jobs Report</span>

                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <br/>
                                            <br>

                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
{{--                @endif--}}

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

            $('#job_id').change(function() {
                var job_id = parseInt($(this).val());
                if(isNaN(job_id) || job_id<1){
                    return false;
                }
                $("#zone_id").empty().append("<option/>");
                $("#building_id").empty().append("<option/>");
                $("#mark_by_building_id").empty().append("<option/>");
                $("#revision_by_mark_id").empty().append("<option/>");
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('zones.byJob')}}",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        id: job_id,
                    },
                    beforeSend: function() {
                        blockElement($('body'));
                    },
                    success: function(res) {
                        $.each(res.zones, function(key, value) {
                            $('#zone_id').append($("<option/>", {
                                value: value.id,
                                text: value.name,
                            }));
                        });
                        $.each(res.revisions, function(key, value) {
                            $('#revision_by_mark_id').append($("<option/>", {
                                value: value,
                                text: value,
                            }));
                        });
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                    complete:function(){
                        $('body').unblock();
                    }
                });
            });

            $('#zone_id').change(function() {
                var zone_id = parseInt($(this).val());
                if(isNaN(zone_id) || zone_id<1){
                    return false;
                }
                $("#building_id").empty().append("<option/>");
                $("#mark_by_building_id").empty().append("<option/>");
                $("#revision_by_mark_id").empty().append("<option/>");
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('buildings.byZone')}}",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        id: zone_id,
                    },
                    beforeSend: function() {
                        blockElement($('body'));
                    },
                    success: function(res) {
                        $.each(res.buildings, function(key, value) {
                            $('#building_id').append($("<option/>", {
                                value: value.id,
                                text: value.name,
                            }));
                        });
                        $.each(res.revisions, function(key, value) {
                            $('#revision_by_mark_id').append($("<option/>", {
                                value: value,
                                text: value,
                            }));
                        });
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                    complete:function(){
                        $('body').unblock();
                    }
                });
            });

            $('#building_id').change(function(e,data) {
                var building_id = parseInt($(this).val());
                if(isNaN(building_id) || building_id<1){
                    return false;
                }
                $("#mark_id").empty().append("<option/>");
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('pieceMark.byBuilding')}}",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        id: building_id,
                    },
                    beforeSend: function() {
                        blockElement($('body'));
                    },
                    success: function(res) {
                        $.each(res.marks, function(key, value) {
                            $('#mark_id').append($("<option/>", {
                                value: value.id,
                                text: value.name,
                            }));
                        });

                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                    complete:function(){
                        $('body').unblock();
                    }
                });
            });


        });

    </script>

@endsection
