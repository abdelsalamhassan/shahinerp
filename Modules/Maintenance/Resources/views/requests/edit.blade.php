@extends('layouts.main')

@section('pageContent')

    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark"> {{__('maintenance::maintenance.edit_request')}}  </h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix"></div>
            </div>
            <div  id="collapse_1" class="panel-wrapper collapse in">
                <div  class="panel-body">
                    <div class="form-wrap">
                        <form action="{{url('/maintenance')}}/requests/{{$order->id}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.request_number')}}   </label>
                                <input type="number" name="request_number" class="form-control input-sm " value="{{$order->request_number}}" disabled>
                            </div>
                            <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.machine_name')}}  </label>
                                <select name="maintenance_machine_id" id="maintenance_machine_id" class="select2" style="direction: ltr">
                                    <option value="">{{__('maintenance::maintenance.choose')}} </option>
                                    @foreach($user_machines as $machine)
                                        <option value="{{$machine->id}}" {{$machine->id == $order->maintenance_machine_id ? 'selected' :'' }}> {{$machine->machine->machine_description}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mt-25 form-group">
                                <label for="problem_history">{{__('maintenance::maintenance.new')}} </label>
                                <input name="problem_history" type="checkbox" value="{{$order->problem_history}}" class="js-switch js-switch-1"  data-color="#76c880" data-secondary-color="#ed6f56" {{$order->problem_history != 0 ? 'checked' :''}} />
                                <label for="problem_history">{{__('maintenance::maintenance.old')}} </label>
                            </div>

                            <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.problem_description')}}   </label>
                                <textarea type="text" name="machine_request_description"  class="form-control input-lg" value="" style="resize: none">{{$order->machine_request_description}}</textarea>
                            </div>


                            <div class="form-group col-md-12">
                                <label class="control-label mb-10ext-right">  {{__('maintenance::maintenance.attachment')}}  </label>
                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                    <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                    <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('maintenance::maintenance.choose')}} </span>
                                        <input type="file" name="request_attachment" value="{{$order->request_attachment}}" >

                                    </span> <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> {{__('maintenance::maintenance.remove')}} </span></a>
                                </div>
                                <div class="col-md-6 offset-md-3 book-desc">
                                    <div class="card">
                                        <img class="card-img-top" src="{{ config('app.url').Storage::url($order->request_attachment) }}" class="img-thumbnail image-preview" style="width: 100px;">
                                    </div>
                                </div>
                            </div>
                            {{--<div class="row">--}}
                            <div class="form-group pt-30 col-lg-4">
                                <textarea type="text" name="request_note"  class="form-control input-lg" value="" style="resize: none" placeholder="الملاحظات">{{$order->request_note}}</textarea><br>

                                <button request="submit" class="glyphicon glyphicon-edit btn btn-primary submit_button" > {{__('maintenance::maintenance.edit')}}  </button><br>
                             </div>
                            {{--</div>--}}
                        </form>
                    </div>
                    {{--<div class="form-group">--}}
                        {{--<textarea name="request_notes" class="form-control" rows="3" style="resize: none;" placeholder="الملاحظات..."></textarea>--}}
                    {{--</div>--}}

                </div>
                <div> {{--Check if request accepted only fixed machine button appear --}}
                    @if( ( $order->status == 1 ) && ( $order->is_accept == 0 ))
                        <form class="btn-group" method="post"   action="{{url('/maintenance')}}/requests/request_status/{{$order->id}}" >
                            {{ method_field('PUT') }}
                            {{ csrf_field() }}
                            <div class="btn-group-sm">
                                <button type="submit" class="btn btn-success btn-icon-anim">
                                    <span>{{__('maintenance::maintenance.machine_fixed')}} </span>
                                    <i class="fa fa-save"></i>
                                </button>
                            </div>
                        </form>

                    @else
                        <form class="btn-group" method="post" action="{{url('/maintenance')}}/requests/manager_approve/{{$order->id}}" >
                            {{ method_field('PUT') }}
                            {{ csrf_field() }}
                            <div class="btn-group-sm">
                                <button type="submit" class="btn btn-info btn-icon btn-icon-anim">
                                    <span> {{__('maintenance::maintenance.is_agree')}}</span>
                                    <i class="fa fa-check"></i>
                                </button>
                            </div>
                        </form>
                        <form class="btn-group" method="post" action="{{url('/maintenance')}}/requests/manager_reject/{{$order->id}}" >
                            {{ method_field('PUT') }}
                            {{ csrf_field() }}
                            <div class="btn-group-sm">
                                <button type="submit" class="btn btn-danger btn-icon btn-icon-anim">
                                    <span>{{__('maintenance::maintenance.rejected')}}</span>
                                    <i class="glyphicon glyphicon-remove"></i>
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
                <br>
            </div>

        </div>
    </div>
    {{--        End of edit request         --}}


@endsection

@section('addScripts')
    <script>
        $('.js-switch-1').each(function() {
            new Switchery($(this)[0], $(this).data());
        });
    </script>

    @endsection




{{--<div class="mt-25 form-group">--}}
    {{--<label for="problem_history">New</label>--}}
    {{--<input name="problem_history" type="checkbox" value="1" class="js-switch js-switch-1"  data-color="#76c880" data-secondary-color="#ed6f56"{{ (old('problem_history')) ? 'checked' : ''}}/>--}}
    {{--<label for="problem_history"> Old </label>--}}
{{--</div>--}}


{{--@extends('layouts.main')--}}
{{--@section('pageContent')--}}

    {{--<div class="col-md-12">--}}
        {{--<div class="panel panel-default card-view border-panel">--}}
            {{--<div class="refresh-container">--}}
                {{--<div class="la-anim-1"></div>--}}
            {{--</div>--}}
            {{--<div class="panel-heading">--}}
                {{--<div class="pull-left">--}}
                    {{--<h6 class="panel-title txt-dark">إضافة صنف جديد</h6>--}}
                {{--</div>--}}
                {{--<div class="pull-right">--}}
                    {{--<a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1"--}}
                       {{--aria-expanded="true">--}}
                        {{--<i class="zmdi zmdi-chevron-down"></i>--}}
                        {{--<i class="zmdi zmdi-chevron-up"></i>--}}
                    {{--</a>--}}
                {{--</div>--}}
                {{--<div class="clearfix"></div>--}}
            {{--</div>--}}
            {{--<div id="collapse_1" class="panel-wrapper collapse in">--}}
                {{--<div class="panel-body">--}}
                    {{--<div class="form-wrap">--}}
                        {{--<form action="{{url('/maintenance')}}/requests" method="POST" enctype="multipart/form-data">--}}
                            {{--@csrf--}}
                            {{--@method('POST')--}}

                            {{--<div class="form-group">--}}
                                {{--<label for="">اسم الماكينه </label>--}}
                                {{--<select name="maintenance_machine_id" id="maintenance_machine_id" class="select2"--}}
                                        {{--style="direction: ltr">--}}
                                    {{--<option value="">Choose machine that have a problem</option>--}}
                                    {{--@foreach($user_machines as $machine)--}}
                                        {{--<option value="{{$machine->id}}"--}}
                                                {{--@if($machine->id == old('maintenance_machine_id')) selected @endif > {{$machine->machine->machine_description}}</option>--}}

                                    {{--@endforeach--}}
                                {{--</select>--}}
                                {{--<input type="text" name="machine_request_description"  class="form-control input-sm" value="{{old('machine_name_description')}}" >--}}
                            {{--</div>--}}
                            {{--@php--}}
                            {{--$problem_history = array('new' , 'old')--}}
                            {{--@endphp--}}
                            {{--<div class="form-group">--}}
                            {{--<label for="">--}}
                            {{--@foreach ($problem_history as $type)--}}
                            {{--<label>--}}
                            {{--<input type="checkbox" name="problem_history" value="{{old($type)}}">--}}
                            {{--{{$type}}--}}
                            {{--</label>--}}
                            {{--@endforeach--}}

                            {{--<label for="problem_history">بعد</label>--}}
                            {{--<input type="checkbox" checked=""--}}
                            {{--name="problem_history"--}}
                            {{--class="js-switch js-switch-1"--}}
                            {{--data-color="#f1a1c7"--}}
                            {{--data-switchery="true"--}}
                            {{--style="display: none;">--}}
                            {{--<span class="switchery switchery-default" style="background-color: rgb(78, 157, 230);--}}
                            {{--border-color: rgb(78, 157, 230); box-shadow: rgb(78, 157, 230) 0px 0px 0px 16px inset;--}}
                            {{--transition: border 0.4s ease 0s, box-shadow 0.4s ease 0s, background-color 1.2s ease 0s;">--}}
                            {{--<small style="left: 20px; background-color: rgb(255, 255, 255); transition: background-color 0.4s ease 0s, left 0.2s ease 0s;"></small></span><label>بعد</label>--}}
                            {{--</div>--}}

                            {{--<div class="mt-25 form-group">--}}
                                {{--<label for="problem_history">New</label>--}}
                                {{--<input name="problem_history" type="checkbox" value="true" checked="checked" class="js-switch js-switch-1"  data-color="#76c880" data-secondary-color="#ed6f56"{{ (old('problem_history') == '0') ? 'checked' : ''}}/>--}}
                                {{--<label for="problem_history"> Old </label>--}}
                            {{--</div>--}}



                            {{--<div class="form-group">--}}
                                {{--<label for="machine_request_description">وصف المشكله </label>--}}
                                {{--<textarea type="text" name="machine_request_description" class="form-control input-lg" value="" style="resize: none">{{old('machine_request_description')}}</textarea>--}}
                            {{--</div>--}}


                            {{--<div class="form-group col-md-12">--}}
                                {{--<label class="control-label mb-10ext-right"> المرفقات </label>--}}
                                {{--<div class="fileinput fileinput-new input-group" data-provides="fileinput">--}}
                                    {{--<div class="form-control" data-trigger="fileinput"><i--}}
                                                {{--class="glyphicon glyphicon-file fileinput-exists"></i> <span--}}
                                                {{--class="fileinput-filename"></span></div>--}}
                                    {{--<span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i--}}
                                                {{--class="fa fa-upload"></i> <span class="fileinput-new btn-text">Choose Photo </span>--}}
                                        {{--<input type="file" name="request_attachment"--}}
                                               {{--value="{{old('requet_attachment')}}">--}}
                                    {{--</span> <a href="#"--}}
                                               {{--class="input-group-addon btn btn-danger btn-anim fileinput-exists"--}}
                                               {{--data-dismiss="fileinput"><i class="fa fa-trash"></i><span--}}
                                                {{--class="btn-text"> Remove</span></a>--}}
                                {{--</div>--}}
                            {{--</div>--}}

                            {{--<div class="form-group pt-30 col-md-3">--}}
                                {{--<button request="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button">--}}
                                    {{--طلب--}}
                                {{--</button>--}}
                            {{--</div>--}}

                        {{--</form>--}}
                    {{--</div>--}}
                {{--</div>--}}
            {{--</div>--}}
        {{--</div>--}}
    {{--</div>--}}
    {{--        End of create request         --}}


    {{--      *******************************************         --}}
    {{--<div class="col-sm-12">--}}
        {{--<div class="panel panel-default border-panel card-view">--}}
            {{--<div class="panel-heading">--}}
                {{--<div class="pull-left">--}}
                    {{--<h6 class="panel-title txt-dark"> الطلبات </h6>--}}
                {{--</div>--}}
                {{--<div class="clearfix"></div>--}}
            {{--</div>--}}
            {{--<br>--}}
            {{--<div class="panel-wrapper collapse in">--}}
                {{--<div class="panel-body">--}}
                    {{--<div class="table-wrap">--}}
                        {{--<div class="table-responsive">--}}
                            {{--<table id="datable_1"--}}
                                   {{--class="table table-condensed table-hover table-bordered display txt-center">--}}
                                {{--<thead class="bg-primary txt-light">--}}
                                {{--<tr>--}}
                                    {{--<th>#</th>--}}
                                    {{--<th>رقم الطلب</th>--}}
                                    {{--<th>اسم الماكينه</th>--}}
                                    {{--<th>اضيف بواسطة</th>--}}
                                    {{--<th> حالة المشكله</th>--}}
                                    {{--<th> حالة الطلب</th>--}}
                                    {{--<th> صورة الماكينه</th>--}}
                                    {{--<th> لم يتم التصليح</th>--}}
                                    {{--<th>الخيارات</th>--}}
                                {{--</tr>--}}
                                {{--</thead>--}}
                                {{--<tbody>--}}

                                {{--@forelse( $orders as $order )--}}
                                    {{--<tr>--}}
                                        {{--<td>{{$loop->iteration}}</td>--}}
                                        {{--<td>{{$order->request_number}}</td>--}}
                                        {{--<td>{{$order->machine->machine_description}}</td>--}}
                                        {{--<td>{{$order->users->name}}</td>--}}
                                        {{--<td>--}}
                                            {{--@if($order->problem_history == 1 )--}}
                                                {{--<i>New</i>--}}
                                            {{--@else--}}
                                                {{--<i>Old</i>--}}
                                            {{--@endif--}}
                                        {{--</td>--}}

                                        {{--<td class="">--}}
                                            {{--@if($order->status == 0 && $order->is_accept == 0)--}}
                                                {{--<span class="label label-default font-15 bold status">Under Review</span>--}}
                                            {{--@elseif($order->status == 1 && $order->is_accept == 0)--}}
                                                {{--<span class="label label-success font-15 bold status">Accepted</span>--}}
                                            {{--@elseif($order->status == 1 && $order->is_accept == 1)--}}
                                                {{--<span class="label label-info font-15 bold status">Finished</span>--}}
                                            {{--@elseif ($order->status == 0 && $order->is_accept == 1)--}}
                                                {{--<span class="label label-danger font-15 bold status">Rejected</span>--}}
                                            {{--@endif--}}
                                        {{--</td>--}}

                                        {{--<td>--}}
                                            {{--<div class="col-md-6 offset-md-3 book-desc">--}}
                                                {{--<div class="card">--}}
                                                    {{--<img class="card-img-top"--}}
                                                         {{--src="{{ config('app.url').Storage::url($order->request_attachment) }}"--}}
                                                         {{--class="img-thumbnail" style="width: 80px;">--}}
                                                {{--</div>--}}
                                            {{--</div>--}}
                                        {{--</td>--}}

                                        {{--<td>--}}

                                            {{--<form class="btn-group" method="post"--}}
                                                  {{--action="{{url('/maintenance')}}/requests/reopen/{{$order->id}}">--}}
                                                {{--{{ method_field('PUT') }}--}}
                                                {{--{{ csrf_field() }}--}}
                                                {{--<div class="btn-group-sm">--}}
                                                    {{--<button type="submit" class="btn btn-danger">اعادة فتح طلب الصيانه--}}
                                                    {{--</button>--}}
                                                {{--</div>--}}
                                            {{--</form>--}}
                                        {{--</td>--}}

                                        {{--<td>--}}
                                            {{--<a href="{{url('/maintenance')}}/requests/{{$order->id}}/edit">--}}
                                                {{--<button class="btn btn-success btn-icon-anim btn-square btn-xsm">--}}
                                                    {{--<i class="fa fa-pencil"></i>--}}
                                                {{--</button>--}}
                                            {{--</a>--}}
                                            {{--<form class="inline-block frm_del_vClassification" method="post"--}}
                                                  {{--action="{{url('/maintenance')}}/requests/{{$order->id}}/">--}}
                                                {{--@csrf--}}
                                                {{--@method('DELETE')--}}
                                                {{--<button type="button"--}}
                                                        {{--class="btn btn-danger btn-icon-anim btn-square btn-xsm result">--}}
                                                    {{--<i class="fa fa-trash"></i>--}}
                                                {{--</button>--}}
                                            {{--</form>--}}
                                        {{--</td>--}}
                                        {{--<td>--}}
                                        {{--<form class="btn-group" method="post" action="{{url('/maintenance')}}/requests/manager_approve/{{$order->id}}" >--}}
                                        {{--{{ method_field('PUT') }}--}}
                                        {{--{{ csrf_field() }}--}}
                                        {{--<div class="btn-group-sm">--}}
                                        {{--<button type="submit" class="btn btn-danger"><i class="fa fa-check">هل توافق على طلب الصيانه</i></button>--}}
                                        {{--</div>--}}
                                        {{--</form><br><br>--}}
                                        {{--<form class="btn-group" method="post" action="{{url('/maintenance')}}/requests/manager_reject/{{$order->id}}" >--}}
                                        {{--{{ method_field('PUT') }}--}}
                                        {{--{{ csrf_field() }}--}}
                                        {{--<div class="btn-group-sm">--}}
                                        {{--<button type="submit" class="btn btn-danger"><i class="fa fa-check">رفض طلب الصيانه</i></button>--}}
                                        {{--</div>--}}
                                        {{--</form>--}}
                                        {{--</td>--}}
                                        {{--<td>--}}
                                        {{--<form class="btn-group" method="post"   action="{{url('/maintenance')}}/requests/request_status/{{$order->id}}" >--}}
                                        {{--{{ method_field('PUT') }}--}}
                                        {{--{{ csrf_field() }}--}}
                                        {{--<div class="btn-group-sm">--}}
                                        {{--<button type="submit" class="btn btn-danger">تم تصليح الماكينه</button>--}}
                                        {{--</div>--}}
                                        {{--</form>--}}
                                        {{--</td>--}}

                                    {{--</tr>--}}
                                {{--@empty--}}
                                {{--@endforelse--}}
                                {{--</tbody>--}}
                            {{--</table>--}}

                        {{--</div>--}}
                    {{--</div>--}}
                {{--</div>--}}
            {{--</div>--}}
        {{--</div>--}}
    {{--</div>--}}
{{--@endsection--}}

{{--@section('addScripts')--}}
    {{--<script>--}}
        {{--$(document).ready(function () {--}}
            {{--$('button.result').click(function () {--}}
                {{--var clickedButton = $(this);--}}
                {{--swal({--}}
                    {{--title: "هل تريد حقا حذف العنصر ؟",--}}
                    {{--text: "سيتم حذف العنصر نهائيا من النظام",--}}
                    {{--type: "warning",--}}
                    {{--showCancelButton: true,--}}
                    {{--dangerMode: true,--}}
                    {{--confirmButtonText: "حذف العنصر",--}}
                    {{--cancelButtonText: "إلغاء",--}}
                    {{--closeOnConfirm: false--}}
                {{--}, function (isConfirmed) {--}}
                    {{--if (isConfirmed) {--}}
                        {{--clickedButton.closest('form').submit();--}}
                    {{--} else {--}}
                        {{--return false;--}}
                    {{--}--}}
                {{--});//end of swal notification--}}
            {{--});--}}

            {{--$('.js-switch-1').each(function() {--}}
                {{--new Switchery($(this)[0], $(this).data());--}}
            {{--});--}}

        {{--});--}}


    {{--</script>--}}

{{--@endsection--}}
