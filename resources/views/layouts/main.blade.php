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

    <!-- add additional css files -->
    @yield('addStyles')

    <!--alerts CSS -->
    <link href="{{asset('vendors/bower_components/sweetalert/dist/sweetalert.css')}}" rel="stylesheet" type="text/css">
    <!-- select2 CSS -->
    <link href="{{asset('vendors/bower_components/select2/dist/css/select2.min.css')}}" rel="stylesheet" type="text/css"/>
    <!-- bootstrap-select CSS -->
    <link href="{{asset('vendors/bower_components/bootstrap-select/dist/css/bootstrap-select.min.css')}}" rel="stylesheet" type="text/css"/>

	<!-- Data table CSS -->
	<link href="{{asset('vendors/bower_components/datatables/media/css/jquery.dataTables.min.css')}}" rel="stylesheet" type="text/css"/>

    <!-- Bootstrap Datetimepicker CSS -->
    <link href="{{asset('vendors/bower_components/eonasdan-bootstrap-datetimepicker/build/css/bootstrap-datetimepicker.min.css')}}" rel="stylesheet" type="text/css"/>

    <!-- Bootstrap Daterangepicker CSS -->
    <link href="{{asset('vendors/bower_components/bootstrap-daterangepicker/daterangepicker.css')}}" rel="stylesheet" type="text/css"/>

    <!-- Jasny-bootstrap CSS -->
    <link href="{{asset('vendors/bower_components/jasny-bootstrap/dist/css/jasny-bootstrap.min.css')}}" rel="stylesheet" type="text/css"/>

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
	</style>
</head>

<body>
@include('partials.preloader')
<div class="wrapper theme-6-active pimary-color-red"{{-- slide-nav-toggle--}}>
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


<!-- BlockUI JavaScript -->
<script src="{{asset('vendors/bower_components/blockUI/blockUI.min.js')}}"></script>
<!-- Sweet-Alert  -->
<script src="{{asset('vendors/bower_components/sweetalert/dist/sweetalert.min.js')}}"></script>
<!-- Select2 JavaScript -->
<script src="{{asset('vendors/bower_components/select2/dist/js/select2.full.min.js')}}"></script>
<!-- Bootstrap Select JavaScript -->
<script src="{{asset('vendors/bower_components/bootstrap-select/dist/js/bootstrap-select.min.js')}}"></script>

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

<!-- Moment JavaScript -->
<script type="text/javascript" src="{{asset('vendors/bower_components/moment/min/moment-with-locales.min.js')}}"></script>

<!-- Bootstrap Datetimepicker JavaScript -->
<script type="text/javascript" src="{{asset('vendors/bower_components/eonasdan-bootstrap-datetimepicker/build/js/bootstrap-datetimepicker.min.js')}}"></script>

<!-- Bootstrap Daterangepicker JavaScript -->
<script src="{{asset('vendors/bower_components/bootstrap-daterangepicker/daterangepicker.js')}}"></script>

<script src="{{asset('vendors/bower_components/jasny-bootstrap/dist/js/jasny-bootstrap.min.js')}}"></script>
<script src="{{asset('vendors/bower_components/barCode/JsBarcode.all.min.js')}}"></script>



<!-- add additional JS files -->
@yield('addScripts')

<!-- Init JavaScript -->
<script src="{{asset('dist/js/init.js')}}"></script>

<script>
    function blockElement($element){
        $element.block({
            message: '<i class="fa fa-spin fa-refresh fa-2x"></i>',
            overlayCSS: {
                backgroundColor: '#fff',
                opacity: 0.8,
                cursor: 'wait'
            },
            css: {
                border: 0,
                padding: 0,
                backgroundColor: 'transparent'
            }
        });
    }

    function confirm($submitButton, $title, $text){
        swal({
            title: $title.toString(),
            text: $text.toString(),
            type: "warning",
            showCancelButton: true,
            dangerMode: true,
            confirmButtonText: "Confirm",
            confirmButtonColor: "red",
            cancelButtonText: "Cancel",
            closeOnConfirm: false
        }, function(isConfirmed){
            if(isConfirmed){
                $formElement = $submitButton.parent('form');
                $linkElement = $submitButton.parent('a');
                if($formElement.length){
                    $formElement.submit();
                }else if($linkElement.length){
                    window.location.href = $linkElement.attr('href');
                }else{
                    showError('Error','Invalid Operation.');
                }
            }else{
                return false;
            }
        });

    }

    function showError($title, $text) {
        swal($title.toString(),$text.toString(),'error')
    }

    function showSuccess($title, $text) {
        swal($title.toString(),$text.toString(),'success')
    }

    function showWarning($title, $text) {
        swal($title.toString(),$text.toString(),'warning')
    }

    function previewImage(input_file,imageID){
        if (input_file.files) {
            var reader = new FileReader();

            reader.onload = function (e) {
                $('img#'+imageID).attr('src', e.target.result);
            }

            reader.readAsDataURL(input_file.files[0]);
        }
    }

    $(document).ready(function(){
        $(".select2").select2();

        $('button.btn-delete-item').click(function (e) {
            e.preventDefault();
            confirm($(this), 'Are you sure you want to delete the record ?', 'The record will be permanently deleted from system.')
        });

        $('table.dataTable').dataTable();
    })
</script>

<!-- add additional Custom JS Code -->
@yield('addCustomScripts')

</body>

</html>
