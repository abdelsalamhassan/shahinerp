<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
	<!-- CSRF Token -->
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<title>{{ config('app.name', 'Laravel') }}</title>
	<meta name="description" content="Shahin ERP is a a complete ERP System suits all kinds of organizations" />
	<meta name="keywords" content="Shahin, ERP, Shahin ERP, VMS, HRM, Stock, Sales, Recruitment" />
	<meta name="author" content="MIS"/>

	<!-- Favicon -->
	<link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
	<link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    <!-- add additional css files -->
    @yield('addStyles')

    <!--alerts CSS -->
    <link href="{{asset('vendors/bower_components/sweetalert/dist/sweetalert.css')}}" rel="stylesheet" type="text/css">
    <!-- select2 CSS -->
    <link href="{{asset('vendors/bower_components/select2/dist/css/select2.min.css')}}" rel="stylesheet" type="text/css"/>
    <!-- bootstrap-select CSS -->
    <link href="{{asset('vendors/bower_components/bootstrap-select/dist/css/bootstrap-select.min.css')}}" rel="stylesheet" type="text/css"/>
    <!-- multi-select CSS -->
    <link href="{{asset('vendors/bower_components/multiselect/css/multi-select.css')}}" rel="stylesheet" type="text/css"/>
     <!-- Toast CSS -->
     <link href="{{asset('vendors/bower_components/jquery-toast-plugin/dist/jquery.toast.min.css')}}" rel="stylesheet" type="text/css">
     <!-- Data table CSS -->
      <link href="{{asset('vendors/bower_components/datatables/media/css/jquery.dataTables.min.css')}}" rel="stylesheet" type="text/css"/>
      <link href="{{asset('vendors/bower_components/datatables/media/css/buttons.dataTable.min.css')}}" rel="stylesheet" type="text/css"/>


    <!-- Bootstrap Datetimepicker CSS -->
    <link href="{{asset('vendors/bower_components/eonasdan-bootstrap-datetimepicker/build/css/bootstrap-datetimepicker.min.css')}}" rel="stylesheet" type="text/css"/>

    <!-- Bootstrap Daterangepicker CSS -->
    <link href="{{asset('vendors/bower_components/bootstrap-daterangepicker/daterangepicker.css')}}" rel="stylesheet" type="text/css"/>

    <!-- Jasny-bootstrap CSS -->
    <link href="{{asset('vendors/bower_components/jasny-bootstrap/dist/css/jasny-bootstrap.min.css')}}" rel="stylesheet" type="text/css"/>


	<!-- Custom CSS -->
        @if((app()->getLocale() == 'en' && (Illuminate\Support\Facades\Cookie::get('style') == '6'))  )
            <link href="{{ asset('dist/css/styleD.css' )}}" rel="stylesheet" type="text/css">
            <style>
                img.vehicle_profile_img{
                    -webkit-filter: invert(1);
                    filter: invert(1);
                }
                .sweet-alert {
                    background-color: #222;
                }
                .sweet-alert h2 {
                     color: #FFF;
                }
            </style>
        @elseif(app()->getLocale() == 'en' && (Illuminate\Support\Facades\Cookie::get('style') == '5') )
            <link href="{{ asset('dist/css/styleL.css' )}}" rel="stylesheet" type="text/css">


        @elseif( (app()->getLocale() == 'en' )  && (Illuminate\Support\Facades\Cookie::get('style') == '1') )
            <link href="{{ asset('dist/css/styleD.css' )}}" rel="stylesheet" type="text/css">
        @elseif( (app()->getLocale() == 'ar' )  && (Illuminate\Support\Facades\Cookie::get('style') == '1') )
            <link href="{{ asset('dist/css/style_rtl_d.css' )}}" rel="stylesheet" type="text/css">

     {{--//*************                 Here Is The Problem RTL With Dark Deos Not Work             *************//--}}
        @elseif((app()->getLocale() == 'ar' && ( (Illuminate\Support\Facades\Cookie::get('style') == '6')) )  )
         <link href="{{ asset('dist/css/style_rtl_d.css' )}}" rel="stylesheet" type="text/css">
         <style>
             img.vehicle_profile_img{
                 -webkit-filter: invert(1);
                 filter: invert(1);
             }
            .sweet-alert {
                background-color: #222;
            }
             .sweet-alert h2 {
                 color: #FFF;
             }
             .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter, .dataTables_wrapper .dataTables_info, .dataTables_wrapper .dataTables_processing, .dataTables_wrapper .dataTables_paginate {
                  color: #878787;
             }
         </style>
     {{--//*******************************************************************************************************//--}}
        @elseif(app()->getLocale() == 'ar' &&( (Illuminate\Support\Facades\Cookie::get('style') == '5') || (Illuminate\Support\Facades\Cookie::get('style') == '1') )   )
            <link href="{{ asset('dist/css/style_rtl.css' )}}" rel="stylesheet" type="text/css">
        @else
            <link href="{{ asset('dist/css/style_rtl.css' )}}" rel="stylesheet" type="text/css">
            {{--<link href="{{ asset('dist/css/styleL.css' )}}" rel="stylesheet" type="text/css">--}}
        @endif

	<style>
		.img-flag{
			width: 1.33333em;
		}
		.dropdown-menu.dropdown-locale{
			min-width: auto;
		}
        .btn-square.btn-xsm{
            height: 27px;
            width: 27px;
            padding: 4px !important;
        }
        table.table-condensed tbody tr td{
            padding:5px !important;
        }
        .table > thead.bg-primary > tr > th {
            color: #fff !important;
        }
        table.txt-center tbody tr td,
        table.txt-center thead tr th{
            text-align:center !important;
        }
        td.details-control {
            background: url('{{asset('img/navigate_open.png')}}') no-repeat center center;
            cursor: pointer;
            background-size: 13px 17px;
            z-index: 10000;
        }
        tr.shown td.details-control {
            background: url('{{asset('img/navigate_close.png')}}') no-repeat center center;
            cursor: pointer;
            background-size: 17px 13px;
            z-index: 10000;
        }

        .wrapper.theme-1-active.pimary-color-red .fixed-sidebar-left .side-nav > li > a.active, .wrapper.theme-2-active.pimary-color-red .fixed-sidebar-left .side-nav > li > a.active, .wrapper.theme-3-active.pimary-color-red .fixed-sidebar-left .side-nav > li > a.active, .wrapper.theme-4-active.pimary-color-red .fixed-sidebar-left .side-nav > li > a.active, .wrapper.theme-5-active.pimary-color-red .fixed-sidebar-left .side-nav > li > a.active, .wrapper.theme-6-active.pimary-color-red .fixed-sidebar-left .side-nav > li > a.active {
            color: #d2252b;
        }
        .fixed-sidebar-left .side-nav > li > a.active {
            color: #d2252b;
        }
        .wrapper.theme-1-active.pimary-color-blue .fixed-sidebar-left .side-nav > li > a.active, .wrapper.theme-2-active.pimary-color-blue .fixed-sidebar-left .side-nav > li > a.active, .wrapper.theme-3-active.pimary-color-blue .fixed-sidebar-left .side-nav > li > a.active, .wrapper.theme-4-active.pimary-color-blue .fixed-sidebar-left .side-nav > li > a.active, .wrapper.theme-5-active.pimary-color-blue .fixed-sidebar-left .side-nav > li > a.active, .wrapper.theme-6-active.pimary-color-blue .fixed-sidebar-left .side-nav > li > a.active {
            color: #3490dc !important;
        }
        .dataTables_wrapper .dataTables_length{
            padding-top: 0px !important;
        }
        .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter {
            padding-top: 0px !important;
        }
        .sweet-alert p {
            font-size: 19px;
            font-weight: bold;
        }
        .sweet-alert .sa-icon.sa-success::before, .sweet-alert .sa-icon.sa-success::after,.sweet-alert .sa-icon.sa-success .sa-fix {
            background: none !important;
        }

        tr.trashed{
            background-color: red !important;
            color: white;
        }

</style>
@yield('addCustomCss')

