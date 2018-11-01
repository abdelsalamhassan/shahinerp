<!-- Title -->
<div class="row heading-bg">
	<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
		<h5 class="txt-dark">{{$pageTitle}}</h5>
	</div>
	<!-- Breadcrumb -->
	<div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
		<ol class="breadcrumb">
            <li @if(request()->segment(1) == 'home') class="active" @endif><a href="{{url('/')}}">Home</a></li>
            @foreach(request()->segments() as $segment)
                @if(!($loop->index == 0 && $segment == 'home'))
                <li @if(count(request()->segments())==1) class="active" @endif><a href="#"><span>{{ucfirst($segment)}}</span></a></li>
                @endif
            @endforeach
        </ol>
	</div>
	<!-- /Breadcrumb -->
</div>
<!-- /Title -->
