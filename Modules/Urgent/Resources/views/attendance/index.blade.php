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
                    <div class="pull-right">
                        <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <!-- Row -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="panel panel-default card-view pa-0">
                                    <div class="panel-wrapper collapse in">
                                        <div class="panel-body pa-0">
                                            <div class="">
                                                <div class="col-lg-3 col-md-4 file-directory pa-0">
                                                    <div class="ibox float-e-margins">
                                                        <div class="ibox-content">
                                                            <div class="file-manager">
                                                                <div class="mt-20 mb-20 ml-15 mr-15">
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
                                                                <div class="pl-15 mb-30">
                                                                    <a href="#" class="file-control active">All</a>
                                                                    <a href="#" class="file-control">Documents</a>
                                                                    <a href="#" class="file-control">Audio</a>
                                                                    <a href="#" class="file-control">Images</a>
                                                                </div>	
                                                                
                                                                <h6 class="mb-10 pl-15">Folders</h6>
                                                                <ul class="folder-list mb-30">
                                                                    <li class="active"><a href=""><i class="zmdi zmdi-folder"></i> Files</a></li>
                                                                    <li><a href=""><i class="zmdi zmdi-folder"></i> Pictures</a></li>
                                                                    <li><a href=""><i class="zmdi zmdi-folder"></i> Web pages</a></li>
                                                                    <li><a href=""><i class="zmdi zmdi-folder"></i> Illustrations</a></li>
                                                                    <li><a href=""><i class="zmdi zmdi-folder"></i> Films</a></li>
                                                                    <li><a href=""><i class="zmdi zmdi-folder"></i> Books</a></li>
                                                                </ul>
                                                                <h6 class="pl-15 mb-10">Tags</h6>
                                                                <ul class="tag-list pl-15 pr-15">
                                                                    <li><a href="">Family</a></li>
                                                                    <li><a href="">Work</a></li>
                                                                    <li><a href="">Home</a></li>
                                                                    <li><a href="">Children</a></li>
                                                                    <li><a href="">Holidays</a></li>
                                                                    <li><a href="">Music</a></li>
                                                                    <li><a href="">Photography</a></li>
                                                                    <li><a href="">Film</a></li>
                                                                </ul>
                                                                <div class="clearfix"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-9 col-md-8 file-sec pt-20">
                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <div class="row">
                                                                
                                                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12  file-box">
                                                                    <a href="#">
                                                                        <div class="file">
                                                                            
                                                                            <div class="icon">
                                                                                <i class="zmdi zmdi-chart"></i>
                                                                            </div>
                                                                            <div class="file-name">
                                                                                Annual report 2016.xls
                                                                                <br>
                                                                                <span>Added: Fab 22, 2016</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /Row -->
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