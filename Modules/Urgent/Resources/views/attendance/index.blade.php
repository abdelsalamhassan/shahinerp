@extends('layouts.main')
@section('addStyles')
    <!-- Bootstrap Dropzone CSS-->
    <link href="{{ asset('vendors/bower_components/dropzone/dist/dropzone.css') }}" rel="stylesheet" type="text/css">
@endsection

@section('pageContent')

  

    <!-- Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Upload Files</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="">
                            <form action="attendance" class="dropzone" id="my-awesome-dropzone">
                                @csrf
                                @method('POST')
                                <div class="fallback">
                                    <input  name="file" type="file" multiple />
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Row -->
                                 {{--Start Unit Index --}}
    <div class="col-sm-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">Attendance Files</h6>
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
                                                <input type="hidden" name="attendanceFile" value="{{$file->getRealPath()}}">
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
    <script src="{{asset('vendors/bower_components/dropzone/dist/dropzone.js')}}"></script>
    <script src="{{asset('dist/js/dropzone-data.js')}}"></script>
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