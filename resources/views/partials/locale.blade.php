<!-- Localization Menu Items -->
<div id="mobile_only_nav" class="mobile-only-nav pull-right">
	<ul class="nav navbar-right top-nav pull-right">
		<li class="dropdown">
			<a href="#" class="dropdown-toggle" data-toggle="dropdown"><img src="@if(app()->getLocale() == 'en'){{asset('svg/gb.svg')}}@else{{asset('svg/sa.svg')}}@endif" alt="{{app()->getLocale()}}" class="vertical-align-middle img-flag" /></a>
			<ul class="dropdown-menu dropdown-locale dropdown-menu-@if(app()->getLocale() == 'en'){{__('right')}}@else{{__('left')}}@endif" data-dropdown-in="bounceIn" data-dropdown-out="bounceOut">
				<li class="text-md-center">
					<a href="{{url('/changeLang')}}">
						@if(app()->getLocale() == 'en'){{__('العربية')}}@else{{__('English')}}@endif
						&nbsp;
						<img src="@if(app()->getLocale() == 'en'){{asset('svg/sa.svg')}}@else{{asset('svg/gb.svg')}}@endif" class="img-flag" alt="@if(app()->getLocale() == 'en'){{__('AR')}}@else{{__('EN')}}@endif" />
					</a>
				</li>
			</ul>
		</li>
	</ul>
</div>
<!-- /Localization Menu Items -->



<!-- Style Menu Items -->
<div id="mobile_only_nav" class="mobile-only-nav pull-right">
	<ul class="nav navbar-right top-nav pull-right">
		<li class="dropdown">
	<a href="#" class="dropdown-toggle" data-toggle="dropdown" title="
        @if((Illuminate\Support\Facades\Cookie::get('style') == '6')) {{__('maintenance::maintenance.Light')}}
	         @else{{__('maintenance::maintenance.Dark')}} @endif">
		<img src="@if((Illuminate\Support\Facades\Cookie::get('style') == '6')){{asset('svg/light.png')}}@else{{asset('svg/dark.png')}}@endif" class="vertical-align-middle img-flag" />
	</a>

	<ul class="dropdown-menu dropdown-locale dropdown-menu" data-dropdown-in="bounceIn" data-dropdown-out="bounceOut"  >
		<li class="text-md-center">
			<a href="{{url('/getStyle')}}" >
				@if((Illuminate\Support\Facades\Cookie::get('style') == '5')) {{__('maintenance::maintenance.Dark')}}
				@else{{__('maintenance::maintenance.Light')}}
				@endif
					<img src="@if((Illuminate\Support\Facades\Cookie::get('style') == '5')){{asset('svg/dark.png')}}@else{{asset('svg/light.png')}}@endif" class="img-flag" />
					&nbsp;
			</a>
		</li>
		{{--<li class="text-md-center">--}}
			{{--<a href="{{url('/getStyle2')}}" >--}}
				{{--@if((Illuminate\Support\Facades\Cookie::get('style') == '1'))  {{__('maintenance::maintenance.Dark')}} @else {{__('maintenance::maintenance.DarkLight')}} @endif--}}
				{{--<img src="@if((Illuminate\Support\Facades\Cookie::get('style') == '1')){{asset('svg/dark.png')}}@else{{asset('svg/dark_light.png')}}@endif" class="img-flag" />--}}
				{{--&nbsp;--}}
			{{--</a>--}}
		{{--</li>--}}
	</ul>
</li>

</ul>
</div>

