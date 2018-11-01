<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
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

	<!-- Data table CSS -->
	<link href="{{asset('vendors/bower_components/datatables/media/css/jquery.dataTables.min.css')}}" rel="stylesheet" type="text/css"/>

	<!-- Custom CSS -->
	@if(app()->getLocale() == 'en')
	<link href="{{ asset('dist/css/style.css' )}}" rel="stylesheet" type="text/css">
	@else
		<link href="{{ asset('dist/css/style_rtl.css' )}}" rel="stylesheet" type="text/css">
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
	</style>
	@yield('addStyles')
</head>

<body>
@include('partials.preloader')
<div class="wrapper theme-1-active pimary-color-pink slide-nav-toggle">
	@auth
		@include('partials.navBar')
		@include('partials.sideBarLeft')
		{{--@include('partials.sideBarRight')--}}
	@endauth

	@yield('contentTopHeader')

	<!-- Main Content -->
	<div class="page-wrapper @yield('addPageClass')">
		<div class="container-fluid">
			@auth
                @include('partials.breadCrumb')
                @include('partials.notifications')
            @endauth

			@yield('pageContent')

			@include('partials.footer')
		</div>
	</div>
	<!-- /Main Content -->

</div>
<!-- /#wrapper -->

<!-- JavaScript -->

<!-- jQuery -->
<script src="{{asset('vendors/bower_components/jquery/dist/jquery.min.js')}}"></script>

<!-- Bootstrap Core JavaScript -->
<script src="{{asset('vendors/bower_components/bootstrap/dist/js/bootstrap.min.js')}}"></script>

<!-- Data table JavaScript -->
<script src="{{asset('vendors/bower_components/datatables/media/js/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('dist/js/dataTables-data.js')}}"></script>

<!-- Slimscroll JavaScript -->
<script src="{{asset('dist/js/jquery.slimscroll.js')}}"></script>

<!-- Owl JavaScript -->
<script src="{{asset('vendors/bower_components/owl.carousel/dist/owl.carousel.min.js')}}"></script>

<!-- Switchery JavaScript -->
<script src="{{asset('vendors/bower_components/switchery/dist/switchery.min.js')}}"></script>

<!-- Fancy Dropdown JS -->
<script src="{{asset('dist/js/dropdown-bootstrap-extended.js')}}"></script>

<!-- Init JavaScript -->
<script src="{{asset('dist/js/init.js')}}"></script>

@yield('addScripts')
</body>

</html>
