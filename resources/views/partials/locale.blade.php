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