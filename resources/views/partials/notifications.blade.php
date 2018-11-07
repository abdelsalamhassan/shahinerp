@if(session()->has('success_msg'))
{{--<div class="alert alert-success alert-dismissable">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Success! {{session('success_msg')}}.
</div>--}}
<div class="alert alert-success alert-dismissable alert-style-1 txt-success">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    <i class="zmdi zmdi-check"></i>Success! {{session('success_msg')}}
</div>
@endif
{{--<div class="alert alert-info alert-dismissable">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Welcome to Grandin Dashboard.
</div>
<div class="alert alert-warning alert-dismissable">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Hi! Lasttwo days left form the trial.
</div>


<div class="alert alert-info alert-dismissable alert-style-1">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    <i class="zmdi zmdi-info-outline"></i>Welcome to Grandin Dashboard.
</div>
<div class="alert alert-warning alert-dismissable alert-style-1">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    <i class="zmdi zmdi-alert-circle-o"></i>Hi! Lasttwo days left form the trial.
</div>
--}}
@if(count($errors))
{{--<div class="alert alert-danger alert-dismissable">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Error!--}}
{{--</div>--}}

<div class="alert alert-danger alert-dismissable alert-style-1 txt-danger">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    <i class="zmdi zmdi-block"></i>Error!
    <ul>
        @foreach($errors->all() as $error)
            <li>{{$error}}</li>
        @endforeach
    </ul>
</div>
@endif
