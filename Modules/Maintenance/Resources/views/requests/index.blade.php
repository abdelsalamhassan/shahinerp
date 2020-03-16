@extends('layouts.main')

@section('pageContent')

    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">إضافة صنف جديد</h6>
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
                        <form action="/maintenance/requests" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('POST')

                            <div class="form-group">
                                <label for="">رقم الطلب  </label>
                                <input type="number" name="request_number" class="form-control input-sm " value="{{old('request_number')}}">
                            </div>
                            <div class="form-group">
                                <label for="">#</label>
                                <input type="text" name="problem_histroy"  class="form-control input-sm" value="{{old('problem_histroy')}}" >
                            </div>
                            <div class="form-group">
                                <label for="">رقم مقدم الطلب </label>
                                <input type="number" name="client_punch_number" class="form-control input-sm " value="{{old('client_punch_number')}}">
                            </div>
                            <div class="form-group">
                                <label for="">اسم الماكينه </label>
                                <input type="text" name="machine_request_description"  class="form-control input-sm" value="{{old('machine_name_description')}}" >
                            </div>



                            <div class="form-group">
                                <label for="">وصف المشكله  </label>
                                <textarea type="text" name="request_note"  class="form-control input-sm" value="{{old('request_note')}}" ></textarea>
                            </div>


                            <div class="form-group col-md-12">
                                <label class="control-label mb-10ext-right">  المرفقات </label>
                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                    <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                    <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">Choose Photo </span>
                                        <input type="file" name="request_attachment" value="{{old('requet_attachment')}}" >
                                    </span> <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> Remove</span></a>
                                </div>
                            </div>


                            {{--<div class="form-group col-md-5">--}}
                                {{--<label class="control-label mb-10 text-left">  اسم المكاينه  </label>--}}
                                {{--<select name="maintenance_machine_id" id="maintenance_machine_id" required class="select2 maintenance_machine_id" style="direction: ltr" >--}}
                                    {{--<option> Pick One  </option>--}}
                                    {{--@forelse($machines as $machine)--}}
                                        {{--<option value="{{$machine->id}}" @if($machine->id == old('maintenance_type_id')) selected @endif>{{$machine->machine_description}}</option>--}}
                                    {{--@empty--}}
                                    {{--@endforelse--}}
                                {{--</select>--}}
                            {{--</div>--}}
                            {{--End of request Type--}}
                            <div class="form-group pt-30 col-md-3">
                                <button request="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button"> طلب </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{--        End of create request         --}}
@endsection