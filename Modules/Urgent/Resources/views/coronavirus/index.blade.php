@extends('layouts.main')
<style>
    /* Container needed to position the button. Adjust the width as needed */
    .container {
        position: relative;
        width: 50%;
    }

    /* Make the image responsive */
    .container img {
        width: 100%;
        height: auto;
    }

    /* Style the button and place it in the middle of the container/image */
    .container .btn {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        -ms-transform: translate(-50%, -50%);
        background-color: #555;
        color: white;
        font-size: 16px;
        padding: 12px 24px;
        border: none;
        cursor: pointer;
        border-radius: 5px;
    }

    .container .btn:hover {
        background-color: black;
    }
</style>
@section('pageContent')

    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">#  </h6>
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
                        <form action="/urgent/corona" method="POST"  enctype="multipart/form-data">
                            @csrf
                            @method('POST')

                            <div class="form-group">
                                <label for="">رقم الموظف</label>
                                <input type="number" name="employee_id" class="form-control input-sm" value="{{old('employee_id')}}" >
                            </div>
                            {{--<div class="form-group col-md-6">--}}
                                {{--<label for="">رقم الاقامه</label>--}}
                                {{--<input type="number" name="aqama_number" class="form-control input-sm" value="{{old('aqama_number')}}" >--}}
                            {{--</div>--}}
                            <div class="form-group col-md-12 verify" >
                                <label class="control-label mb-10ext-right">  مرفق الاجازه المرضيه</label>
                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                    <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                    <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">Choose Photo </span>
                                        <input type="file" name="sick_leave" value="{{old('sick_leave')}}" >
                                    </span> <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> Remove</span></a>
                                </div>
                            </div>
                            <div class="form-group col-md-12 verify">
                                <label class="control-label mb-10ext-right"> مرفق الاجازه المرضيه </label>
                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                    <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                    <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">Choose Photo </span>
                                        <input type="file" name="annual_vacation" value="{{old('annual_vacation')}}" >
                                    </span> <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> Remove</span></a>
                                </div>
                            </div>


                            <div class="form-group pt-30 col-md-2">
                                <button type="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button"> اضافة</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{--Start Index --}}



    <div class="col-sm-12">

        <div class="panel panel-default border-panel card-view">
            <div class="pull-right">
                <form class="btn-group" method="get" action="/urgent/downloadExcel/">
                    {{ method_field('GET') }}
                    {{ csrf_field() }}
                    <div class="btn-group-sm">
                        <button type="submit" class="btn btn-primary "> download excel file</button>
                    </div>
                </form>
            </div>

            <div class="panel-heading">

                <div class="pull-left">
                    <h6 class="panel-title txt-dark"> # </h6>
                </div>
                <div class="clearfix"></div>
            </div><br>

            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                    <th>رقم الموظف</th>
                                    <th>اسم الموظف </th>
                                    <th>الأجازه المرضيه</th>
                                    <th>الأجازه السنويه </th>
                                    <th>الخيارات</th>

                                </tr>
                                </thead>

                                <tbody>
                                @forelse($viruses as $viruse)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$viruse->employee->employee_id}}</td>
                                        <td>{{$viruse->employee->employee_name_ar}}</td>
                                        <td>


                                            <div class="col-md-4 offset-md-3 book-desc" >

                                                {{--<img class="card-img-top" src="{{ Storage::url($viruse->sick_leave) }}" class="img-thumbnail" style="width: 80px;" dwonload>--}}
                                                <a  class="btn btn-default btn-square btn-sm btn-icon-anim" href="{{ Storage::url($viruse->sick_leave) }}" download="" title="تحميل الاجازه المرضيه" ><i class="fa fa-download"></i></a>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="col-md-4 offset-md-3 book-desc">
                                                {{--<div class="card">--}}

                                                    {{--<img class="card-img-top" src="{{ Storage::url($viruse->annual_vacation) }}" class="img-thumbnail" style="width: 80px;">--}}
                                                    {{--</a>--}}
                                                    <a class="btn btn-default btn-square btn-sm btn-icon-anim" href="{{ Storage::url($viruse->annual_vacation) }}" download="" title="تحميل الأجازه السنويه" ><i class="fa fa-download"></i></a>
                                                {{--</div>--}}
                                            </div>
                                        </td>

                                        <td>
                                            <div>
                                            <form class="inline-block frm_del_vClassification" method="post" action="/urgent/corona/hrAproval/{{$viruse->id}}">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-success btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                    <i class="fa fa-check"></i>
                                                </button>
                                            </form>

                                            <form class="inline-block frm_del_vClassification" method="post" action="/urgent/corona/{{$viruse->id}}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                            </div>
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
    {{--End Of unit Index--}}

@endsection

@section('addScripts')
    <script>
        $(document).ready(function(){
            $('button.result').click(function(){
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
                }, function(isConfirmed){
                    if(isConfirmed){
                        clickedButton.closest('form').submit();
                    }else{
                        return false;
                    }
                });
            });
        });
    </script>
@endsection
