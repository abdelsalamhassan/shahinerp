@extends('layouts.main')

@section('pageContent')


    <ul id="dashboard_strumis" class="collapse-level-1 collapse in" aria-expanded="true" style="">

        {{--/////////////////////////////////////1st//////////////////////////////////////////////////--}}
        <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/strumis')}}/customers">

                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                <span class="txt-light block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block font-13 txt-light">Customers</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                <i class="fa fa-users data-right-rep-icon txt-light"></i>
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
                                        <a href="{{url('/strumis')}}/enquiries">
                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                <span class="txt-light block counter"><span
                                                            class=""></span></span>
                                                <span class="weight-500 uppercase-font block txt-light">Enquiries</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                <i class="ti ti-info data-right-rep-icon txt-light"></i>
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
                                        <a href="{{url('/strumis')}}/contracts">
                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                <span class="txt-light block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block txt-light">Contracts</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                <i class="glyphicon glyphicon-link  data-right-rep-icon txt-light"></i>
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

        {{-- <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient2">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">

                                        <a href="{{url('/strumis')}}/addresses">

                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                <span class="txt-light block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block txt-light">Addresses</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                <i class="ti ti-location-pin  data-right-rep-icon txt-light"></i>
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

        <!-- Add this after the existing dashboard items -->
        <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{url('/strumis')}}/sales-quotation-reports">

                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                <span class="txt-light block counter"><span class=""></span></span>
                                                <span class="weight-500 uppercase-font block txt-light">Sales Quotation Reports</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                <i class="fa fa-archive data-right-rep-icon txt-light"></i>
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


    {{-- //////////////// --}}
    <!-- Counter Animation JavaScript -->
	<script src="{{asset('vendors/bower_components/waypoints/lib/jquery.waypoints.min.js')}}"></script>
	<script src="{{asset('vendors/bower_components/jquery.counterup/jquery.counterup.min.js')}}"></script>




@endsection

