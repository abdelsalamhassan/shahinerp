<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<!-- StyleCSS -->
    @include('layouts.style')
<!-- /StyleCSS -->
    <script>
        var sys_base_url = '{{config('app.url')}}';
    </script>
</head>

<body>
@include('partials.preloader')
<div class="wrapper theme-6-active pimary-color-red"{{-- slide-nav-toggle--}}>
	@auth
		@include('partials.navBar')
		@include('partials.sideBarLeft')
		{{-- @include('partials.sideBarRight') --}}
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
@include('layouts.script')
<!-- /JavaScript -->

</body>

</html>
