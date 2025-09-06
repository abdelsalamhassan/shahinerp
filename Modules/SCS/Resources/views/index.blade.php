@extends('layouts.main')

@section('pageContent')

{{--    <!-- Page Title -->--}}
{{--    <h1 style="font-size: 32px; font-weight: 700; text-align: center; color: #e50b2d; margin: 30px 0; text-transform: uppercase; letter-spacing: 1px;">--}}
{{--        {{ $pageTitle }}--}}
{{--    </h1>--}}

    <ul id="dashboard_scs" class="collapse-level-1 collapse in" aria-expanded="true" style="">

        {{--/////////////////////////////////////1st//////////////////////////////////////////////////--}}
        <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{route('scsCategoryMaterial.index')}}">

                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                <span class="txt-light block counter"><span class=""></span></span>
                                                <h5 class="text-white mb-5 font-weight-bold text-uppercase">Insert New Item </h5>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                <i class="icon-social-dropbox data-right-rep-icon txt-light"></i>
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

        <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{route('materials.index')}}">

                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                <span class="txt-light block counter"><span class=""></span></span>
                                                <h5 class="text-white mb-5 font-weight-bold text-uppercase">Items Materials</h5>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                <i class="icon-social-dropbox data-right-rep-icon txt-light"></i>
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

        <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{route('scsJob.index')}}">

                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                <span class="txt-light block counter"><span class=""></span></span>
                                                <h5 class="text-white mb-5 font-weight-bold text-uppercase">Files</h5>
                                                <span class="weight-300 uppercase-font block font-50">{{$jobsCount}}</span>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                <i class="icon-social-dropbox data-right-rep-icon txt-light"></i>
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

        <li>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-default card-view pa-0 bg-gradient">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                            <div class="sm-data-box">
                                <div class="container-fluid">
                                    <div class="row">
                                        <a href="{{route('swp.index')}}">

                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                <span class="txt-light block counter"><span class=""></span></span>
                                                <h5 class="text-white mb-5 font-weight-bold text-uppercase">Sandwich panel Packing</h5>
                                            </div>
                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                <i class="icon-puzzle data-right-rep-icon txt-light"></i>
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

{{--        Web Plates Items --}}
{{--        <li>--}}
{{--            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">--}}
{{--                <div class="panel panel-default card-view pa-0 bg-gradient">--}}
{{--                    <div class="panel-wrapper collapse in">--}}
{{--                        <div class="panel-body pa-0">--}}
{{--                            <div class="sm-data-box">--}}
{{--                                <div class="container-fluid">--}}
{{--                                    <div class="row">--}}
{{--                                        <a href="{{route('materials.web_plates')}}">--}}

{{--                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">--}}
{{--                                                <span class="txt-light block counter"><span class=""></span></span>--}}
{{--                                                <h5 class="text-white mb-5 font-weight-bold text-uppercase">Web Plates</h5>--}}
{{--                                                <span class="weight-300 uppercase-font block font-20">{{$materialsCount}}</span>--}}
{{--                                            </div>--}}
{{--                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">--}}
{{--                                                <i class="icon-social-dropbox data-right-rep-icon txt-light"></i>--}}
{{--                                            </div>--}}
{{--                                        </a>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </li>--}}

{{--        Flanges Items --}}
{{--        <li>--}}
{{--            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">--}}
{{--                <div class="panel panel-default card-view pa-0 bg-gradient">--}}
{{--                    <div class="panel-wrapper collapse in">--}}
{{--                        <div class="panel-body pa-0">--}}
{{--                            <div class="sm-data-box">--}}
{{--                                <div class="container-fluid">--}}
{{--                                    <div class="row">--}}
{{--                                        <a href="{{route('materials.flanges')}}">--}}

{{--                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">--}}
{{--                                                <span class="txt-light block counter"><span class=""></span></span>--}}
{{--                                                <h5 class="text-white mb-5 font-weight-bold text-uppercase">Flanges</h5>--}}
{{--                                                <span class="weight-300 uppercase-font block font-20">{{$materialsCount}}</span>--}}
{{--                                            </div>--}}
{{--                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">--}}
{{--                                                <i class="icon-social-dropbox data-right-rep-icon txt-light"></i>--}}
{{--                                            </div>--}}
{{--                                        </a>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </li>--}}
{{--        Heavy Plates Items --}}
{{--        <li>--}}
{{--            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">--}}
{{--                <div class="panel panel-default card-view pa-0 bg-gradient">--}}
{{--                    <div class="panel-wrapper collapse in">--}}
{{--                        <div class="panel-body pa-0">--}}
{{--                            <div class="sm-data-box">--}}
{{--                                <div class="container-fluid">--}}
{{--                                    <div class="row">--}}
{{--                                        <a href="{{route('materials.heavy_plates')}}">--}}

{{--                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">--}}
{{--                                                <span class="txt-light block counter"><span class=""></span></span>--}}
{{--                                                <h5 class="text-white mb-5 font-weight-bold text-uppercase">Heavy Plates</h5>--}}
{{--                                                <span class="weight-300 uppercase-font block font-20">{{$materialsCount}}</span>--}}
{{--                                            </div>--}}
{{--                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">--}}
{{--                                                <i class="icon-social-dropbox data-right-rep-icon txt-light"></i>--}}
{{--                                            </div>--}}
{{--                                        </a>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </li>--}}

{{--        <li>--}}
{{--            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">--}}
{{--                <div class="panel panel-default card-view pa-0 bg-gradient">--}}
{{--                    <div class="panel-wrapper collapse in">--}}
{{--                        <div class="panel-body pa-0">--}}
{{--                            <div class="sm-data-box">--}}
{{--                                <div class="container-fluid">--}}
{{--                                    <div class="row">--}}
{{--                                        <a href="#">--}}

{{--                                            <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">--}}

{{--                                            </div>--}}
{{--                                            <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">--}}
{{--                                                <i class="icon-social-pintarest data-right-rep-icon txt-light"></i>--}}
{{--                                            </div>--}}
{{--                                        </a>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </li>--}}
    </ul>


@endsection

@section('addScripts')


    {{-- //////////////// --}}
    <!-- Counter Animation JavaScript -->
    <script src="{{asset('vendors/bower_components/waypoints/lib/jquery.waypoints.min.js')}}"></script>
    <script src="{{asset('vendors/bower_components/jquery.counterup/jquery.counterup.min.js')}}"></script>




@endsection
