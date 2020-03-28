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
                        <form action="/maintenance/requests/{{$order->id}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('POST')

                            <div class="form-group">
                                <label for="">رقم الطلب  </label>
                                <input type="number" name="request_number" class="form-control input-sm " value="{{$order->request_number}}">
                            </div>
                            <div class="form-group">
                                <label for="">اسم الماكينه </label>
                                <select name="maintenance_machine_id" id="maintenance_machine_id" class="select2" style="direction: ltr">
                                    <option value="">Choose machine that have a problem</option>
                                    @foreach($user_machines as $machine)
                                        <option value="{{$machine->id}}" {{$machine->id == $order->maintenance_machine_id ? 'selected' :'' }}> {{$machine->machines->machine_description}}</option>
                                    @endforeach
                                </select>
                            </div>
                            @php
                                $problem_history = array('new' , 'old')
                            @endphp
                            <div class="form-group">
                                <label for="">
                                    @foreach ($problem_history as $type)
                                        <label>
                                            <input type="checkbox" name="problem_history" value="{{$type}}">
                                            {{$type}}
                                        </label>
                                @endforeach
                            </div>
                            <div class="form-group">
                                <label for="">وصف المشكله  </label>
                                <textarea type="text" name="machine_request_description"  class="form-control input-lg" value="" style="resize: none">{{$order->machine_request_description}}</textarea>
                            </div>


                            <div class="form-group col-md-12">
                                <label class="control-label mb-10ext-right">  المرفقات </label>
                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                    <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                    <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">Choose Photo </span>
                                        <input type="file" name="request_attachment" value="{{$order->requet_attachment}}" >

                                    </span> <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> Remove</span></a>
                                </div>
                                <div class="col-md-6 offset-md-3 book-desc">
                                    <div class="card">
                                        <img class="card-img-top" src="{{ Storage::url($order->request_attachment) }}" class="img-thumbnail image-preview" style="width: 100px;">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group pt-30 col-md-3">
                                <button request="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button"> تعديل </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{--        End of edit request         --}}


@endsection
