@extends('layouts.main')

@section('pageContent')

        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.create_work_location')}}</h6>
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

                            <form action="{{url('/maintenance')}}/location" method="POST" >
                                @csrf
                                @method('POST')

                                <div class="form-group">
                                    <label for="">{{__('maintenance::maintenance.ar_name')}}</label>
                                    <input type="text" name="ar_name" class="form-control input-sm" value="{{old('ar_name')}}" >
                                </div>
                                <div class="form-group">
                                    <label for="">{{__('maintenance::maintenance.en_name')}}</label>
                                    <input type="text" name="en_name"  class="form-control input-sm" value="{{old('en_name')}}">
                                </div>
                                 <div class="form-group">
                                    <label for="">{{__('maintenance::maintenance.code')}}</label>
                                    <input type="text" name="code"  class="form-control input-sm" value="{{old('code')}}">
                                </div>
                                <div class="form-gro">
                                    <label for=""> {{__('maintenance::maintenance.note')}}</label>
                                    <textarea type="text" class="form-control input-sm" name="note" value="{{old('note')}}"></textarea>
                                </div>

                                <div class="form-group pt-30 col-md-2">
                                    <button type="submit" class="glyphicon glyphicon-plus btn btn-primary "> {{__('maintenance::maintenance.add')}}</button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>

              {{--End Of Location Create --}}


                                         {{--Start Location Index --}}
    <div class="col-sm-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.locations')}}</h6>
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
                                    <th>{{__('maintenance::maintenance.ar_name')}}</th>
                                    <th>{{__('maintenance::maintenance.en_name')}}</th>
                                    <th>{{__('maintenance::maintenance.note')}}</th>
                                    <th>{{__('maintenance::maintenance.options')}}</th>
                                </tr>
                                </thead>

                                <tbody>
                                @forelse($locations as $location)
                                    <tr>
                                           <td>{{$loop->iteration}}</td>
                                            <td>{{$location->ar_name}}</td>
                                            <td>{{$location->en_name}}</td>
                                            <td>{{$location->note}}</td>
                                        <td>

                                            <a href="{{url('/maintenance')}}/location/{{$location->id}}/edit">
                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                    <i class="fa fa-pencil"></i>
                                                </button>
                                            </a>
                                            <form class="inline-block frm_del_vClassification" method="post" action="{{url('/maintenance')}}/location/{{$location->id}}">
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
 {{--End Of Storage Index--}}

    @endsection

@section('addCustomScripts')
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
