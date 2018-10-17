<!-- Localization Menu Items -->
<div id="mobile_only_nav" class="mobile-only-nav pull-right">
	<ul class="nav navbar-right top-nav pull-right">
		<li class="dropdown auth-drp">
			<a href="#" class="dropdown-toggle pr-15" data-toggle="dropdown"><img style="width: 37px;height: 29px;" src="@if(app()->getLocale() == 'en'){{asset('svg/gb.svg')}}@else{{asset('svg/sa.svg')}}@endif" alt="{{app()->getLocale()}}" class="img-thumbnail vertical-align-middle" /></a>
			<ul class="dropdown-menu user-auth-dropdown" data-dropdown-in="fadeIn" data-dropdown-out="fadeOut">
				<li>
					<a href="{{url('/changeLang')}}">
						<img src="@if(app()->getLocale() == 'en'){{asset('svg/sa.svg')}}@else{{asset('svg/gb.svg')}}@endif" style="width: 37px;height: 29px;" class="img-thumbnail" alt="@if(app()->getLocale() == 'en'){{__('AR')}}@else{{__('EN')}}@endif" /> @if(app()->getLocale() == 'en'){{__('العربية')}}@else{{__('English')}}@endif
					</a>
				</li>
			</ul>
		</li>
	</ul>
</div>
<!-- /Localization Menu Items -->