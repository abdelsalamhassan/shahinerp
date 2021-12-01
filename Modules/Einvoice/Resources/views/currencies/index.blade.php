@extends('layouts.main')

@section('pageContent')

    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">Add New Currency</h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix"></div>
            </div>
            <div id="collapse_1" class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="form-wrap">
                        <form action="{{ url('/einvoice') }}/currencies" method="POST">
                            @csrf
                            @method('POST')

                            <div class="row">


                            </div>
                            <div class="row">
                                <div class="form-group col-md-4">
                                    <label for="code_ar">Code Ar</label>
                                    <input type="text" name="code_ar" class="form-control input-sm"
                                        value="{{ old('code_ar') }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="code_en">Code En</label>
                                    <input type="text" name="code_en" class="form-control input-sm"
                                        value="{{ old('code_en') }}">
                                </div>


                                <div class="form-group col-md-4">
                                    <label for="name_ar">Name Ar</label>
                                    <input type="text" name="name_ar" class="form-control input-sm"
                                        value="{{ old('name_ar') }}">
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-4">
                                    <label for="name_en">Name En</label>
                                    <input type="text" name="name_en" class="form-control input-sm"
                                        value="{{ old('name_en') }}">
                                </div>

                                  <div class="form-group col-md-4">
                                <label>Choose type</label>
                                <select name="is_default" id="is_default" required class="select2"
                                    style="direction: ltr">
                                    <option value="0"> Not Default</option>
                                    <option value="1">Default</option>


                                </select>
                            </div>
                            <div class="form-group pt-20  col-md-2">
                                <button type="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button"> Add
                                </button>
                            </div>
                            </div>





                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>



  <div class="col-sm-12">

        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">Currencies </h6>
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
                                    <th>Code Ar</th>
                                    <th>Code En</th>
                                    <th>Name Ar</th>
                                    <th>Name En</th>
                                    <th>Type</th>
                                    {{-- <th>Added By</th> --}}
                                    <th>Options</th>
                                </tr>
                                </thead>

                                <tbody>
                                @forelse($currencies as $currency)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                       <td>{{$currency-> code_ar}}</td>
                                        <td>{{$currency->code_en }}</td>
                                        <td>{{$currency-> name_ar}}</td>
                                        <td>{{$currency-> name_en}}</td>
                                        <td>
                                              @if ($currency->is_default == 1)
                                                      {{"Default"}}
                                                      @else
                                                      {{"Not Default"}}
                                              @endif
                                        </td>
                                        {{-- <td>{{$currency->user->name }}</td> --}}


                                        <td>

                                            <a href="{{url('/einvoice')}}/currencies/{{$currency->id}}/edit">
                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                    <i class="fa fa-pencil"></i>
                                                </button>
                                            </a>
                                            <form class="inline-block frm_del_vClassification" method="post" action="{{url('/einvoice')}}/currencies/{{$currency->id}}">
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


@stop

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
    @stop

