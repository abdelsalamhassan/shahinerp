@extends('layouts.main')

@section('pageContent')
    {{--@include('maintenance::layouts._error')--}}
    {{--Create New type --}}
    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.add_new_type')}} </h6>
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
                        <form action="{{url('/maintenance')}}/types" method="POST" >
                            @csrf
                            @method('POST')

                            <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.arabic_type_name')}}</label>
                                <input type="text" name="type_name_ar" class="form-control input-sm" value="{{old('type_name_ar')}}" required>
                            </div>
                            <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.english_type_name')}}</label>
                                <input type="text" name="type_name_en"  class="form-control input-sm" value="{{old('type_name_en')}}" required>
                            </div>


                            <div class="form-group pt-30 col-md-2">
                                <button type="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button"> {{__('maintenance::maintenance.add')}}</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
                                 {{--Start type Index --}}
    <div class="col-sm-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark"> {{__('maintenance::maintenance.types')}} </h6>
                </div>
                <div class="clearfix"></div>
            </div><br>
            {{--<div>--}}
            {{--<button class="btn btn-primary "><a href="types/create">Add new type</a></button>--}}
            {{--</div>--}}
            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                    <th>{{__('maintenance::maintenance.arabic_type_name')}}</th>
                                    <th>{{__('maintenance::maintenance.english_type_name')}} </th>
                                    <th>{{__('maintenance::maintenance.options')}}</th>
                                </tr>
                                </thead>

                                <tbody>
                                @forelse($types as $type)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$type->type_name_ar}}</td>
                                        <td>{{$type->type_name_en}}</td>
                                        <td>

                                            <a href="{{url('/maintenance')}}/types/{{$type->id}}/edit">
                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                    <i class="fa fa-pencil"></i>
                                                </button>
                                            </a>
                                            <form class="inline-block frm_del_vClassification" method="post" action="{{url('/maintenance')}}/types/{{$type->id}}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm destroy">
                                                    <i class="fa fa-trash"></i>
                                                </button>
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
    {{--End Of type Index--}}


@endsection

@section('addScripts')
    <script>
        $(document).ready(function(){
            $('body').on('click','button.destroy',function () {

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
