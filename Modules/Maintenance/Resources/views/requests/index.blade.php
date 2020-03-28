@extends('layouts.main')
<head>
    <meta name="csrf-token" content="{{csrf_token()}}">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css"/>
    <link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
    <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
</head>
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
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1"
                       aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix"></div>
            </div>
            <div id="collapse_1" class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="form-wrap">
                        <form action="/maintenance/requests" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('POST')

                            <div class="form-group">
                                <label for="">رقم الطلب </label>
                                <input type="number" name="request_number" class="form-control input-sm "
                                       value="{{old('request_number')}}">
                            </div>
                            <div class="form-group">
                                <label for="">اسم الماكينه </label>
                                <select name="maintenance_machine_id" id="maintenance_machine_id" class="select2"
                                        style="direction: ltr">
                                    <option value="">Choose machine that have a problem</option>
                                    @foreach($user_machines as $machine)
                                        <option value="{{$machine->id}}">{{$machine->machines->machine_description}}</option>
                                    @endforeach
                                </select>
                                {{--<input type="text" name="machine_request_description"  class="form-control input-sm" value="{{old('machine_name_description')}}" >--}}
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
                                <label for="">وصف المشكله </label>
                                <textarea type="text" name="machine_request_description" class="form-control input-lg"
                                          value="{{old('machine_request_description')}}"
                                          style="resize: none"></textarea>
                            </div>


                            <div class="form-group col-md-12">
                                <label class="control-label mb-10ext-right"> المرفقات </label>
                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                    <div class="form-control" data-trigger="fileinput"><i
                                                class="glyphicon glyphicon-file fileinput-exists"></i> <span
                                                class="fileinput-filename"></span></div>
                                    <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i
                                                class="fa fa-upload"></i> <span class="fileinput-new btn-text">Choose Photo </span>
                                        <input type="file" name="request_attachment"
                                               value="{{old('requet_attachment')}}">
                                    </span> <a href="#"
                                               class="input-group-addon btn btn-danger btn-anim fileinput-exists"
                                               data-dismiss="fileinput"><i class="fa fa-trash"></i><span
                                                class="btn-text"> Remove</span></a>
                                </div>
                            </div>

                            <div class="form-group pt-30 col-md-3">
                                <button request="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button">
                                    طلب
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{--        End of create request         --}}


    {{--      *******************************************         --}}
    <div class="col-sm-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark"> الطلبات </h6>
                </div>
                <div class="clearfix"></div>
            </div>
            <br>
            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table id="datable_1"
                                   class="table table-condensed table-hover table-bordered display txt-center">
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                    <th>رقم الطلب</th>
                                    <th>رقم الطلب</th>
                                    <th>اضيف بواسطة</th>
                                    <th>رقم الطلب</th>
                                    <th> حالة الطلب</th>
                                    <th> حالة الطلب</th>
                                    <th>رقم الطلب</th>
                                    <th>رقم الطلب</th>

                                    <th> حالة الطلب</th>
                                    <th>رقم الطلب</th>


                                </tr>
                                </thead>
                                <tbody>

                                @forelse( $orders as $order )
                                    <tr>
                                        <td>{{$loop->iteration}}</td>

                                        <td>{{$order->request_number}}</td>
                                        <td>{{$order->machines->machine_description}}</td>
                                        <td>{{$order->users->name}}</td>
                                        <td>{{$order->problem_history}}</td>


                                        <td class="">
                                            @if($order->status == 0 && $order->is_accept == 0)
                                            <span class="label label-default font-15 bold status" >Under Review</span>
                                                @elseif($order->status == 1 && $order->is_accept == 0)
                                                <span class="label label-success font-15 bold status" >Accepted</span>
                                                @elseif($order->status == 1 && $order->is_accept == 1)
                                                <span class="label label-info font-15 bold status">Finished</span>
                                                @elseif ($order->status == 0 && $order->is_accept == 1)
                                                <span class="label label-danger font-15 bold status">Rejected</span>
                                                @endif
                                        </td>

                                        <td>
                                            <div class="col-md-6 offset-md-3 book-desc">
                                                <div class="card">
                                                    <img class="card-img-top"
                                                         src="{{ Storage::url($order->request_attachment) }}"
                                                         class="img-thumbnail" style="width: 80px;">
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <a href="/maintenance/requests/{{$order->id}}/edit">
                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                    <i class="fa fa-pencil"></i>
                                                </button>
                                            </a>
                                            <form class="inline-block frm_del_vClassification" method="post"
                                                  action="/maintenance/requests/{{$order->id}}/">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                        class="btn btn-danger btn-icon-anim btn-square btn-xsm result">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                        <td>



                                            <form class="btn-group" method="post" action="/maintenance/requests/manager_approve/{{$order->id}}" >
                                                    {{ method_field('PUT') }}
                                                    {{ csrf_field() }}
                                                    <div class="btn-group-sm">
                                                        <button type="submit" class="btn btn-danger"><i class="fa fa-check">هل توافق على طلب الصيانه</i></button>
                                                    </div>
                                                </form><br><br>

                                                <form class="btn-group" method="post" action="/maintenance/requests/manager_reject/{{$order->id}}" >
                                                    {{ method_field('PUT') }}
                                                    {{ csrf_field() }}
                                                    <div class="btn-group-sm">
                                                        <button type="submit" class="btn btn-danger"><i class="fa fa-check">رفض طلب الصيانه</i></button>
                                                    </div>
                                                </form>



                                        </td>
                                        <td>

                                            <form class="btn-group" method="post"   action="/maintenance/requests/request_status/{{$order->id}}" >
                                                {{ method_field('PUT') }}
                                                {{ csrf_field() }}
                                                <div class="btn-group-sm">
                                                    <button type="submit" class="btn btn-danger">تم تصليح الماكينه</button>
                                                </div>
                                            </form>
                                        </td>
                                        <td>

                                            <form class="btn-group" method="post"   action="/maintenance/requests/reopen/{{$order->id}}" >
                                                {{ method_field('PUT') }}
                                                {{ csrf_field() }}
                                                <div class="btn-group-sm">
                                                    <button type="submit" class="btn btn-danger">اعادة فتح طلب الصيانه</button>
                                                </div>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                @endforelse
                                </tbody>
                            </table>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('addScripts')
    <script>
        $(document).ready(function () {
            $('button.result').click(function () {
                var clickedButton = $(this);
                swal({
                    title: "هل تريد حقا حذف العنصر ؟",
                    text: "سيتم حذف العنصر نهائيا من النظام",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "حذف العنصر",
                    cancelButtonText: "إلغاء",
                    closeOnConfirm: false
                }, function (isConfirmed) {
                    if (isConfirmed) {
                        clickedButton.closest('form').submit();
                    } else {
                        return false;
                    }
                });//end of swal notification
            });
        });

    </script>

@endsection
