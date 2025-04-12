@extends('layouts.main')

@section('pageContent')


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
                                                <span class="weight-500 uppercase-font block font-13 txt-light">Material Categories</span>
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
                                                <span class="weight-500 uppercase-font block font-13 txt-light">Materials</span>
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
                                                <span class="weight-500 uppercase-font block font-13 txt-light">Projects</span>
                                                <span class="weight-300 uppercase-font block font-8 txt-light">{{$jobsCount}}</span>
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
    </ul>


@endsection

@section('addScripts')


    {{-- //////////////// --}}
    <!-- Counter Animation JavaScript -->
    <script src="{{asset('vendors/bower_components/waypoints/lib/jquery.waypoints.min.js')}}"></script>
    <script src="{{asset('vendors/bower_components/jquery.counterup/jquery.counterup.min.js')}}"></script>




@endsection
