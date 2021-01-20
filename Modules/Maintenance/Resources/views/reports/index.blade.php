@extends('layouts.main')
@section('addStyles')
    {{--<link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>--}}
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
                <a aria-expanded="true" class="nav-link active" data-toggle="tab" role="tab" id="entries_tab" href="#entries">{{__('maintenance::maintenance.daily_entry')}} </a>
            </li>
            <li role="presentation" class="nav-item">
                <a data-toggle="tab" id="isues_tab" class="nav-link" role="tab" href="#issues" aria-expanded="false"> {{__('maintenance::maintenance.daily_issues')}}</a>
            </li>
            <li role="presentation" class="nav-item">
                <a data-toggle="tab" id="supplier_tab" class="nav-link" role="tab" href="#supplier" aria-expanded="false">
                    {{__('maintenance::maintenance.supplier')}} </a>
            </li>
            <li role="presentation" class="nav-item">
                <a data-toggle="tab" id="store_keeper_tab" class="nav-link" role="tab" href="#store_keeper" aria-expanded="false"> {{__('maintenance::maintenance.store_keeper')}}
                     </a>
            </li>
            {{--<li role="presentation" class="">--}}
                {{--<a data-toggle="tab" id="profile_tab_13" role="tab" href="#profile_13" aria-expanded="false">--}}
                    {{--المحاسب </a>--}}
            {{--</li>--}}
            <li role="presentation" class="nav-item">
                <a data-toggle="tab" id="machines_tab" class="nav-link" role="tab" href="#machinees" aria-expanded="false">
                    {{__('maintenance::maintenance.machine_report')}}  </a>
            </li>
            <li role="presentation" class="nav-item">
                <a data-toggle="tab" id="locations_tab" class="nav-link" role="tab" href="#locations" aria-expanded="false">{{__('maintenance::maintenance.location_report')}}  </a>
            </li>
            <li role="presentation" class="nav-item">
                <a data-toggle="tab" id="managment_tab" class="nav-link" role="tab" href="#managment"
                   aria-expanded="false">{{__('maintenance::maintenance.financial_management')}} </a>
            </li>
            <li role="presentation" class="nav-item">
                <a data-toggle="tab" id="profile_tab_18" class="nav-link" role="tab" href="#profile_18"
                   aria-expanded="false">{{__('maintenance::maintenance.actual_inventory')}} </a>
            </li>
            <li role="presentation" class="nav-item">
                <a data-toggle="tab" id="profile_tab_order_serial" class="nav-link" role="tab" href="#order_paper_serial"
                   aria-expanded="false">{{__('maintenance::maintenance.issues_with_issue_order_number')}}  </a>
            </li>
        </ul>
        {{--********    Entries And Issues Report     ******--}}
        <div class="row">
            <div class="tab-content" id="myTabContent_10">
                <div id="entries" class="tab-pane fade active in" role="tabpanel">
                    <div class="col-md-12">
                        <div class="panel panel-default border-panel card-view">
                            <div class="panel-heading">
                                <div class="pull-left">
                                    <h6 class="panel-title txt-dark"> {{__('maintenance::maintenance.daily_entry')}}</h6>
                                </div>
                                <div class="pull-right">
                                    <a class="pull-left inline-block mr-15" data-toggle="" href=""
                                       aria-expanded="true">
                                        <i class="zmdi zmdi-chevron-down"></i>
                                        <i class="zmdi zmdi-chevron-up"></i>
                                    </a>
                                </div>

                                <div class="clearfix">{{__('maintenance::maintenance.daily_entry')}} </div>
                            </div>
                            <div class="panel-wrapper " id="">
                                <div class="panel-body">
                                    <div align="center">

                                        <form class="form-inline" method="post" action="{{url('/maintenance')}}/entry_report"  >
                                            @csrf

                                            <select name="item" class="select2 form-control">
                                                <option value="">{{__('maintenance::maintenance.all_items')}}</option>
                                                @foreach($items as $item)
                                                    <option value="{{$item->id}}">{{$item->item_name_en}}</option>
                                                @endforeach
                                            </select><br><br>

                                            <button class="btn btn-primary  btn-lable-wrap left-label btn-icon-anim btn_create_new_request">
                                                <span class="btn-text"> {{__('maintenance::maintenance.daily_entry_report')}}</span>
                                                <span class="fa fa-file-text"></span>
                                            </button>
                                            <br><br>
                                            <!-----------------                  Pick date                   -------------->
                                            <div class="row">
                                                <div class='col-sm-6'>
                                                    <div class="form-group">
                                                        <div class='input-group  datetimepicker1'>
                                                            <input type='text' name="start_date" class="form-control"
                                                                   placeholder="{{__('maintenance::maintenance.report_start_date')}}" required/>
                                                            <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class='col-sm-6'>
                                                    <div class="form-group">
                                                        <div class='input-group  datetimepicker1'>
                                                            <input type='text' name="end_date" class="form-control"
                                                                   placeholder="{{__('maintenance::maintenance.report_end_date')}}" required/>
                                                            <span class="input-group-addon">
                                                <span class="glyphicon glyphicon-calendar"></span>
                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <br/>
                                            <div class="row">
                                                <div class='col-sm-12'>
                                                    <div class="form-group">
                                                        <div class="checkbox checkbox-danger">
                                                            <input type="checkbox" name="export_xls" value='true'>
                                                            <label for="checkbox_1"><span class="fa fa-file-excel-o"> {{__('maintenance::maintenance.excel')}}</span></label>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="checkbox checkbox-danger">
                                                            <input type="checkbox" id="chck_total_entries"
                                                                   name="chck_total_entries"
                                                                   value="1">
                                                            <label for="chck_total_entries"> {{__('maintenance::maintenance.total_report')}} </label>
                                                        </div>
                                                    </div>
                                                </div>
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
                <div id="issues" class="tab-pane fade" role="tabpanel">
                    <div class="col-md-12">
                        <div class="panel panel-default border-panel card-view">
                            <div class="panel-heading">
                                <div class="pull-left">
                                    <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.daily_issues')}}</h6>
                                </div>

                                <div class="pull-right">
                                    <a class="pull-left inline-block mr-15" data-toggle="" href="#"
                                       aria-expanded="true">
                                        <i class="zmdi zmdi-chevron-down"></i>
                                        <i class="zmdi zmdi-chevron-up"></i>
                                    </a>
                                </div>
                                <div class="clearfix"> {{__('maintenance::maintenance.daily_issues')}}</div>
                            </div>

                            <div class="panel-wrapper " id="">
                                <div class="panel-body">

                                    <div align="center">

                                        <form class="form-inline" method="post" action="{{url('/maintenance')}}/issue_report">
                                            @csrf

                                            <select name="item" class="select2 form-control">
                                                <option value="">{{__('maintenance::maintenance.all_items')}}</option>
                                                @foreach($items as $item)
                                                    <option value="{{$item->id}}">{{$item->item_name_en}}</option>
                                                @endforeach
                                            </select><br><br>

                                            <button
                                                    class="btn btn-primary btn-lable-wrap left-label btn-icon-anim btn_create_new_request">
                                                <span class="btn-text">{{__('maintenance::maintenance.daily_issues_report')}}</span>
                                                <span class="fa fa-file-text"></span>
                                            </button>
                                            <br><br>
                                            <!------------------------  Pick date   --------------------------->

                                            <div class="row">
                                                <div class='col-sm-6'>
                                                    <div class="form-group">
                                                        <div class='input-group  datetimepicker1'>
                                                            <input type='text' name="start_date" class="form-control"
                                                                   placeholder="{{__('maintenance::maintenance.report_start_date')}}"/>
                                                            <span class="input-group-addon">
                                                <span class="glyphicon glyphicon-calendar"></span>
                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class='col-sm-6'>
                                                    <div class="form-group">
                                                        <div class='input-group  datetimepicker1'>
                                                            <input type='text' name="end_date" class="form-control"
                                                                   placeholder="{{__('maintenance::maintenance.report_end_date')}}"/>
                                                            <span class="input-group-addon">
                                                <span class="glyphicon glyphicon-calendar"></span>
                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <br>
                                            <div class="form-group">
                                                <div class='col-sm-12'>
                                                    <div class="form-group">
                                                        <div class="checkbox checkbox-danger">
                                                            <input type="checkbox" name="export_xls" value='true'>
                                                            <label for="checkbox_1"><span class="fa fa-file-excel-o"> {{__('maintenance::maintenance.excel')}} </span></label>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="checkbox checkbox-danger">
                                                            <input type="checkbox" id="chck_total_issues"
                                                                   name="chck_total_issues" value="1">
                                                            <label for="chck_total_issues">{{__('maintenance::maintenance.total_report')}} </label>
                                                        </div>
                                                    </div>
                                                    {{--<div class="form-group">--}}
                                                        {{--<div class="checkbox checkbox-danger">--}}
                                                            {{--<input type="checkbox" id="order_paper_serial"--}}
                                                                   {{--name="order_paper_serial" value="1">--}}
                                                            {{--<label for="order_paper_serial"> تقرير إذن الصرف </label>--}}
                                                        {{--</div>--}}
                                                    {{--</div>--}}
                                                </div>
                                            </div>
                                            <br>
                                            <!-- ------------------------------------------------------->
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                {{--******    Supplier And Store Kepper Report    ******--}}

                <div id="supplier" class="tab-pane fade" role="tabpanel">
                    <div class="col-md-12">
                        <div class="panel panel-default border-panel card-view">
                            <div class="panel-heading">
                                <div class="pull-left">
                                    <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.supplier')}}</h6>
                                </div>
                                <div class="pull-right">
                                    <a class="pull-left inline-block mr-15" data-toggle="" href="#"
                                       aria-expanded="true">
                                        <i class="zmdi zmdi-chevron-down"></i>
                                        <i class="zmdi zmdi-chevron-up"></i>
                                    </a>
                                </div>
                                <div class="clearfix">{{__('maintenance::maintenance.supplier_report')}}  </div>
                            </div>
                            <div class="panel-wrapper " id="">
                                <div class="panel-body">

                                    <div align="center">

                                        <form class="form-inline" method="post" action="{{url('/maintenance')}}/supplier_report">
                                            @csrf
                                            <select name="supplier" class="select2 form-control">
                                                <option value=""> {{__('maintenance::maintenance.supplier')}}</option>
                                                @foreach($suppliers as $supplier)
                                                    <option value="{{$supplier->id}}">{{$supplier->supplier_name_ar}}</option>
                                                @endforeach
                                            </select><br><br>

                                            <select class="select2 form-control demoselect" id="demo2" name="type">

                                                {{--<option value="">نــــوع التقرير</option>--}}
                                                <option value="all">{{__('maintenance::maintenance.all')}}</option>
                                                <option value="date">{{__('maintenance::maintenance.specific_period')}} </option>


                                            </select><br><br>

                                            <!-----------------                  Pick date                   -------------->
                                            <div class="row ">
                                                <div class='input-group date select_date2 datetimepicker1'>
                                                    <input type='text' name="start_date" class="form-control"
                                                           placeholder="{{__('maintenance::maintenance.report_start_date')}}"/>
                                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                                </div>

                                                <div class='input-group date select_date2 datetimepicker1'>
                                                    <input type='text' name="end_date" class="form-control"
                                                           placeholder="{{__('maintenance::maintenance.report_end_date')}}"/>
                                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                                </div>
                                            </div>

                                            <br>
                                            <div class="form-group">
                                                <div class='col-sm-12'>
                                                    <div class="form-group">
                                                        <div class="checkbox checkbox-danger">
                                                            <input type="checkbox" name="export_xls" value='true'>
                                                            <label for="checkbox_1"><span class="fa fa-file-excel-o"> {{__('maintenance::maintenance.excel')}} </span></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="checkbox checkbox-danger">
                                                    <input type="checkbox" id="chck_total_suppliers"
                                                           name="chck_total_suppliers" value="1">
                                                    <label for="chck_total_suppliers">{{__('maintenance::maintenance.total_supplier_invoices')}}</label>
                                                </div>
                                            </div>
                                            <br>
                                            <br><br>

                                            <button
                                                    class="btn btn-primary btn-lable-wrap left-label btn-icon-anim btn_create_new_request">
                                                <span class="btn-text">{{__('maintenance::maintenance.supplier_report')}} </span>
                                                <span class="fa fa-file-text"></span>

                                            </button>

                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="store_keeper" class="tab-pane fade" role="tabpanel">
                    <div class="col-md-12">
                        <div class="panel panel-default border-panel card-view">
                            <div class="panel-heading">
                                <div class="pull-left">
                                    <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.store_keeper')}}</h6>
                                </div>
                                <div class="pull-right">
                                    <a class="pull-left inline-block mr-15" data-toggle="" href="#"
                                       aria-expanded="true">
                                        <i class="zmdi zmdi-chevron-down"></i>
                                        <i class="zmdi zmdi-chevron-up"></i>
                                    </a>
                                </div>
                                <div class="clearfix">{{__('maintenance::maintenance.store_keeper_report')}}</div>
                            </div>

                            <div class="panel-wrapper " id="">
                                <div class="panel-body">

                                    <div align="center">

                                        <form class="form-inline" method="post" action="{{url('/maintenance')}}/keeper_report">
                                            @csrf

                                            <select name="store" class="select2 form-control">
                                                <option value="">{{__('maintenance::maintenance.store_keeper')}} </option>
                                                @foreach($stores as $store)
                                                    <option value="{{$store->id}}">{{$store->name}}</option>
                                                @endforeach
                                            </select>
                                            <br><br>
                                            <select class="select2 form-control demoselect" id="demo1" name="type">
                                                {{--<option value="">نــــوع التقرير</option>--}}
                                                <option value="all"> {{__('maintenance::maintenance.all')}}</option>
                                                <option value="date"> {{__('maintenance::maintenance.specific_period')}}</option>


                                            </select><br><br>

                                            <!-----------------                  Pick date                   -------------->
                                            <div class="row ">
                                                <div class='input-group date select_date1 datetimepicker1'>
                                                    <input type='text' name="start_date" class="form-control"
                                                           placeholder="{{__('maintenance::maintenance.report_start_date')}}"/>
                                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                                </div>

                                                <div class='input-group date select_date1 datetimepicker1'>
                                                    <input type='text' name="end_date" class="form-control"
                                                           placeholder="{{__('maintenance::maintenance.report_end_date')}}"/>
                                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                                </div>
                                            </div>

                                            <br>
                                            <div class="form-group">
                                                <div class='col-sm-12'>
                                                    <div class="form-group">
                                                        <div class="checkbox checkbox-danger">
                                                            <input type="checkbox" name="export_xls" value='true'>
                                                            <label for="checkbox_1"><span class="fa fa-file-excel-o"> {{__('maintenance::maintenance.excel')}} </span></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <br>
                                            <br><br>
                                            <!--------------------------------------------------------------------------------->


                                            <button
                                                    class="btn btn-primary btn-lable-wrap left-label btn-icon-anim btn_create_new_request">
                                                <span class="btn-text">{{__('maintenance::maintenance.store_keeper_report')}}</span>
                                                <span class="fa fa-file-text"></span>

                                            </button>

                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{--*******     Accountant And Finance Report     *******--}}

                <div id="profile_13" class="tab-pane fade" role="tabpanel">
                    {{--<div class="col-md-12">--}}
                        {{--<div class="panel panel-default border-panel card-view">--}}
                            {{--<div class="panel-heading">--}}
                                {{--<div class="pull-left">--}}
                                    {{--<h6 class="panel-title txt-dark">المحاســــب</h6>--}}
                                {{--</div>--}}
                                {{--<div class="pull-right">--}}
                                    {{--<a class="pull-left inline-block mr-15" data-toggle="" href="#"--}}
                                       {{--aria-expanded="true">--}}
                                        {{--<i class="zmdi zmdi-chevron-down"></i>--}}
                                        {{--<i class="zmdi zmdi-chevron-up"></i>--}}
                                    {{--</a>--}}
                                {{--</div>--}}
                                {{--<div class="clearfix">تقرير المحاسب الموافق على الفاتورة</div>--}}
                            {{--</div>--}}
                            {{--<div class="panel-wrapper " id="">--}}
                                {{--<div class="panel-body">--}}

                                    {{--<div align="center">--}}

                                        {{--<form class="form-inline" method="post" action="{{url('/maintenance')}}/accounting_report">--}}
                                            {{--@csrf--}}

                                            {{--<select name="accountant" class="select2 form-control">--}}
                                                {{--<option value="">المحاسبين</option>--}}
                                                {{--@foreach($accountings as $accounting)--}}
                                                    {{--<option value="{{$accounting->id}}">{{$accounting->name}}</option>--}}
                                                {{--@endforeach--}}
                                            {{--</select>--}}
                                            {{--<br><br>--}}
                                            {{--<select class="select2 form-control demoselect" id="demo5" name="type">--}}
                                                {{--<option value="">نــــوع التقرير</option>--}}
                                                {{--<option value="all"> {{__('maintenance::maintenance.all')}}</option>--}}
                                                {{--<option value="date"> {{__('maintenance::maintenance.specific_period')}}</option>--}}


                                            {{--</select><br><br>--}}

                                            {{--<!-----------------                  Pick date                   -------------->--}}

                                            {{--<div class="row ">--}}
                                                {{--<div class='input-group date select_date5 datetimepicker1'>--}}

                                                    {{--<input type='text' name="start_date" class="form-control"--}}
                                                           {{--placeholder="{{__('maintenance::maintenance.report_start_date')}}"/>--}}
                                                    {{--<span class="input-group-addon">--}}
        {{--<span class="glyphicon glyphicon-calendar"></span>--}}
        {{--</span>--}}
                                                {{--</div>--}}
                                                {{--<div class='input-group date select_date5 datetimepicker1'>--}}
                                                    {{--<input type='text' name="end_date" class="form-control"--}}
                                                           {{--placeholder="{{__('maintenance::maintenance.report_end_date')}}"/>--}}
                                                    {{--<span class="input-group-addon">--}}
        {{--<span class="glyphicon glyphicon-calendar"></span>--}}
        {{--</span>--}}
                                                {{--</div>--}}
                                            {{--</div>--}}

                                            {{--<br>--}}
                                            {{--<div class="form-group">--}}
                                                {{--<div class='col-sm-12'>--}}
                                                    {{--<div class="form-group">--}}
                                                        {{--<div class="checkbox checkbox-danger">--}}
                                                            {{--<input type="checkbox" name="export_xls" value='true'>--}}
                                                            {{--<label for="checkbox_1"><span class="fa fa-file-excel-o"> {{__('maintenance::maintenance.excel')}} </span></label>--}}
                                                        {{--</div>--}}
                                                    {{--</div>--}}
                                                {{--</div>--}}
                                            {{--</div>--}}
                                            {{--<br>--}}
                                            {{--<br><br>--}}
                                            {{--<!--------------------------------------------------------------------------------->--}}
                                            {{--<button--}}
                                                    {{--class="btn btn-primary btn-lable-wrap left-label btn-icon-anim btn_create_new_request">--}}
                                                {{--<span class="btn-text"> تقرير المحاسب </span>--}}
                                                {{--<span class="fa fa-file-text"></span>--}}

                                            {{--</button>--}}
                                        {{--</form>--}}
                                    {{--</div>--}}

                                {{--</div>--}}
                            {{--</div>--}}
                        {{--</div>--}}
                    {{--</div>--}}
                </div>
                <div id="managment" class="tab-pane fade" role="tabpanel">
                    <div class="col-md-12">
                        <div class="panel panel-default border-panel card-view">
                            <div class="panel-heading">
                                <div class="pull-left">
                                    <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.financial_management')}}</h6>
                                </div>
                                <div class="pull-right">
                                    <a class="pull-left inline-block mr-15" data-toggle="" href="#"
                                       aria-expanded="true">
                                        <i class="zmdi zmdi-chevron-down"></i>
                                        <i class="zmdi zmdi-chevron-up"></i>
                                    </a>
                                </div>
                                <div class="clearfix">{{__('maintenance::maintenance.the_manager_report_approving_the_invoice')}}</div>
                            </div>
                            <div class="panel-wrapper " id="">
                                <div class="panel-body">

                                    <div align="center">

                                        <form class="form-inline" method="post" action="{{url('/maintenance')}}/finantial_report">
                                            @csrf

                                            <select name="finance" class="select2 form-control">
                                                <option value=""> {{__('maintenance::maintenance.financial_manager')}}</option>

                                                @foreach($finances as $finance)
                                                    <option value="{{$finance->id}}">{{$finance->name}}</option>
                                                @endforeach
                                            </select>
                                            <br><br>

                                            <select class="select2 form-control demoselect" id="demo6" name="type">

                                                {{--<option value="">نــــوع التقرير</option>--}}
                                                <option value="all"> {{__('maintenance::maintenance.all')}}</option>
                                                <option value="date"> {{__('maintenance::maintenance.specific_period')}}</option>

                                            </select><br><br>

                                            <!-----------------                  Pick date                      -------------->

                                            <div class="row ">
                                                <div class='input-group date select_date6 datetimepicker1'>

                                                    <input type='text' name="start_date" class="form-control"
                                                           placeholder="{{__('maintenance::maintenance.report_start_date')}}"/>
                                                    <span class="input-group-addon">
                                           <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                                                </div>
                                                <div class='input-group date select_date6 datetimepicker1'>
                                                    <input type='text' name="end_date" class="form-control"
                                                           placeholder="{{__('maintenance::maintenance.report_end_date')}}"/>
                                                    <span class="input-group-addon">
                                            <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                                                </div>
                                            </div>

                                            <br>
                                            <div class="form-group">
                                                <div class='col-sm-12'>
                                                    <div class="form-group">
                                                        <div class="checkbox checkbox-danger">
                                                            <input type="checkbox" name="export_xls" value='true'>
                                                            <label for="checkbox_1"><span class="fa fa-file-excel-o"> {{__('maintenance::maintenance.excel')}} </span></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <br>
                                            <br><br>
                                            <!--------------------------------------------------------------------------------->
                                            <button
                                                    class="btn btn-primary btn-lable-wrap left-label btn-icon-anim btn_create_new_request">
                                                <span class="btn-text">{{__('maintenance::maintenance.financial_management_report')}}  </span>
                                                <span class="fa fa-file-text"></span>

                                            </button>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>



                {{----************              **********************----}}
                <div id="machinees" class="tab-pane fade" role="tabpanel">
                    <div class="col-md-12">
                        <div class="panel panel-default border-panel card-view">
                            <div class="panel-heading">
                                <div class="pull-left">
                                    <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.machines')}}</h6>
                                </div>
                                <div class="pull-right">
                                    <a class="pull-left inline-block mr-15" data-toggle="" href="#"
                                       aria-expanded="true">
                                        <i class="zmdi zmdi-chevron-down"></i>
                                        <i class="zmdi zmdi-chevron-up"></i>
                                    </a>
                                </div>
                                <div class="clearfix">{{__('maintenance::maintenance.machine_report')}}</div>
                            </div>
                            <div class="panel-wrapper " id="">
                                <div class="panel-body">

                                    <div align="center">

                                        <form class="form-inline" method="post" action="{{url('/maintenance')}}/machine_report">
                                            @csrf
                                            <select name="machine" class="select2 form-control">
                                                <option value="all">{{__('maintenance::maintenance.machines')}}</option>
                                                @foreach($machines as $machine)
                                                    <option value="{{$machine->id}}">{{$machine->machine_name_en}}</option>
                                                @endforeach
                                            </select><br><br>

                                            <select class="select2 form-control demoselect" id="demo15" name="type">

                                                {{--<option value="">نــــوع التقرير</option>--}}
                                                <option value="all"  > {{__('maintenance::maintenance.all')}}</option>
                                                <option value="date" > {{__('maintenance::maintenance.specific_period')}}</option>


                                            </select><br><br>

                                            <!-----------------                  Pick date                   -------------->
                                            <div class="row ">
                                                <div class='input-group date select_date2 datetimepicker1'>
                                                    <input type='text' name="start_date" class="form-control"
                                                           placeholder="{{__('maintenance::maintenance.report_start_date')}}"/>
                                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                                </div>

                                                <div class='input-group date select_date2 datetimepicker1'>
                                                    <input type='text' name="end_date" class="form-control"
                                                           placeholder="{{__('maintenance::maintenance.report_end_date')}}"/>
                                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                                </div>
                                            </div>

                                            <br>
                                            <div class="form-group">
                                                <div class='col-sm-12'>
                                                    <div class="form-group">
                                                        <div class="checkbox checkbox-danger">
                                                            <input type="checkbox" name="export_xls" value='true'>
                                                            <label for="checkbox_1"><span class="fa fa-file-excel-o"> {{__('maintenance::maintenance.excel')}} </span></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            {{--<div class="form-group">--}}
                                                {{--<div class="checkbox checkbox-danger">--}}
                                                    {{--<input type="checkbox" id="chck_total_machines"--}}
                                                           {{--name="chck_total_machines" value="1">--}}
                                                    {{--<label for="chck_total_machines"> اجمالى تقرير ماكينات </label>--}}
                                                {{--</div>--}}
                                            {{--</div>--}}
                                            <br>
                                            <br><br>

                                            <button
                                                    class="btn btn-primary btn-lable-wrap left-label btn-icon-anim btn_create_new_request">
                                                <span class="btn-text">{{__('maintenance::maintenance.machine_report')}} </span>
                                                <span class="fa fa-file-text"></span>

                                            </button>

                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{----************              **********************----}}
                {{----************              **********************----}}
                <div id="locations" class="tab-pane fade" role="tabpanel">
                    <div class="col-md-12">
                        <div class="panel panel-default border-panel card-view">
                            <div class="panel-heading">
                                <div class="pull-left">
                                    <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.locations')}}</h6>
                                </div>
                                <div class="pull-right">
                                    <a class="pull-left inline-block mr-15" data-toggle="" href="#"
                                       aria-expanded="true">
                                        <i class="zmdi zmdi-chevron-down"></i>
                                        <i class="zmdi zmdi-chevron-up"></i>
                                    </a>
                                </div>
                                <div class="clearfix">{{__('maintenance::maintenance.location_report')}} </div>
                            </div>
                            <div class="panel-wrapper " id="">
                                <div class="panel-body">

                                    <div align="center">

                                        <form class="form-inline" method="post" action="{{url('/maintenance')}}/location_report">
                                            @csrf
                                            <select name="location" class="select2 form-control">
                                                <option value="all">{{__('maintenance::maintenance.location_name')}}</option>
                                                @foreach($locations as $location)
                                                    <option value="{{$location->id}}">{{$location->en_name}}</option>
                                                @endforeach
                                            </select><br><br>

                                            <select class="select2 form-control demoselect" id="demo16" name="type">

                                                {{--<option value="">نــــوع التقرير</option>--}}
                                                <option value="all"  > {{__('maintenance::maintenance.all')}}</option>
                                                <option value="date" > {{__('maintenance::maintenance.specific_period')}}</option>


                                            </select><br><br>

                                            <!-----------------                  Pick date                   -------------->
                                            <div class="row ">
                                                <div class='input-group date select_date2 datetimepicker1'>
                                                    <input type='text' name="start_date" class="form-control"
                                                           placeholder="{{__('maintenance::maintenance.report_start_date')}}"/>
                                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                                </div>

                                                <div class='input-group date select_date2 datetimepicker1'>
                                                    <input type='text' name="end_date" class="form-control"
                                                           placeholder="{{__('maintenance::maintenance.report_end_date')}}"/>
                                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                                </div>
                                            </div>

                                            <br>
                                            <div class="form-group">
                                                <div class='col-sm-12'>
                                                    <div class="form-group">
                                                        <div class="checkbox checkbox-danger">
                                                            <input type="checkbox" name="export_xls" value='true'>
                                                            <label for="checkbox_1"><span class="fa fa-file-excel-o"> {{__('maintenance::maintenance.excel')}} </span></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            {{--<div class="form-group">--}}
                                            {{--<div class="checkbox checkbox-danger">--}}
                                            {{--<input type="checkbox" id="chck_total_locations"--}}
                                            {{--name="chck_total_locations" value="1">--}}
                                            {{--<label for="chck_total_locations"> اجمالى تقرير  </label>--}}
                                            {{--</div>--}}
                                            {{--</div>--}}
                                            <br>
                                            <br><br>

                                            <button
                                                    class="btn btn-primary btn-lable-wrap left-label btn-icon-anim btn_create_new_request">
                                                <span class="btn-text">{{__('maintenance::maintenance.location_report')}} </span>
                                                <span class="fa fa-file-text"></span>

                                            </button>

                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{----************              **********************----}}

                <div id="profile_18" class="tab-pane fade" role="tabpanel">
                    <div class="col-md-12">
                        <div class="panel panel-default border-panel card-view">
                            <div class="panel-heading">
                                <div class="pull-left">
                                    <h6 class="panel-title txt-dark"> {{__('maintenance::maintenance.actual_inventory')}} </h6>
                                </div>
                                <div class="pull-right">
                                    <a class="pull-left inline-block mr-15"
                                       aria-expanded="true">
                                        <i class="zmdi zmdi-chevron-down"></i>
                                        <i class="zmdi zmdi-chevron-up"></i>
                                    </a>
                                </div>
                                <div class="clearfix"> {{__('maintenance::maintenance.actual_inventory_report_with_date')}}</div>
                            </div>
                            <div class="panel-wrapper">
                                <div class="panel-body">

                                    <div align="center">

                                        <form class="form-inline" method="post"
                                              action="{{url('/maintenance')}}/audit_report">
                                            @csrf
                                            @method('POST')
                                            <br><br>
                                            <div class='input-group  col-md-6 datetimepickerDate'>
                                                <input type='text' name="date" class="form-control"
                                                       placeholder="{{__('maintenance::maintenance.report_date')}} "/>
                                                <span class="input-group-addon">
                                                <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                            </div>

                                            <br><br><br>

                                            <!-----------------                  Pick date                      -------------->

                                            <br>
                                            <div class="form-group">
                                                <div class='col-sm-12'>
                                                    <div class="form-group">
                                                        <div class="checkbox checkbox-danger">
                                                            <input type="checkbox" name="export_xls" value='true'>
                                                            <label for="export_xls"><span
                                                                        class="fa fa-file-excel-o"> {{__('maintenance::maintenance.excel')}} </span></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <br>
                                            <br><br>
                                            <!--------------------------------------------------------------------------------->
                                            <button
                                                    class="btn btn-primary btn-lable-wrap left-label btn-icon-anim btn_create_new_request">
                                                <span class="btn-text"> {{__('maintenance::maintenance.material_report')}} </span>
                                                <span class="fa fa-file-text"></span>

                                            </button>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div id="order_paper_serial" class="tab-pane fade" role="tabpanel">
                    <div class="col-md-12">
                        <div class="panel panel-default border-panel card-view">
                            <div class="panel-heading">
                                <div class="pull-left">
                                    <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.issues_with_issue_order')}}  </h6>
                                </div>

                                <div class="pull-right">
                                    <a class="pull-left inline-block mr-15" data-toggle="" href="#"
                                       aria-expanded="true">
                                        <i class="zmdi zmdi-chevron-down"></i>
                                        <i class="zmdi zmdi-chevron-up"></i>
                                    </a>
                                </div>
                                <div class="clearfix">{{__('maintenance::maintenance.daily_issues_report')}}   </div>
                            </div>

                            <div class="panel-wrapper " id="">
                                <div class="panel-body">

                                    <div align="center">

                                        <form class="form-inline" method="post" action="{{url('/maintenance')}}/order_paper_serial_report">
                                            @csrf
                                            <select name="order_paper_serial" class="select2 form-control">
                                                <option value="all"> {{__('maintenance::maintenance.issues_with_issue_order_number')}} </option>
                                                @foreach($order_paper_serial  as $serial)
                                                    <option value="{{$serial}}">{{$serial}}</option>
                                                @endforeach
                                            </select><br><br>


                                            <div class="form-group">
                                                <div class='col-sm-12'>
                                                    <div class="form-group">
                                                        <div class="checkbox checkbox-danger">
                                                            <input type="checkbox" name="export_xls" value='true'>
                                                            <label for="checkbox_1"><span class="fa fa-file-excel-o"> {{__('maintenance::maintenance.excel')}} </span></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <br><br>
                                            <button
                                                    class="btn btn-primary btn-lable-wrap left-label btn-icon-anim btn_create_new_request">
                                                <span class="btn-text">{{__('maintenance::maintenance.issues_with_issue_order_number')}} </span>
                                                <span class="fa fa-file-text"></span>
                                            </button>
                                            <!-- ------------------------------------------------------->
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            {{--<div class="col-md-6">--}}
            {{--<div class="panel panel-default border-panel card-view">--}}
            {{--<div class="panel-heading">--}}
            {{--<div class="pull-left">--}}
            {{--<h6 class="panel-title txt-dark">صاحـب العـهـدة</h6>--}}
            {{--</div>--}}
            {{--<div class="pull-right">--}}
            {{--<a class="pull-left inline-block mr-15" data-toggle="" href="#"--}}
            {{--aria-expanded="true">--}}
            {{--<i class="zmdi zmdi-chevron-down"></i>--}}
            {{--<i class="zmdi zmdi-chevron-up"></i>--}}
            {{--</a>--}}
            {{--</div>--}}
            {{--<div class="clearfix">تقرير أمناء العهدة</div>--}}
            {{--</div>--}}
            {{--<div class="panel-wrapper " id="">--}}
            {{--<div class="panel-body">--}}

            {{--<div align="center">--}}

            {{--<form class="form-inline" method="post" action="/maintenance/keeper_report">--}}
            {{--@csrf--}}

            {{--<select name="keeper" class="select2 form-control">--}}
            {{--<option value="">أمين العهدة</option>--}}
            {{--@foreach($keepers as $keeper)--}}
            {{--<option value="{{$keeper->id}}">{{$keeper->name}}</option>--}}
            {{--@endforeach--}}
            {{--</select><br><br>--}}

            {{--<select class="select2 form-control demoselect" id="demo4" name="type">--}}
            {{--<option value="">نــــوع التقرير</option>--}}
            {{--<option value="all"> {{__('maintenance::maintenance.all')}}</option>--}}
            {{--<option value="date"> {{__('maintenance::maintenance.specific_period')}}</option>--}}


            {{--</select><br><br>--}}

            {{--<!-----------------                  Pick date                   -------------->--}}
            {{--<div class="row ">--}}
            {{--<div class='input-group date select_date4 datetimepicker1'>--}}

            {{--<input type='text' name="start_date" class="form-control"--}}
            {{--placeholder="{{__('maintenance::maintenance.report_start_date')}}"/>--}}
            {{--<span class="input-group-addon">--}}
            {{--<span class="glyphicon glyphicon-calendar"></span>--}}
            {{--</span>--}}
            {{--</div>--}}
            {{--<div class='input-group date select_date4 datetimepicker1'>--}}
            {{--<input type='text' name="end_date" class="form-control"--}}
            {{--placeholder="{{__('maintenance::maintenance.report_end_date')}}"/>--}}
            {{--<span class="input-group-addon">--}}
            {{--<span class="glyphicon glyphicon-calendar"></span>--}}
            {{--</span>--}}
            {{--</div>--}}
            {{--</div>--}}
            {{--<br>--}}
            {{--<div class="form-group">--}}
            {{--<div class='col-sm-12'>--}}
            {{--<div class="form-group">--}}
            {{--<div class="checkbox checkbox-danger">--}}
            {{--<input type="checkbox" name="export_xls" value='true'>--}}
            {{--<label for="checkbox_1"><span class="fa fa-file-excel-o"> {{__('maintenance::maintenance.excel')}} </span></label>--}}
            {{--</div>--}}
            {{--</div>--}}
            {{--</div>--}}
            {{--</div>--}}
            {{--<br>--}}
            {{--<br><br>--}}
            {{--<!--------------------------------------------------------------------------------->--}}
            {{--<button--}}
            {{--class="btn btn-primary btn-lable-wrap left-label btn-icon-anim btn_create_new_request">--}}
            {{--<span class="btn-text"> تقرير صاحب العهدة</span>--}}
            {{--<span class="fa fa-file-text"></span>--}}

            {{--</button>--}}
            {{--</form>--}}
            {{--</div>--}}

            {{--</div>--}}
            {{--</div>--}}
            {{--</div>--}}
            {{--</div>--}}


            <div>
                {{--<div class="col-md-6">--}}
                {{--<div class="panel panel-default border-panel card-view">--}}
                {{--<div class="panel-heading">--}}
                {{--<div class="pull-left">--}}
                {{--<h6 class="panel-title txt-dark">الأصناف</h6>--}}
                {{--</div>--}}
                {{--<div class="pull-right">--}}
                {{--<a class="pull-left inline-block mr-15" data-toggle="" href="#"--}}
                {{--aria-expanded="true">--}}
                {{--<i class="zmdi zmdi-chevron-down"></i>--}}
                {{--<i class="zmdi zmdi-chevron-up"></i>--}}
                {{--</a>--}}
                {{--</div>--}}
                {{--<div class="clearfix">تقرير الأصناف بالاسعار و الكميات المختلفة</div>--}}
                {{--</div>--}}
                {{--<div class="panel-wrapper " id="">--}}
                {{--<div class="panel-body">--}}

                {{--<div align="center">--}}

                {{--<form class="form-inline" method="post" action="/maintenance/items_report">--}}
                {{--@csrf--}}

                {{--<select name="item" class="select2 form-control">--}}
                {{--<option value="">أختر صنف</option>--}}
                {{--@foreach($items as $item)--}}
                {{--<option value="{{$item->id}}">{{$item->item_description_ar}}</option>--}}
                {{--@endforeach--}}
                {{--</select><br><br>--}}


                {{--<select class="select2 form-control demoselect" id="demo3" name="type">--}}
                {{--<option value="">نــــوع التقرير</option>--}}
                {{--<option value="all"> {{__('maintenance::maintenance.all')}}</option>--}}
                {{--<option value="date"> {{__('maintenance::maintenance.specific_period')}}</option>--}}


                {{--</select><br><br>--}}

                {{--<!-----------------                  Pick date                   -------------->--}}

                {{--<div class="row ">--}}
                {{--<div class='input-group date select_date3 datetimepicker1'>--}}

                {{--<input type='text' name="start_date" class="form-control"--}}
                {{--placeholder="{{__('maintenance::maintenance.report_start_date')}}"/>--}}
                {{--<span class="input-group-addon">--}}
                {{--<span class="glyphicon glyphicon-calendar"></span>--}}
                {{--</span>--}}
                {{--</div>--}}
                {{--<div class='input-group date select_date3 datetimepicker1'>--}}
                {{--<input type='text' name="end_date" class="form-control"--}}
                {{--placeholder="{{__('maintenance::maintenance.report_end_date')}}"/>--}}
                {{--<span class="input-group-addon">--}}
                {{--<span class="glyphicon glyphicon-calendar"></span>--}}
                {{--</span>--}}
                {{--</div>--}}
                {{--</div>--}}

                {{--<br>--}}
                {{--<div class="form-group">--}}
                {{--<div class='col-sm-12'>--}}
                {{--<div class="form-group">--}}
                {{--<div class="checkbox checkbox-danger">--}}
                {{--<input type="checkbox" name="export_xls" value='true'>--}}
                {{--<label for="checkbox_1"><span class="fa fa-file-excel-o"> {{__('maintenance::maintenance.excel')}} </span></label>--}}
                {{--</div>--}}
                {{--</div>--}}
                {{--</div>--}}
                {{--</div>--}}
                {{--<br>--}}
                {{--<br><br>--}}
                {{--<!--------------------------------------------------------------------------------->--}}
                {{--<button--}}
                {{--class="btn btn-primary btn-lable-wrap left-label btn-icon-anim btn_create_new_request">--}}
                {{--<span class="btn-text">طلب تقرير أصناف المطبخ</span>--}}
                {{--<span class="fa fa-file-text"></span>--}}

                {{--</button>--}}
                {{--</form>--}}
                {{--</div>--}}

                {{--</div>--}}
                {{--</div>--}}
                {{--</div>--}}
                {{--</div>--}}







                {{--<div class="col-md-6">--}}
                {{--<div class="panel panel-default border-panel card-view">--}}
                {{--<div class="panel-heading">--}}
                {{--<div class="pull-left">--}}
                {{--<h6 class="panel-title txt-dark">المشـــتري</h6>--}}
                {{--</div>--}}
                {{--<div class="pull-right">--}}
                {{--<a class="pull-left inline-block mr-15" data-toggle="" href="#"--}}
                {{--aria-expanded="true">--}}
                {{--<i class="zmdi zmdi-chevron-down"></i>--}}
                {{--<i class="zmdi zmdi-chevron-up"></i>--}}
                {{--</a>--}}
                {{--</div>--}}
                {{--<div class="clearfix">تقرير المشـــتري</div>--}}
                {{--</div>--}}
                {{--<div class="panel-wrapper " id="">--}}
                {{--<div class="panel-body">--}}

                {{--<div align="center">--}}

                {{--<form class="form-inline" method="post" action="/maintenance/salesmen_report">--}}
                {{--@csrf--}}

                {{--<select name="salesmen" class="select2 form-control">--}}
                {{--<option value="">اختر مشتري</option>--}}
                {{--@foreach($salesmen as $man)--}}
                {{--<option value="{{$man->id}}">{{$man->name}}</option>--}}
                {{--@endforeach--}}
                {{--</select>--}}
                {{--<br><br>--}}
                {{--<select class="select2 form-control demoselect" id="demo7" name="type">--}}
                {{--<option value="">نــــوع التقرير</option>--}}
                {{--<option value="all"> {{__('maintenance::maintenance.all')}}</option>--}}
                {{--<option value="date"> {{__('maintenance::maintenance.specific_period')}}</option>--}}

                {{--</select><br><br>--}}

                {{--<!-----------------                  Pick date                   -------------->--}}
                {{--<div class="row">--}}
                {{--<div class='input-group date select_date7 datetimepicker1'>--}}
                {{--<input type='text' name="start_date" class="form-control"--}}
                {{--placeholder="{{__('maintenance::maintenance.report_start_date')}}"/>--}}
                {{--<span class="input-group-addon">--}}
                {{--<span class="glyphicon glyphicon-calendar"></span>--}}
                {{--</span>--}}
                {{--</div>--}}
                {{--<div class='input-group date select_date7 datetimepicker1'>--}}
                {{--<input type='text' name="end_date" class="form-control"--}}
                {{--placeholder="{{__('maintenance::maintenance.report_end_date')}}"/>--}}
                {{--<span class="input-group-addon">--}}
                {{--<span class="glyphicon glyphicon-calendar"></span>--}}
                {{--</span>--}}
                {{--</div>--}}
                {{--</div>--}}

                {{--<br>--}}
                {{--<div class="form-group">--}}
                {{--<div class='col-sm-12'>--}}
                {{--<div class="form-group">--}}
                {{--<div class="checkbox checkbox-danger">--}}
                {{--<input type="checkbox" name="export_xls" value='true'>--}}
                {{--<label for="checkbox_1"><span class="fa fa-file-excel-o"> {{__('maintenance::maintenance.excel')}} </span></label>--}}
                {{--</div>--}}
                {{--</div>--}}
                {{--</div>--}}
                {{--</div>--}}
                {{--<br>--}}
                {{--<br><br>--}}
                {{--<!--------------------------------------------------------------------------------->--}}
                {{--<button--}}
                {{--class="btn btn-primary btn-lable-wrap left-label btn-icon-anim btn_create_new_request">--}}
                {{--<span class="btn-text"> تقرير المشتري </span>--}}
                {{--<span class="fa fa-file-text"></span>--}}

                {{--</button>--}}
                {{--</form>--}}
                {{--</div>--}}

                {{--</div>--}}
                {{--</div>--}}
                {{--</div>--}}
                {{--</div>--}}

                {{--<div class="col-md-6">--}}
                {{--<div class="panel panel-default border-panel card-view">--}}
                {{--<div class="panel-heading">--}}
                {{--<div class="pull-left">--}}
                {{--<h6 class="panel-title txt-dark">الجــرد الفعلــي </h6>--}}
                {{--</div>--}}
                {{--<div class="pull-right">--}}
                {{--<a class="pull-left inline-block mr-15" data-toggle="" href="#"--}}
                {{--aria-expanded="true">--}}
                {{--<i class="zmdi zmdi-chevron-down"></i>--}}
                {{--<i class="zmdi zmdi-chevron-up"></i>--}}
                {{--</a>--}}
                {{--</div>--}}
                {{--<div class="clearfix">تقرير جرد الفعلي بالتاريخ</div>--}}
                {{--</div>--}}
                {{--<div class="panel-wrapper " id="">--}}
                {{--<div class="panel-body">--}}

                {{--<div align="center">--}}

                {{--<form class="form-inline" method="post" action="/maintenance/quantity_report">--}}
                {{--@csrf--}}
                {{--<br><br>--}}
                {{--<div class='input-group  col-md-6 datetimepickerDate'>--}}
                {{--<input type='text' name="reportDate" class="form-control"--}}
                {{--placeholder="تاريخ التقرير"/>--}}
                {{--<span class="input-group-addon">--}}
                {{--<span class="glyphicon glyphicon-calendar"></span>--}}
                {{--</span>--}}
                {{--</div>--}}

                {{--<br><br><br>--}}

                {{--<!-----------------                  Pick date                      -------------->--}}

                {{--<br>--}}
                {{--<div class="form-group">--}}
                {{--<div class='col-sm-12'>--}}
                {{--<div class="form-group">--}}
                {{--<div class="checkbox checkbox-danger">--}}
                {{--<input type="checkbox" name="export_xls" value='true'>--}}
                {{--<label for="export_xls"><span class="fa fa-file-excel-o"> {{__('maintenance::maintenance.excel')}} </span></label>--}}
                {{--</div>--}}
                {{--</div>--}}
                {{--</div>--}}
                {{--</div>--}}
                {{--<br>--}}
                {{--<br><br>--}}
                {{--<!--------------------------------------------------------------------------------->--}}
                {{--<button--}}
                {{--class="btn btn-primary btn-lable-wrap left-label btn-icon-anim btn_create_new_request">--}}
                {{--<span class="btn-text">تقرير المواد </span>--}}
                {{--<span class="fa fa-file-text"></span>--}}

                {{--</button>--}}
                {{--</form>--}}
                {{--</div>--}}

                {{--</div>--}}
                {{--</div>--}}
                {{--</div>--}}
                {{--</div>--}}

            </div>

        </div>
    </div>
@endsection


@section('addScripts')
    <script>
        $(document).ready(function(){
            $('a[data-toggle="tab"]').on('show.bs.tab', function(e) {
                localStorage.setItem('activeTab', $(e.target).attr('href'));
            });
            var activeTab = localStorage.getItem('activeTab');
            if(activeTab){
                $('#myTab a[href="' + activeTab + '"]').tab('show');
            }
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
