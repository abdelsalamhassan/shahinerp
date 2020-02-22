@extends('layouts.main')

@section('addStyles')
{{--<link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>--}}
<style>
button.btn_create_new_request span i {
    color: #ffffff;
}

button.btn_create_new_request:hover>span i {
    color: #d2252b;
}
</style>
@endsection

@section('pageContent')



<div class="row">
    <div class="col-md-6">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">المدخلات اليومية </h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15 collapsed" data-toggle="collapse" href="#collapse_1"
                        aria-expanded="false">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix">المدخلات اليوميه</div>
            </div>

            <div class="panel-wrapper collapse in" id="collapse_1">
                <div class="panel-body">

                    <div align="center">

                        <form class="form-inline" method="post" action="/kitcheninventory/entry_report">
                            @csrf

                            <button 
                                class="btn btn-primary  btn-lable-wrap left-label btn-icon-anim btn_create_new_request">
                                <span class="btn-text"> طلب تقرير لمدخلات المطبخ اليوميه</span>
                                <span class="fa fa-file-text"></span>
                            </button><br><br>
                            <!-----------------                  Pick date                   -------------->
                            <div class="row">
                                <div class='col-sm-6'>
                                    <div class="form-group">
                                        <div class='input-group date datetimepicker1 ' >
                                            <input type='text' name="start_date" class="form-control" placeholder="تاريخ بداية التقرير" required/>
                                            <span class="input-group-addon">
                                                <span class="glyphicon glyphicon-calendar"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class='col-sm-6'>
                                    <div class="form-group">
                                        <div class='input-group date datetimepicker1' >
                                            <input type='text' name="end_date" class="form-control" placeholder="تاريخ نهاية التقرير" required/>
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
                                            <input id="checkbox_1" type="checkbox" name="export_xls" value='true'>
                                            <label for="checkbox_1"><span class="fa fa-file-excel-o"> Excel </span></label>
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
    <div class="col-md-6">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">المخرجات اليوميه</h6>
                </div>

                <div class="pull-right">
                    <a class="pull-left inline-block mr-15 collapsed" data-toggle="collapse" href="#collapse_2"
                        aria-expanded="false">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix">المخرجات اليوميه</div>
            </div>

            <div class="panel-wrapper collapse in" id="collapse_2">
                <div class="panel-body">

                    <div align="center">

                        <form class="form-inline" method="post" action="/kitcheninventory/issue_report">
                            @csrf
                            <button 
                                class="btn btn-primary btn-lable-wrap left-label btn-icon-anim btn_create_new_request">
                                <span class="btn-text">طلب تقرير للمخرجات اليوميه</span>
                                <span class="fa fa-file-text"></span>
                            </button><br><br>
                            <!------------------------  Pick date   --------------------------->
                            
                            <div class="row">
                                <div class='col-sm-6'>
                                    <div class="form-group">
                                        <div class='input-group date datetimepicker2' id=''>
                                            <input type='text' name="start_date" class="form-control" placeholder="تاريخ بداية التقرير" />
                                            <span class="input-group-addon">
                                                <span class="glyphicon glyphicon-calendar"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class='col-sm-6'>
                                    <div class="form-group">
                                        <div class='input-group date datetimepicker2' id=''>
                                            <input type='text' name="end_date" class="form-control" placeholder="تاريخ نهاية التقرير" />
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
                                            <input id="checkbox_1" type="checkbox" name="export_xls" value='true'>
                                            <label for="checkbox_1"><span class="fa fa-file-excel-o"> Excel </span></label>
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

<div class="row">
    <div class="col-md-6">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">أمين المستودع</h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_3"
                        aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix">طلب تقرير أمين ادخال المواد للمستودع</div>
            </div>

            <div class="panel-wrapper collapse in" id="collapse_3">
                <div class="panel-body">

                    <div align="center">

                        <form class="form-inline" method="post" action="/kitcheninventory/store_report">
                            @csrf

                            <select name="store" id="" class="select2 form-control">
                                <option value="">أمين المستودع</option>
                                @foreach($stores as $store)
                                <option value="{{$store->id}}">{{$store->name}}</option>
                                @endforeach
                            </select>
                            <br><br>
                            <select class="select2 form-control" id="demo1" name="type">
                                <option value="">نــــوع التقرير</option>
                                <option value="all"> الكـــــــل </option>
                                <option value="date"> مــــدة محددة</option>


                            </select><br><br>

                            <!-----------------                  Pick date                   -------------->
                            <div class="row ">
                                <div class='input-group date select_date1'>

                                    <input type='text' name="start_date" class="form-control"
                                        placeholder="تاريخ بداية التقرير" />
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                </div>
                                <div class='input-group date select_date1'>
                                    <input type='text' name="end_date" class="form-control"
                                        placeholder="تاريخ نهاية التقرير" />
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
                                            <input id="checkbox_1" type="checkbox" name="export_xls" value='true'>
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
                                <span class="btn-text">طلب تقرير أمين المستودع</span>
                                <span class="fa fa-file-text"></span>
                               
                            </button>

                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">المــــوردين</h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_4"
                        aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix">طلب تقرير الموردين</div>
            </div>
            <div class="panel-wrapper collapse in" id="collapse_4">
                <div class="panel-body">

                    <div align="center">

                        <form class="form-inline" method="post" action="/kitcheninventory/supplier_report">
                            @csrf
                            <select name="supplier" id="" class="select2 form-control">
                            <option value="">أسماء الموردين</option>
                                @foreach($suppliers as $supplier)
                               
                                <option value="{{$supplier->id}}">{{$supplier->supplier_name_ar}}</option>
                                
                                @endforeach
                            </select><br><br>

                            <select class="select2 form-control" id="demo2" name="type">

                                <option value="">نــــوع التقرير</option>
                                <option value="all"> الكـــــــل </option>
                                <option value="date"> مــــدة محددة</option>


                            </select><br><br>

                            <!-----------------                  Pick date                   -------------->
                            <div class="row ">
                                <div class='input-group date select_date2'>

                                    <input type='text' name="start_date" class="form-control"
                                        placeholder="تاريخ بداية التقرير" />
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                </div>
                                <div class='input-group date select_date2'>
                                    <input type='text' name="end_date" class="form-control"
                                        placeholder="تاريخ نهاية التقرير" />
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
                                            <input id="checkbox_1" type="checkbox" name="export_xls" value='true'>
                                            <label for="checkbox_1"><span class="fa fa-file-excel-o"> Excel </span></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <br><br>

                            <button
                                class="btn btn-primary btn-lable-wrap left-label btn-icon-anim btn_create_new_request">
                                <span class="btn-text"> تقرير الموردين </span>
                                <span class="fa fa-file-text"></span>
                               
                            </button>

                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">الأصناف</h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_5"
                        aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix">تقرير الأصناف بالاسعار و الكميات المختلفة</div>
            </div>
            <div class="panel-wrapper collapse in" id="collapse_5">
                <div class="panel-body">

                    <div align="center">

                        <form class="form-inline" method="post" action="/kitcheninventory/items_report">
                            @csrf

                            <select name="item" id="" class="select2 form-control">
                                <option value="">أختر صنف</option>
                                @foreach($items as $item)
                                <option value="{{$item->id}}">{{$item->item_description_ar}}</option>
                                @endforeach
                            </select><br><br>


                            <select class="select2 form-control" id="demo3" name="type">
                                <option value="">نــــوع التقرير</option>
                                <option value="all"> الكـــــــل </option>
                                <option value="date"> مــــدة محددة</option>


                            </select><br><br>

                            <!-----------------                  Pick date                   -------------->

                            <div class="row ">
                                <div class='input-group date select_date3'>

                                    <input type='text' name="start_date" class="form-control"
                                        placeholder="تاريخ بداية التقرير" />
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                </div>
                                <div class='input-group date select_date3'>
                                    <input type='text' name="end_date" class="form-control"
                                        placeholder="تاريخ نهاية التقرير" />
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
                                            <input id="checkbox_1" type="checkbox" name="export_xls" value='true'>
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
                                <span class="btn-text">طلب تقرير أصناف المطبخ</span>
                                <span class="fa fa-file-text"></span>
                               
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">صاحـب العـهـدة</h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_6"
                        aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix">تقرير أمناء العهدة</div>
            </div>
            <div class="panel-wrapper collapse in" id="collapse_6">
                <div class="panel-body">

                    <div align="center">

                        <form class="form-inline" method="post" action="/kitcheninventory/keeper_report">
                            @csrf

                            <select name="keeper" id="" class="select2 form-control">
                                <option value="">أمين العهدة</option>
                                @foreach($keepers as $keeper)
                                <option value="{{$keeper->id}}">{{$keeper->name}}</option>
                                @endforeach
                            </select><br><br>

                            <select class="select2 form-control" id="demo4" name="type">
                                <option value="">نــــوع التقرير</option>
                                <option value="all"> الكـــــــل </option>
                                <option value="date"> مــــدة محددة</option>


                            </select><br><br>

                            <!-----------------                  Pick date                   -------------->
                            <div class="row ">
                                <div class='input-group date select_date4'>

                                    <input type='text' name="start_date" class="form-control"
                                        placeholder="تاريخ بداية التقرير" />
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                </div>
                                <div class='input-group date select_date4'>
                                    <input type='text' name="end_date" class="form-control"
                                        placeholder="تاريخ نهاية التقرير" />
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
                                            <input id="checkbox_1" type="checkbox" name="export_xls" value='true'>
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
                                <span class="btn-text"> تقرير صاحب العهدة</span>
                                <span class="fa fa-file-text"></span>
                              
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">المحاســــب</h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_7"
                        aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix">تقرير المحاسب الموافق على الفاتورة</div>
            </div>
            <div class="panel-wrapper collapse in" id="collapse_7">
                <div class="panel-body">

                    <div align="center">

                        <form class="form-inline" method="post" action="/kitcheninventory/accounting_report">
                            @csrf

                            <select name="accountant" id="" class="select2 form-control">
                                <option value="">المحاسبين</option>
                                @foreach($accountings as $accounting)
                                <option value="{{$accounting->id}}">{{$accounting->name}}</option>
                                @endforeach
                            </select>
                            <br><br>
                            <select class="select2 form-control" id="demo5" name="type">
                                <option value="">نــــوع التقرير</option>
                                <option value="all"> الكـــــــل </option>
                                <option value="date"> مــــدة محددة</option>


                            </select><br><br>

                            <!-----------------                  Pick date                   -------------->

                            <div class="row ">
                                <div class='input-group date select_date5'>

                                    <input type='text' name="start_date" class="form-control"
                                        placeholder="تاريخ بداية التقرير" />
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                </div>
                                <div class='input-group date select_date5'>
                                    <input type='text' name="end_date" class="form-control"
                                        placeholder="تاريخ نهاية التقرير" />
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
                                            <input id="checkbox_1" type="checkbox" name="export_xls" value='true'>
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
                                <span class="btn-text"> تقرير المحاسب </span>
                                <span class="fa fa-file-text"></span>
                               
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">الأدارة</h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_8"
                        aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix">تقرير المدير الموافق على الفاتورة</div>
            </div>
            <div class="panel-wrapper collapse in" id="collapse_8">
                <div class="panel-body">

                    <div align="center">

                        <form class="form-inline" method="post" action="/kitcheninventory/finantial_report">
                            @csrf

                            <select name="finance" id="" class="select2 form-control">
                                <option value="">مدير الماليه</option>

                                @foreach($finances as $finance)
                                <option value="{{$finance->id}}">{{$finance->name}}</option>
                                <!-- <option value="1">finanace</option> -->
                                @endforeach
                            </select>
                            <br><br>

                            <select class="select2 form-control" id="demo6" name="type">

                                <option value="">نــــوع التقرير</option>
                                <option value="all"> الكـــــــل </option>
                                <option value="date"> مــــدة محددة</option>

                            </select><br><br>

                            <!-----------------                  Pick date                      -------------->

                            <div class="row ">
                                <div class='input-group date select_date6'>

                                    <input type='text' name="start_date" class="form-control"
                                        placeholder="تاريخ بداية التقرير" />
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                </div>
                                <div class='input-group date select_date6'>
                                    <input type='text' name="end_date" class="form-control"
                                        placeholder="تاريخ نهاية التقرير" />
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
                                            <input id="checkbox_1" type="checkbox" name="export_xls" value='true'>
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
                                <span class="btn-text">تقرير الأدارة </span>
                                <span class="fa fa-file-text"></span>
                               
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>


@endsection


@section('addScripts')

<script>
$(document).ready(function() {

    $('input.txt_date_input').datetimepicker({
        format: 'YYYY-MM-DD'
    });

    $('a.btn_canthel_auth').click(function(e) {
        e.preventDefault();
        var href = $(this).attr('href');
        swal({
            title: "هل تريد حقا إلغاء التفويض ؟",
            text: "سيتم تحويل حالة التفويض إلى لاغى",
            type: "warning",
            showCancelButton: true,
            dangerMode: true,
            confirmButtonText: "موافقة",
            confirmButtonColor: "red",
            cancelButtonText: "إلغاء",
            closeOnConfirm: false
        }, function(isConfirmed) {
            if (isConfirmed) {
                window.location.href = href;
            } else {
                return false;
            }
        });
    });
});
</script>
<script type="text/javascript">
$(function() {
    $('.datetimepicker1').datetimepicker();
    $('.datetimepicker2').datetimepicker();
});
</script>
<script>
$(document).ready(function() {
    $('.select_date1').hide();
    $(document).on('change', '#demo1', function() {
        var demo1 = $('#demo1').val();
        
        if (demo1 == 'date') {
            $('.select_date1').show();
            $('.select_date1').datetimepicker();
        } else {
            $('.select_date1').hide();
        }
    });
});
</script>
<script>
$(document).ready(function() {
    $('.select_date2').hide();
    $(document).on('change', '#demo2', function() {
        var demo2 = $('#demo2').val();
       
        if (demo2 == 'date') {
            $('.select_date2').show();
            $('.select_date2').datetimepicker();
        } else {
            $('.select_date2').hide();
        }
    });
});
</script>
<script>
$(document).ready(function() {
    $('.select_date3').hide();
    $(document).on('change', '#demo3', function() {
        var demo3 = $('#demo3').val();
        
        if (demo3 == 'date') {
            $('.select_date3').show();
            $('.select_date3').datetimepicker();
        } else {
            $('.select_date3').hide();
        }
    });
});
</script>
<script>
$(document).ready(function() {
    $('.select_date4').hide();
    $(document).on('change', '#demo4', function() {
        var demo4 = $('#demo4').val();
        
        if (demo4 == 'date') {
            $('.select_date4').show();
            $('.select_date4').datetimepicker();
        } else {
            $('.select_date4').hide();
        }
    });
});
</script>
<script>
$(document).ready(function() {
    $('.select_date5').hide();
    $(document).on('change', '#demo5', function() {
        var demo5 = $('#demo5').val();
        
        if (demo5 == 'date') {
            $('.select_date5').show();
            $('.select_date5').datetimepicker();
        } else {
            $('.select_date5').hide();
        }
    });
});
</script>
<script>
$(document).ready(function() {
    $('.select_date6').hide();

    $(document).on('change', '#demo6', function() {
        var demo6 = $('#demo6').val();
        if (demo6 == 'date') {
            $('.select_date6').show();
            $('.select_date6').datetimepicker();
        } else {
            $('.select_date6').hide();
        }

    });

});
</script>
@endsection