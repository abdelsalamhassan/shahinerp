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

			@if((Illuminate\Support\Facades\Cookie::get('style') == '6'))
				<div class="wrapper theme-6-active pimary-color-red"{{-- slide-nav-toggle--}}>
					{{--@elseif((Illuminate\Support\Facades\Cookie::get('style') == '1'))--}}
						{{--<div class="wrapper theme-1-active pimary-color-red"--}}{{-- slide-nav-toggle--}}{{-->--}}
			@else
				<div class="wrapper theme-5-active pimary-color-red"{{-- slide-nav-toggle--}}>
			@endif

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

				</div>
<!-- /#wrapper -->

<!-- JavaScript -->
@include('layouts.script')
<!-- /JavaScript -->

</body>

</html>
