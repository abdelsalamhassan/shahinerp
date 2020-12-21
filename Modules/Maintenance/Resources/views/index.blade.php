@extends('layouts.main')

@section('pageContent')


    <ul id="dashboard_maintenance" class="collapse-level-1 collapse in" aria-expanded="true" style="">

        {{--/////////////////////////////////////1st//////////////////////////////////////////////////--}}
        <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/maintenance')}}/storages">

                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                <span class="txt-light block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block font-13 txt-light">storages</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                <i class=" icon-social-dropbox data-right-rep-icon txt-light"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li>

        {{--/////////////////////////////////////2nd//////////////////////////////////////////////////--}}

        <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient1">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/maintenance')}}/shelves">

                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                <span class="txt-light block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block txt-light">Shelves</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                <i class="  icon-layers  data-right-rep-icon txt-light"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li>

        {{--/////////////////////////////////////3rd//////////////////////////////////////////////////--}}

        <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient3">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/maintenance')}}/units">
                                        <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                            <span class="txt-light block counter"><span
                                                        class=""></span></span>
                                            <span class="weight-500 uppercase-font block txt-light">Item Units</span>
                                        </div>
                                        <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                            <i class="  icon-options-vertical data-right-rep-icon txt-light"></i>
                                        </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li>

        {{--/////////////////////////////////////4th//////////////////////////////////////////////////--}}

        <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient2">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/maintenance')}}/machines">
                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                <span class="txt-light block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block txt-light">Machines</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                <i class="  fa fa-gear  data-right-rep-icon txt-light"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li>

        {{--/////////////////////////////////////1st//////////////////////////////////////////////////--}}

        <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/maintenance')}}/types">
                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                <span class="txt-light block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block font-13 txt-light">Items Type</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                <i class="  icon-options  data-right-rep-icon txt-light"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li>

        {{--/////////////////////////////////////2nd//////////////////////////////////////////////////--}}

        <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient1">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/maintenance')}}/items">
                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                <span class="txt-light block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block txt-light">Items</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                <i class=" icon-grid data-right-rep-icon txt-light"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li>

        {{--/////////////////////////////////////3th//////////////////////////////////////////////////--}}

        <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient3">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/maintenance')}}/requests">
                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                <span class="txt-light block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block txt-light">Request maintenance</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                <i class=" fa fa-wrench data-right-rep-icon txt-light"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li>

        {{--/////////////////////////////////////4th//////////////////////////////////////////////////--}}
        
          <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient2">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/maintenance')}}/suppliers">
                                            <div class="col-xs-6 text-center pl-0 pr-0 txt-light data-wrap-left">
                                                <span class="block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block">Suppliers</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 txt-light data-wrap-right">
                                                <i class=" icon-people data-right-rep-icon"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li>

        {{--/////////////////////////////////////1st//////////////////////////////////////////////////--}}

        <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/maintenance')}}/user_machines">
                                            <div class="col-xs-6 text-center pl-0 pr-0 txt-light data-wrap-left">
                                                <span class="block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block">Machine Formers</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 txt-light data-wrap-right">
                                                <i class=" icon-mustache  data-right-rep-icon txt-light"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li>

        {{--/////////////////////////////////////2nd//////////////////////////////////////////////////--}}

        <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient1">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/maintenance')}}/purchase_requests">
                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                <span class="txt-light block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block txt-light">Purchase Requests</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                <i class=" icon-basket data-right-rep-icon txt-light"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li>

        {{--/////////////////////////////////////3rd//////////////////////////////////////////////////--}}




        <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient3">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/maintenance')}}/Invoices">
                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                <span class="txt-light block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block txt-light">Invoices</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                <i class=" fa fa-file-text-o data-right-rep-icon txt-light"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li>

        {{--/////////////////////////////////////4th//////////////////////////////////////////////////--}}

        <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient2">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/maintenance')}}/IssueOrders">
                                            <div class="col-xs-6 text-center pl-0 pr-0 txt-light data-wrap-left">
                                                <span class="block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block">Issue Orders</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 txt-light data-wrap-right">
                                                <i class=" fa fa-exchange data-right-rep-icon"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li>


         {{--/////////////////////////////////////1st//////////////////////////////////////////////////--}}

        <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/maintenance')}}/entries">
                                            <div class="col-xs-6 text-center pl-0 pr-0 txt-light data-wrap-left">
                                                <span class="block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block">Entries</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 txt-light data-wrap-right">
                                                <i class=" icon-basket-loaded  data-right-rep-icon txt-light"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li>

        {{--/////////////////////////////////////2nd//////////////////////////////////////////////////--}}

        <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient1">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/maintenance')}}/allocations">
                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                <span class="txt-light block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block txt-light">Allocations</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                <i class=" icon-lock data-right-rep-icon txt-light"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li>

        {{--/////////////////////////////////////3rd//////////////////////////////////////////////////--}}




        <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient3">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/maintenance')}}/inventory">
                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                <span class="txt-light block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block txt-light">Inventory</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                <i class="fa  fa-bank data-right-rep-icon txt-light"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li> 

        {{--/////////////////////////////////////4th//////////////////////////////////////////////////--}}

     <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient2">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="#">
                                            <div class="col-xs-6 text-center pl-0 pr-0 txt-light data-wrap-left">
                                                <span class="block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block">Machine History</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 txt-light data-wrap-right">
                                                <i class="fa   fa-history data-right-rep-icon"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li>

           {{--/////////////////////////////////////1st//////////////////////////////////////////////////--}}

        <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/maintenance')}}/locations">
                                            <div class="col-xs-6 text-center pl-0 pr-0 txt-light data-wrap-left">
                                                <span class="block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block">Work Locations</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 txt-light data-wrap-right">
                                                <i class="fa fa-location-arrow data-right-rep-icon txt-light"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li>

        {{--/////////////////////////////////////2nd//////////////////////////////////////////////////--}}

        <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient1">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/maintenance')}}/JobOrders">
                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                <span class="txt-light block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block txt-light">Job Orders</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                <i class="glyphicon glyphicon glyphicon-fire data-right-rep-icon txt-light"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li>

        {{--/////////////////////////////////////3rd//////////////////////////////////////////////////--}}




        <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient3">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/maintenance')}}/manufacturers">
                                        <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                <span class="txt-light block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block txt-light">Manufacturers</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                <i class="ti-wand data-right-rep-icon txt-light"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li> 

        {{--/////////////////////////////////////4th//////////////////////////////////////////////////--}}

     <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient2">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/maintenance')}}/store_users">
                                            <div class="col-xs-6 text-center pl-0 pr-0 txt-light data-wrap-left">
                                                <span class="block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block">User Stores</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 txt-light data-wrap-right">
                                                <i class="fa  data-right-rep-icon txt-light fa-users"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li>

           {{--/////////////////////////////////////1st//////////////////////////////////////////////////--}}

           <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/maintenance')}}/services">
                                            <div class="col-xs-6 text-center pl-0 pr-0 txt-light data-wrap-left">
                                                <span class="block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block">Maintenance Services</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 txt-light data-wrap-right">
                                                <i class="fa  fa-fire data-right-rep-icon txt-light"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li>

        {{--/////////////////////////////////////2nd//////////////////////////////////////////////////--}}

        <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient1">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/maintenance')}}/reports">
                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                <span class="txt-light block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block txt-light">Reports</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                <i class="fa fa-clipboard data-right-rep-icon txt-light"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li>

        {{--/////////////////////////////////////3rd//////////////////////////////////////////////////--}}




        {{-- <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient3">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/maintenance')}}/manufacturers">
                                        <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                <span class="txt-light block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block txt-light">manufacturers</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                <i class="ti-wand data-right-rep-icon txt-light"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li>  --}}

        {{--/////////////////////////////////////4th//////////////////////////////////////////////////--}}

     {{-- <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient2">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/maintenance')}}/store_users">
                                            <div class="col-xs-6 text-center pl-0 pr-0 txt-light data-wrap-left">
                                                <span class="block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block">User Stores</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 txt-light data-wrap-right">
                                                <i class="fa  data-right-rep-icon txt-light fa-users"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li> --}}


    </ul>

        {{-- @include('maintenance::DashboardAnalysies') --}}


@endsection

@section('addScripts')

	<!-- Counter Animation JavaScript -->
	{{-- <script src="{{asset('vendors/bower_components/waypoints/lib/jquery.waypoints.min.js')}}"></script>
	<script src="{{asset('vendors/bower_components/jquery.counterup/jquery.counterup.min.js')}}"></script> --}}
	
	<!-- Owl JavaScript -->
	{{-- <script src="{{asset('vendors/bower_components/owl.carousel/dist/owl.carousel.min.js')}}"></script> --}}
	
	<!-- Switchery JavaScript -->
	{{-- <script src="{{asset('vendors/bower_components/switchery/dist/switchery.min.js')}}"></script> --}}
	
	<!-- Sparkline JavaScript -->
	{{-- <script src="{{asset('vendors/jquery.sparkline/dist/jquery.sparkline.min.js')}}"></script> --}}
	

	<!-- EChartJS JavaScript -->
    {{-- <script src="{{asset('vendors/bower_components/echarts/dist/echarts-en.min.js')}}"></script>
    <script src="{{asset('vendors/echarts-liquidfill.min.js')}}"></script> --}}

        <!-- Toast JavaScript -->
    {{-- <script src="{{asset('vendors/bower_components/jquery-toast-plugin/dist/jquery.toast.min.js')}}"></script> --}}

    {{-- //////////////// --}}
    <!-- Counter Animation JavaScript -->
	<script src="{{asset('vendors/bower_components/waypoints/lib/jquery.waypoints.min.js')}}"></script>
	<script src="{{asset('vendors/bower_components/jquery.counterup/jquery.counterup.min.js')}}"></script>
	
	
	

@endsection
