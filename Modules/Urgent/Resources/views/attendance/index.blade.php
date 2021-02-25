@extends('layouts.main')

@section('pageContent')

   {{--@include('maintenance::layouts._error')--}}
    {{--Create New Unit --}}
    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark"> Upload Files</h6>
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
                        <form action="{{url('/urgent')}}/attendance/store" method="POST" enctype='multipart/form-data'>
                            @csrf
                            @method('POST')

                            <div class="form-group col-md-12 verify">
                                <label class="control-label mb-10ext-right"></label>
                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                    <div class="form-control" data-trigger="fileinput"><i
                                            class="glyphicon glyphicon-file fileinput-exists"></i> <span
                                            class="fileinput-filename"></span></div>
                                    <span class="input-group-addon fileupload btn btn-danger btn-anim btn-file"><i
                                            class="fa fa-upload"></i> <span class="fileinput-new btn-text">Choose File </span>
                                    <input type="file" name="file[]" multiple>
                                    </span> 
                                        <a href="#"
                                           class="input-group-addon btn btn-danger btn-anim fileinput-exists"
                                           data-dismiss="fileinput"><i class="fa fa-trash"></i><span
                                           class="btn-text"> Remove</span>
                                        </a>
                                </div>
                                
                            </div>
                            <input type="file" name="file[]" id="file" multiple>


                            <div class="form-group pt-30 col-md-2">
                                <input type='submit' name='submit' value='Upload'>

                                <button type="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button" value='Upload'> {{__('maintenance::maintenance.add')}}</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
                                 {{--Start Unit Index --}}
    <div class="col-sm-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.units')}}</h6>
                </div>
                <div class="clearfix"></div>
            </div><br>
            {{--<div>--}}
            {{--<button class="btn btn-primary "><a href="units/create">Add new unit</a></button>--}}
            {{--</div>--}}
            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                    <th>{{__('urgent::urgent.name')}}</th>
                                    <th>{{__('urgent::urgent.options')}}</th>
                                </tr>
                                </thead>

                                <tbody>
                                @forelse($files as $file)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$file->getFileName()}}</td>
                                        <td>

                                            
                                            <form class="inline-block frm_del_vClassification" method="post" action="{{url('/urgent')}}/attendanceData">
                                                @csrf
                                                @method('POST')
                                                <input type="hidden" value="{{$file->getRealPath()}}">
                                                <button type="button" class="btn btn-info btn-icon-anim btn-square btn-xsm result">
                                                    <i class="fa fa-upload"></i>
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
    {{--End Of unit Index--}}


@endsection

@section('addScripts')
    <script>
        $(document).ready(function(){
            $('button.result').click(function(){
                var clickedButton = $(this);
                swal({
                    title: "Are You Sure You Need To Upload Data ?",
                    text: "We Will Upload All Data",
                    type: "info",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "Upload",
                    cancelButtonText: "Cancel",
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