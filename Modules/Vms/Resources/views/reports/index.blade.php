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
            min-height: 400px;
            height: 400px;
        }
    </style>
@endsection

@section('pageContent')
    <div class="pills-struct vertical-pills mt-40 nav nav-tab " id="myTab">
        <ul role="tablist" @if(App::getLocale() == 'en') class="nav nav-pills ver-nav-pills  pull-left col-sm-2"
            @else class="nav nav-pills ver-nav-pills  pull-left col-sm-2" @endif  id="myTabs_10">
            <li class="active" role="presentation">
                <a aria-expanded="true" data-toggle="tab" role="tab" id="home_tab_10" href="#home_10">المدخلات اليوميه </a>
            </li>
            <li role="presentation" class="nav-item">
                <a data-toggle="tab" id="profile_tab_10" role="tab" href="#profile_10" aria-expanded="false">المخرجات اليوميه</a>
            </li>
            <li role="presentation" class="nav-item">
                <a data-toggle="tab" id="profile_tab_12" role="tab" href="#profile_12" aria-expanded="false"> أوامر العمل </a>
            </li>
            <li role="presentation" class="nav-item">
                <a data-toggle="tab" id="profile_tab_13" role="tab" href="#profile_13" aria-expanded="false"> خدمات الصيانه الخارجيه </a>
            </li>
            <li role="presentation" class="nav-item">
                <a data-toggle="tab" id="profile_tab_19" role="tab" href="#profile_19" aria-expanded="false">  الجرد الفعلى </a>
            </li>
            <li role="presentation" class="nav-item">
            <a data-toggle="tab" id="profile_tab_11" role="tab" href="#profile_11" aria-expanded="false">مصروفات المركبات </a>
            </li>
            {{--<li role="presentation" class="nav-item">--}}
            {{--<a data-toggle="tab" id="profile_tab_18" role="tab" href="#profile_18" aria-expanded="false">  الموردين </a>--}}
            {{--</li>--}}

            {{--<li role="presentation" class="nav-item">--}}
            {{--<a data-toggle="tab" id="profile_tab_14" role="tab" href="#profile_14" aria-expanded="false"> صاحب العهده </a>--}}
            {{--</li>--}}
            {{--<li role="presentation" class="nav-item">--}}
            {{--<a data-toggle="tab" id="profile_tab_15" role="tab" href="#profile_15" aria-expanded="false"> المحاسب </a>--}}
            {{--</li>--}}
            {{--<li role="presentation" class="nav-item">--}}
            {{--<a data-toggle="tab" id="profile_tab_16" role="tab" href="#profile_16" aria-expanded="false"> الأداره </a>--}}
            {{--</li>--}}
            {{--<li role="presentation" class="nav-item">--}}
            {{--<a data-toggle="tab" id="profile_tab_17" role="tab" href="#profile_17" aria-expanded="false"> المشترى </a>--}}
            {{--</li>--}}
        </ul>

        <div class="row">
            <div class="tab-content " id="myTabContent_10">

                <div id="home_10" class="tab-pane fade active in" role="tabpanel">
                    <div class="col-md-12">
                        <div class="panel panel-default border-panel card-view">
                            <div class="panel-heading">
                                <div class="pull-left">
                                    <h6 class="panel-title txt-dark">المدخلات اليومية </h6>
                                </div>
                                <div class="pull-right">
                                    <a class="pull-left inline-block mr-15">
                                        <i class="zmdi zmdi-chevron-down"></i>
                                        <i class="zmdi zmdi-chevron-up"></i>
                                    </a>
                                </div>
                                <div class="clearfix">المدخلات اليوميه</div>
                            </div>

                            <div class="panel-wrapper">
                                <div class="panel-body">
                                    <div align="center">
                                        <form class="form-inline" method="post" target="_blank" action="{{url('/vms')}}/entry_report">
                                            @csrf
                                            <select name="item" class="select2 form-control">
                                                <option value=""> كل الاصناف</option>
                                                @foreach($items as $item)
                                                    <option value="{{$item->id}}">{{$item->item_description_ar}}</option>
                                                @endforeach
                                            </select><br><br>


                                            <button class="btn btn-primary  btn-lable-wrap left-label btn-icon-anim btn_create_new_request">
                                                <span class="btn-text"> طلب تقريرالمدخلات اليوميه</span>
                                                <span class="fa fa-file-text"></span>
                                            </button>
                                            <br><br>
                                            <!-----------------                  Pick date                   -------------->
                                            <div class="row">
                                                <div class='col-sm-6'>
                                                    <div class="form-group">
                                                        <div class='input-group datetimepicker1'>
                                                            <input type='text' name="start_date" class="form-control"
                                                                   placeholder="تاريخ بداية التقرير" required/>
                                                            <span class="input-group-addon">
                                                              <span class="glyphicon glyphicon-calendar"></span>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class='col-sm-6'>
                                                    <div class="form-group">
                                                        <div class='input-group datetimepicker1'>
                                                            <input type='text' name="end_date" class="form-control"
                                                                   placeholder="تاريخ نهاية التقرير" required/>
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
                                                            <input type="checkbox" name="export_xls" id="checkbox_1" value='true'>
                                                            <label for="checkbox_1"><span class="fa fa-file-excel-o"> Excel </span></label>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="checkbox checkbox-danger">
                                                            <input type="checkbox" id="chck_total_entries"
                                                                   name="chck_total_entries" value="1">
                                                            <label for="chck_total_entries"> تقرير إجمالى </label>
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

                <div id="profile_10" class="tab-pane fade" role="tabpanel">
                    <div class="col-md-12">
                        <div class="panel panel-default border-panel card-view">
                            <div class="panel-heading">
                                <div class="pull-left">
                                    <h6 class="panel-title txt-dark">المخرجات اليوميه</h6>
                                </div>
                                <div class="pull-right">
                                    <a class="pull-left inline-block mr-15" aria-expanded="true">
                                        <i class="zmdi zmdi-chevron-down"></i>
                                        <i class="zmdi zmdi-chevron-up"></i>
                                    </a>
                                </div>
                                <div class="clearfix">المخرجات اليوميه</div>
                            </div>
                            <div class="panel-wrapper">
                                <div class="panel-body">
                                    <div align="center">
                                        <form class="form-inline" method="post" target="_blank" action="{{url('/vms')}}/issue_report">
                                            @csrf
                                            <select name="item" class="select2 form-control">
                                                <option value=""> كل الاصناف</option>
                                                @foreach($items as $item)
                                                    <option value="{{$item->id}}">{{$item->item_description_ar}}</option>
                                                @endforeach
                                            </select><br><br>
                                            <button
                                                    class="btn btn-primary btn-lable-wrap left-label btn-icon-anim btn_create_new_request">
                                                <span class="btn-text">طلب تقرير للمخرجات اليوميه</span>
                                                <span class="fa fa-file-text"></span>
                                            </button>
                                            <br><br>
                                            <!------------------------  Pick date   --------------------------->
                                            <div class="row">
                                                <div class='col-sm-6'>
                                                    <div class="form-group">
                                                        <div class='input-group  datetimepicker1'>
                                                            <input type='text' name="start_date" class="form-control"
                                                                   placeholder="تاريخ بداية التقرير"/>
                                                            <span class="input-group-addon">
                                                                <span class="glyphicon glyphicon-calendar"></span>
                                                         </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class='col-sm-6'>
                                                    <div class="form-group">
                                                        <div class='input-group  datetimepicker1'>
                                                            <input type='text' name="end_date" class="form-control" placeholder="تاريخ نهاية التقرير"/>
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
                                                            <input type="checkbox" name="export_xls" id="checkbox_2" value='true'>
                                                            <label for="checkbox_2"><span class="fa fa-file-excel-o"> Excel </span></label>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="checkbox checkbox-danger">
                                                            <input type="checkbox" id="chck_total_issues"
                                                                   name="chck_total_issues" value="1">
                                                            <label for="chck_total_issues"> تقرير إجمالى </label>
                                                        </div>
                                                    </div>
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

                <div id="profile_12" class="tab-pane fade" role="tabpanel">
                    <div class="col-md-12">
                        <div class="panel panel-default border-panel card-view">
                            <div class="panel-heading">
                                <div class="pull-left">
                                    <h6 class="panel-title txt-dark"> تقارير أوامر العمل </h6>
                                </div>
                                <div class="pull-right">
                                    <a class="pull-left inline-block mr-15"
                                       aria-expanded="true">
                                        <i class="zmdi zmdi-chevron-down"></i>
                                        <i class="zmdi zmdi-chevron-up"></i>
                                    </a>
                                </div>
                                <div class="clearfix">تقريرأوامر العمل </div>
                            </div>
                            <div class="panel-wrapper">
                                <div class="panel-body">

                                    <div align="center">

                                        <form class="form-inline" method="post" target="_blank" action="{{url('/vms')}}/job_order_report">
                                            @csrf

                                            <select name="vehicle" class="select2 form-control">
                                                <option value=""> كل المركبات </option>
                                                @foreach($vehicles as $vehicle)
                                                    <option value="{{$vehicle->id}}">{{$vehicle->vehicle_plate_char_en}}   {{$vehicle->vehicle_plate_no_en}} - {{$vehicle->vehicle_plate_char_ar}}   {{$vehicle->vehicle_plate_no_ar}}</option>
                                                @endforeach
                                            </select><br><br>

                                            <select class="select2 form-control demoselect" id="demo3" name="type">
                                                <option value="all"> الكـــــــل</option>
                                                <option value="date"> مــــدة محددة</option>
                                            </select><br><br>
                                            <!-----------------                  Pick date                   -------------->
                                            <div class="row ">
                                                <div class='input-group date select_date3 datetimepicker1'>
                                                    <input type='text' name="start_date" class="form-control" placeholder="تاريخ بداية التقرير"/>
                                                    <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span>
                                                    </span>
                                                </div>
                                                <div class='input-group date select_date3 datetimepicker1'>
                                                    <input type='text' name="end_date" class="form-control" placeholder="تاريخ نهاية التقرير"/>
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
                                                            <input type="checkbox" name="export_xls" id="checkbox_3" value='true'>
                                                            <label for="checkbox_3"><span class="fa fa-file-excel-o"> Excel </span></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <br>
                                            <br><br>
                                            <!--------------------------------------------------------------------------------->
                                            <button class="btn btn-primary btn-lable-wrap left-label btn-icon-anim btn_create_new_request">
                                                <span class="btn-text">طلب تقرير  </span>
                                                <span class="fa fa-file-text"></span>
                                            </button>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="profile_13" class="tab-pane fade" role="tabpanel">
                    <div class="col-md-12">
                        <div class="panel panel-default border-panel card-view">
                            <div class="panel-heading">
                                <div class="pull-left">
                                    <h6 class="panel-title txt-dark">خدمات الصيانه الخارجيه</h6>
                                </div>
                                <div class="pull-right">
                                    <a class="pull-left inline-block mr-15"
                                       aria-expanded="true">
                                        <i class="zmdi zmdi-chevron-down"></i>
                                        <i class="zmdi zmdi-chevron-up"></i>
                                    </a>
                                </div>
                                <div class="clearfix">تقرير خدمات الصيانه الخارجيه</div>
                            </div>
                            <div class="panel-wrapper">
                                <div class="panel-body">

                                    <div align="center">

                                        <form class="form-inline" method="post" target="_blank" action="{{url('/vms')}}/maintenance-services_report">
                                            @csrf
                                            <select name="vehicle" class="select2 form-control">
                                                <option value=""> كل المركبات </option>
                                                @foreach($vehicles as $vehicle)
                                                    <option value="{{$vehicle->id}}">{{$vehicle->vehicle_plate_char_en}}   {{$vehicle->vehicle_plate_no_en}} - {{$vehicle->vehicle_plate_char_ar}}   {{$vehicle->vehicle_plate_no_ar}}</option>
                                                @endforeach
                                            </select><br><br>
                                            <select class="select2 form-control demoselect" id="demo3" name="type">
                                                <option value="all"> الكـــــــل</option>
                                                <option value="date"> مــــدة محددة</option>
                                            </select><br><br>
                                            <!-----------------                  Pick date                   -------------->
                                            <div class="row ">
                                                <div class='input-group date select_date3 datetimepicker1'>
                                                    <input type='text' name="start_date" class="form-control" placeholder="تاريخ بداية التقرير"/>
                                                    <span class="input-group-addon">
                                                        <span class="glyphicon glyphicon-calendar"></span>
                                                    </span>
                                                </div>
                                                <div class='input-group date select_date3 datetimepicker1'>
                                                    <input type='text' name="end_date" class="form-control" placeholder="تاريخ نهاية التقرير"/>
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
                                                            <label for="checkbox_1"><span class="fa fa-file-excel-o"> Excel </span></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <br>
                                            <br><br>
                                            <!--------------------------------------------------------------------------------->
                                            <button class="btn btn-primary btn-lable-wrap left-label btn-icon-anim btn_create_new_request">
                                                <span class="btn-text">طلب تقرير  خدمات الصيانه الخارجيه</span>
                                                <span class="fa fa-file-text"></span>
                                            </button>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div id="profile_11" class="tab-pane fade" role="tabpanel">
                    <div class="col-md-12">
                        <div class="panel panel-default border-panel card-view">
                            <div class="panel-heading">
                                <div class="pull-left">
                                    <h6 class="panel-title txt-dark">طلب تقرير مصروفات المركبات   </h6>
                                </div>
                                <div class="pull-right">
                                    <a class="pull-left inline-block mr-15"
                                       aria-expanded="true">
                                        <i class="zmdi zmdi-chevron-down"></i>
                                        <i class="zmdi zmdi-chevron-up"></i>
                                    </a>
                                </div>
                                <div class="clearfix">طلب تقرير مصروفات المركبات  </div>
                            </div>

                            <div class="panel-wrapper">
                                <div class="panel-body">

                                    <div align="center">

                                        <form class="form-inline" method="post"
                                              target="_blank" action="{{url('/vms')}}/vehicle_expenses_report">
                                            @csrf
                                            <select name="vehicle" class="select2 form-control">
                                                <option value=""> كل المركبات </option>
                                                @foreach($vehicles as $vehicle)
                                                    <option value="{{$vehicle->id}}">{{$vehicle->vehicle_plate_char_en}}   {{$vehicle->vehicle_plate_no_en}} - {{$vehicle->vehicle_plate_char_ar}}   {{$vehicle->vehicle_plate_no_ar}}</option>
                                                @endforeach
                                            </select><br><br>
                                            <select class="select2 form-control demoselect" id="demo1" name="type">
                                                <option value="all"> الكـــــــل</option>
                                                <option value="date"> مــــدة محددة</option>
                                            </select><br><br>
                                            <!-----------------                  Pick date                   -------------->
                                            <div class="row ">
                                                <div class='input-group date select_date1 datetimepicker1'>
                                                    <input type='text' name="start_date" class="form-control" placeholder="تاريخ بداية التقرير"/>
                                                    <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                                                </div>

                                                <div class='input-group date select_date1 datetimepicker1'>
                                                    <input type='text' name="end_date" class="form-control" placeholder="تاريخ نهاية التقرير"/>
                                                    <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                                                </div>
                                            </div>

                                            <br>
                                            <div class="form-group">
                                                <div class='col-sm-12'>
                                                    <div class="form-group">
                                                        <div class="checkbox checkbox-danger">
                                                            <input type="checkbox" name="export_xls" value='true'>
                                                            <label for="checkbox_1"><span class="fa fa-file-excel-o"> Excel </span></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <br>
                                            <br><br>
                                            <!--------------------------------------------------------------------------------->

                                            <button
                                                    class="btn btn-primary btn-lable-wrap left-label btn-icon-anim btn_create_new_request">
                                                <span class="btn-text">طلب تقرير مصروفات المركبات  </span>
                                                <span class="fa fa-file-text"></span>

                                            </button>

                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="profile_18" class="tab-pane fade" role="tabpanel">
                    {{--<div class="col-md-12">--}}
                    {{--<div class="panel panel-default border-panel card-view">--}}
                    {{--<div class="panel-heading">--}}
                    {{--<div class="pull-left">--}}
                    {{--<h6 class="panel-title txt-dark">المــــوردين</h6>--}}
                    {{--</div>--}}
                    {{--<div class="pull-right">--}}
                    {{--<a class="pull-left inline-block mr-15"--}}
                    {{--aria-expanded="true">--}}
                    {{--<i class="zmdi zmdi-chevron-down"></i>--}}
                    {{--<i class="zmdi zmdi-chevron-up"></i>--}}
                    {{--</a>--}}
                    {{--</div>--}}
                    {{--<div class="clearfix">طلب تقرير الموردين</div>--}}
                    {{--</div>--}}
                    {{--<div class="panel-wrapper">--}}
                    {{--<div class="panel-body">--}}

                    {{--<div align="center">--}}

                    {{--<form class="form-inline" method="post"--}}
                    {{--action="{{url('/vms')}}/supplier_report">--}}
                    {{--@csrf--}}
                    {{--<select name="supplier" class="select2 form-control">--}}
                    {{--<option value="">أسماء الموردين</option>--}}
                    {{--@foreach($suppliers as $supplier)--}}

                    {{--<option value="{{$supplier->id}}">{{$supplier->supplier_name_ar}}</option>--}}

                    {{--@endforeach--}}
                    {{--</select><br><br>--}}

                    {{--<select class="select2 form-control demoselect" id="demo2" name="type">--}}
                    {{--<option value="all"> الكـــــــل</option>--}}
                    {{--<option value="date"> مــــدة محددة</option>--}}


                    {{--</select><br><br>--}}

                    {{--<!-----------------                  Pick date                   -------------->--}}
                    {{--<div class="row ">--}}
                    {{--<div class='input-group date select_date2 datetimepicker1'>--}}
                    {{--<input type='text' name="start_date" class="form-control"--}}
                    {{--placeholder="تاريخ بداية التقرير"/>--}}
                    {{--<span class="input-group-addon">--}}
                    {{--<span class="glyphicon glyphicon-calendar"></span>--}}
                    {{--</span>--}}
                    {{--</div>--}}

                    {{--<div class='input-group date select_date2 datetimepicker1'>--}}
                    {{--<input type='text' name="end_date" class="form-control"--}}
                    {{--placeholder="تاريخ نهاية التقرير"/>--}}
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
                    {{--<label for="checkbox_1"><span--}}
                    {{--class="fa fa-file-excel-o"> Excel </span></label>--}}
                    {{--</div>--}}
                    {{--</div>--}}
                    {{--</div>--}}
                    {{--</div>--}}
                    {{--<br>--}}
                    {{--<br><br>--}}

                    {{--<button--}}
                    {{--class="btn btn-primary btn-lable-wrap left-label btn-icon-anim btn_create_new_request">--}}
                    {{--<span class="btn-text"> تقرير الموردين </span>--}}
                    {{--<span class="fa fa-file-text"></span>--}}

                    {{--</button>--}}

                    {{--</form>--}}
                    {{--</div>--}}

                    {{--</div>--}}
                    {{--</div>--}}
                    {{--</div>--}}
                    {{--</div>--}}
                </div>

                <div id="profile_14" class="tab-pane fade" role="tabpanel">
                    {{--<div class="col-md-12">--}}
                        {{--<div class="panel panel-default border-panel card-view">--}}
                            {{--<div class="panel-heading">--}}
                                {{--<div class="pull-left">--}}
                                    {{--<h6 class="panel-title txt-dark">صاحـب العـهـدة</h6>--}}
                                {{--</div>--}}
                                {{--<div class="pull-right">--}}
                                    {{--<a class="pull-left inline-block mr-15"--}}
                                       {{--aria-expanded="true">--}}
                                        {{--<i class="zmdi zmdi-chevron-down"></i>--}}
                                        {{--<i class="zmdi zmdi-chevron-up"></i>--}}
                                    {{--</a>--}}
                                {{--</div>--}}
                                {{--<div class="clearfix">تقرير أمناء العهدة</div>--}}
                            {{--</div>--}}
                            {{--<div class="panel-wrapper">--}}
                                {{--<div class="panel-body">--}}

                                    {{--<div align="center">--}}

                                        {{--<form class="form-inline" method="post"--}}
                                              {{--action="{{url('/kitcheninventory')}}/keeper_report">--}}
                                            {{--@csrf--}}

                                            {{--<select name="keeper" class="select2 form-control">--}}
                                                {{--<option value="">أمين العهدة</option>--}}
                                                {{--@foreach($keepers as $keeper)--}}
                                                    {{--<option value="{{$keeper->id}}">{{$keeper->name}}</option>--}}
                                                {{--@endforeach--}}
                                            {{--</select><br><br>--}}

                                            {{--<select class="select2 form-control demoselect" id="demo4" name="type">--}}
                                                {{--<option value="">نــــوع التقرير</option>--}}
                                                {{--<option value="all"> الكـــــــل</option>--}}
                                                {{--<option value="date"> مــــدة محددة</option>--}}


                                            {{--</select><br><br>--}}

                                            {{--<!-----------------                  Pick date                   -------------->--}}
                                            {{--<div class="row ">--}}
                                                {{--<div class='input-group date select_date4 datetimepicker1'>--}}

                                                    {{--<input type='text' name="start_date" class="form-control"--}}
                                                           {{--placeholder="تاريخ بداية التقرير"/>--}}
                                                    {{--<span class="input-group-addon">--}}
                {{--<span class="glyphicon glyphicon-calendar"></span>--}}
                {{--</span>--}}
                                                {{--</div>--}}
                                                {{--<div class='input-group date select_date4 datetimepicker1'>--}}
                                                    {{--<input type='text' name="end_date" class="form-control"--}}
                                                           {{--placeholder="تاريخ نهاية التقرير"/>--}}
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
                                                            {{--<label for="checkbox_1"><span--}}
                                                                        {{--class="fa fa-file-excel-o"> Excel </span></label>--}}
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
                </div>

                <div id="profile_15" class="tab-pane fade" role="tabpanel">
                    {{--<div class="col-md-12">--}}
                        {{--<div class="panel panel-default border-panel card-view">--}}
                            {{--<div class="panel-heading">--}}
                                {{--<div class="pull-left">--}}
                                    {{--<h6 class="panel-title txt-dark">المحاســــب</h6>--}}
                                {{--</div>--}}
                                {{--<div class="pull-right">--}}
                                    {{--<a class="pull-left inline-block mr-15"--}}
                                       {{--aria-expanded="true">--}}
                                        {{--<i class="zmdi zmdi-chevron-down"></i>--}}
                                        {{--<i class="zmdi zmdi-chevron-up"></i>--}}
                                    {{--</a>--}}
                                {{--</div>--}}
                                {{--<div class="clearfix">تقرير المحاسب الموافق على الفاتورة</div>--}}
                            {{--</div>--}}
                            {{--<div class="panel-wrapper">--}}
                                {{--<div class="panel-body">--}}

                                    {{--<div align="center">--}}

                                        {{--<form class="form-inline" method="post"--}}
                                              {{--action="{{url('/kitcheninventory')}}/accounting_report">--}}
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
                                                {{--<option value="all"> الكـــــــل</option>--}}
                                                {{--<option value="date"> مــــدة محددة</option>--}}


                                            {{--</select><br><br>--}}

                                            {{--<!-----------------                  Pick date                   -------------->--}}

                                            {{--<div class="row ">--}}
                                                {{--<div class='input-group date select_date5 datetimepicker1'>--}}

                                                    {{--<input type='text' name="start_date" class="form-control"--}}
                                                           {{--placeholder="تاريخ بداية التقرير"/>--}}
                                                    {{--<span class="input-group-addon">--}}
                {{--<span class="glyphicon glyphicon-calendar"></span>--}}
                {{--</span>--}}
                                                {{--</div>--}}
                                                {{--<div class='input-group date select_date5 datetimepicker1'>--}}
                                                    {{--<input type='text' name="end_date" class="form-control"--}}
                                                           {{--placeholder="تاريخ نهاية التقرير"/>--}}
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
                                                            {{--<label for="checkbox_1"><span--}}
                                                                        {{--class="fa fa-file-excel-o"> Excel </span></label>--}}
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

                <div id="profile_16" class="tab-pane fade" role="tabpanel">
                    {{--<div class="col-md-12">--}}
                        {{--<div class="panel panel-default border-panel card-view">--}}
                            {{--<div class="panel-heading">--}}
                                {{--<div class="pull-left">--}}
                                    {{--<h6 class="panel-title txt-dark">الأدارة</h6>--}}
                                {{--</div>--}}
                                {{--<div class="pull-right">--}}
                                    {{--<a class="pull-left inline-block mr-15"--}}
                                       {{--aria-expanded="true">--}}
                                        {{--<i class="zmdi zmdi-chevron-down"></i>--}}
                                        {{--<i class="zmdi zmdi-chevron-up"></i>--}}
                                    {{--</a>--}}
                                {{--</div>--}}
                                {{--<div class="clearfix">تقرير المدير الموافق على الفاتورة</div>--}}
                            {{--</div>--}}
                            {{--<div class="panel-wrapper">--}}
                                {{--<div class="panel-body">--}}

                                    {{--<div align="center">--}}

                                        {{--<form class="form-inline" method="post"--}}
                                              {{--action="{{url('/kitcheninventory')}}/finantial_report">--}}
                                            {{--@csrf--}}

                                            {{--<select name="finance" class="select2 form-control">--}}
                                                {{--<option value="">مدير الماليه</option>--}}

                                                {{--@foreach($finances as $finance)--}}
                                                    {{--<option value="{{$finance->id}}">{{$finance->name}}</option>--}}
                                                {{--@endforeach--}}
                                            {{--</select>--}}
                                            {{--<br><br>--}}

                                            {{--<select class="select2 form-control demoselect" id="demo6" name="type">--}}

                                                {{--<option value="">نــــوع التقرير</option>--}}
                                                {{--<option value="all"> الكـــــــل</option>--}}
                                                {{--<option value="date"> مــــدة محددة</option>--}}

                                            {{--</select><br><br>--}}

                                            {{--<!-----------------                  Pick date                      -------------->--}}

                                            {{--<div class="row ">--}}
                                                {{--<div class='input-group date select_date6 datetimepicker1'>--}}

                                                    {{--<input type='text' name="start_date" class="form-control"--}}
                                                           {{--placeholder="تاريخ بداية التقرير"/>--}}
                                                    {{--<span class="input-group-addon">--}}
                {{--<span class="glyphicon glyphicon-calendar"></span>--}}
                {{--</span>--}}
                                                {{--</div>--}}
                                                {{--<div class='input-group date select_date6 datetimepicker1'>--}}
                                                    {{--<input type='text' name="end_date" class="form-control"--}}
                                                           {{--placeholder="تاريخ نهاية التقرير"/>--}}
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
                                                            {{--<label for="checkbox_1"><span--}}
                                                                        {{--class="fa fa-file-excel-o"> Excel </span></label>--}}
                                                        {{--</div>--}}
                                                    {{--</div>--}}
                                                {{--</div>--}}
                                            {{--</div>--}}
                                            {{--<br>--}}
                                            {{--<br><br>--}}
                                            {{--<!--------------------------------------------------------------------------------->--}}
                                            {{--<button--}}
                                                    {{--class="btn btn-primary btn-lable-wrap left-label btn-icon-anim btn_create_new_request">--}}
                                                {{--<span class="btn-text">تقرير الأدارة </span>--}}
                                                {{--<span class="fa fa-file-text"></span>--}}

                                            {{--</button>--}}
                                        {{--</form>--}}
                                    {{--</div>--}}

                                {{--</div>--}}
                            {{--</div>--}}
                        {{--</div>--}}
                    {{--</div>--}}
                </div>

                <div id="profile_17" class="tab-pane fade" role="tabpanel">
                    {{--<div class="col-md-12">--}}
                        {{--<div class="panel panel-default border-panel card-view">--}}
                            {{--<div class="panel-heading">--}}
                                {{--<div class="pull-left">--}}
                                    {{--<h6 class="panel-title txt-dark">المشـــتري</h6>--}}
                                {{--</div>--}}
                                {{--<div class="pull-right">--}}
                                    {{--<a class="pull-left inline-block mr-15"--}}
                                       {{--aria-expanded="true">--}}
                                        {{--<i class="zmdi zmdi-chevron-down"></i>--}}
                                        {{--<i class="zmdi zmdi-chevron-up"></i>--}}
                                    {{--</a>--}}
                                {{--</div>--}}
                                {{--<div class="clearfix">تقرير المشـــتري</div>--}}
                            {{--</div>--}}
                            {{--<div class="panel-wrapper">--}}
                                {{--<div class="panel-body">--}}

                                    {{--<div align="center">--}}

                                        {{--<form class="form-inline" method="post"--}}
                                              {{--action="{{url('/kitcheninventory')}}/salesmen_report">--}}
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
                                                {{--<option value="all"> الكـــــــل</option>--}}
                                                {{--<option value="date"> مــــدة محددة</option>--}}

                                            {{--</select><br><br>--}}

                                            {{--<!-----------------                  Pick date                   -------------->--}}
                                            {{--<div class="row">--}}
                                                {{--<div class='input-group date select_date7 datetimepicker1'>--}}
                                                    {{--<input type='text' name="start_date" class="form-control"--}}
                                                           {{--placeholder="تاريخ بداية التقرير"/>--}}
                                                    {{--<span class="input-group-addon">--}}
                {{--<span class="glyphicon glyphicon-calendar"></span>--}}
                {{--</span>--}}
                                                {{--</div>--}}
                                                {{--<div class='input-group date select_date7 datetimepicker1'>--}}
                                                    {{--<input type='text' name="end_date" class="form-control"--}}
                                                           {{--placeholder="تاريخ نهاية التقرير"/>--}}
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
                                                            {{--<label for="checkbox_1"><span--}}
                                                                        {{--class="fa fa-file-excel-o"> Excel </span></label>--}}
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
                </div>



                <div id="profile_19" class="tab-pane fade" role="tabpanel">
                    <div class="col-md-12">
                        <div class="panel panel-default border-panel card-view">
                            <div class="panel-heading">
                                <div class="pull-left"><h6 class="panel-title txt-dark">الجــرد الفعلــي </h6></div>
                                <div class="pull-right">
                                    <a class="pull-left inline-block mr-15" aria-expanded="true"><i class="zmdi zmdi-chevron-down"></i><i class="zmdi zmdi-chevron-up"></i></a>
                                </div>
                                <div class="clearfix">تقرير جرد الفعلي بالتاريخ</div>
                            </div>
                            <div class="panel-wrapper">
                                <div class="panel-body">
                                    <div align="center">
                                        <form class="form-inline" method="post" target="_blank" action="{{url('/vms')}}/quantity_report">
                                            @csrf
                                            <br><br>
                                            <div class='input-group  col-md-6 datetimepickerDate'>
                                                <input type='text' name="reportDate" class="form-control" placeholder="تاريخ التقرير"/>
                                                <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                                            </div>
                                            <br><br><br>
                                            <!-----------------                  Pick date                      -------------->
                                            <br>
                                            <div class="form-group">
                                                <div class='col-sm-12'>
                                                    <div class="form-group">
                                                        <div class="checkbox checkbox-danger"><input type="checkbox" name="export_xls" value='true'>
                                                            <label for="export_xls"><span class="fa fa-file-excel-o"> Excel </span></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <br>
                                            <br><br>
                                            <!--------------------------------------------------------------------------------->
                                            <button
                                                    class="btn btn-primary btn-lable-wrap left-label btn-icon-anim btn_create_new_request">
                                                <span class="btn-text">تقرير المواد </span>
                                                <span class="fa fa-file-text"></span>

                                            </button>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div> {{-- End content div of tab --}}
    </div> {{-- End Div Of Tab ---}}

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
