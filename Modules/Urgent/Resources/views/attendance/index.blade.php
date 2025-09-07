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
                                                                        <form action="attendance" method="POST" class="dropzone" id="my-awesome-dropzone">
                                                                            @csrf
                                                                            @method('POST')
                                                                            <div class="fallback">
                                                                                <input  name="file" type="file" multiple />
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                                <h6 class="mb-10 pl-15">Folders</h6>
                                                                <ul role="tablist" class="folder-list mb-30">
                                                                    <li class="active" role="presentation"><a aria-expanded="true" class="nav-link active" data-toggle="tab" role="tab" id="XMLTab" href="#XML"><i class="zmdi zmdi-folder"></i>Attendance XML</a></li>
                                                                    <li><a  data-toggle="tab" id="JSONTab" class="nav-link" role="tab" href="#JSON" aria-expanded="false"><i class="zmdi zmdi-folder"></i>Attendance JSON</a></li>
                                                                </ul>
                                                                <h6 class="pl-15 mb-10">Tags</h6>
                                                                <ul class="tag-list pl-15 pr-15">
                                                                    <li><a class="nav-link" data-toggle="tab" role="tab" id="XMLTag" href="#XML">XML</a></li>
                                                                    <li><a  data-toggle="tab" id="JSONTag" class="nav-link" role="tab" href="#JSON" aria-expanded="false">JSON</a></li>
                                                                </ul>
                                                                <div class="clearfix"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-9 col-md-8 file-sec pt-20">
                                                    <div class="row">
                                                        <div class="tab-content" id="myTabContent_10">
                                                            <div id="XML" class="tab-pane fade active in" role="tabpanel">
                                                                <div class="row">
                                                                    @if(count($attendanceFiles))
                                                                    <div class="col-md-12">
                                                                        <div class="row">
                                                                            <form action="processing" method="post" class="" id="">
                                                                                @csrf
                                                                                @method('POST')
                                                                                <div class="col-sm-4 col-xs-12 mt-15 col-md-offset-4">
                                                                                    <button class="btn btn-primary btn-rounded btn-block btn-anim"><i class="fa fa-retweet"></i><span class="btn-text">Consume Attendance Data</span></button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                    @endif
                                                                </div>
                                                                <br>
                                                                <div class="row">
                                                                    <div class="col-lg-12">
                                                                        <div class="row">
                                                                            @forelse($attendanceFiles as $attendance)
                                                                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12  file-box">
                                                                                    <a href="#">
                                                                                        <div class="file">
                                                                                            <div class="icon">
                                                                                                <i class="zmdi zmdi-chart"></i>
                                                                                            </div>
                                                                                            <div class="file-name">
                                                                                                {{$attendance->getFileName()}}
                                                                                                <br>
                                                                                                <span>Added: {{date('h d-m-Y',$attendance->getCTime())}}</span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </a>
                                                                                </div>
                                                                            @empty
                                                                            @endforelse
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div id="JSON" class="tab-pane fade" role="tabpanel">
                                                                <div class="row">
                                                                    <div class="col-lg-12">
                                                                        <div class="row">
                                                                            @forelse($jsonFiles as $file)
                                                                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12  file-box">
                                                                                    <a href="#">
                                                                                        <div class="file">
                                                                                            <div class="icon">
                                                                                                <i class="fa fa-file-code-o"></i>
                                                                                            </div>
                                                                                            <div class="file-name">
                                                                                                {{$file->getFileName()}}
                                                                                                <form action="export_excel" method="POST">
                                                                                                    @csrf
                                                                                                    @method('POST')
                                                                                                    <input type="hidden" name="jsonFile" value="{{$file->getFileName()}}">
                                                                                                    <div style="text-align: left;direction: ltr;">
                                                                                                        <label
                                                                                                            for="start_date">Start Date</label>
                                                                                                        <input
                                                                                                            type="date"
                                                                                                            id="start_date"
                                                                                                            name="start_date"
                                                                                                            placeholder="start_date"/>

                                                                                                    </div>
                                                                                                    <div style="text-align: left;direction: ltr;padding-top:5px;padding-left:5px;">
                                                                                                        <label
                                                                                                            for="end_date">End Date</label>
                                                                                                        <input
                                                                                                            type="date"
                                                                                                            id="end_date"
                                                                                                            name="end_date"
                                                                                                            placeholder="end_date"/>
                                                                                                    </div>
                                                                                                    <br />
                                                                                                    <button class="btn btn-default btn-rounded btn-icon left-icon pull-right"> <i class="fa fa-file-excel-o"></i> <span>Export Excel</span></button>
                                                                                                </form>
                                                                                                <br />
                                                                                                <br />
                                                                                                <br />
                                                                                                <form action="export_xml" method="POST">
                                                                                                    @csrf
                                                                                                    @method('POST')
                                                                                                    <input type="hidden" name="jsonFile" value="{{$file->getFileName()}}">
                                                                                                    <div style="text-align: left;direction: ltr;">
                                                                                                        <label
                                                                                                            for="start_date">Start Date</label>
                                                                                                        <input
                                                                                                            type="date"
                                                                                                            id="start_date"
                                                                                                            name="start_date"
                                                                                                            placeholder="start_date"/>

                                                                                                    </div>
                                                                                                    <div style="text-align: left;direction: ltr;padding-top:5px;padding-left:5px;">
                                                                                                        <label
                                                                                                            for="end_date">End Date</label>
                                                                                                        <input
                                                                                                            type="date"
                                                                                                            id="end_date"
                                                                                                            name="end_date"
                                                                                                            placeholder="end_date"/>
                                                                                                    </div>
                                                                                                    <br />
                                                                                                    <button class="btn btn-default btn-rounded btn-icon left-icon pull-right"> <i class="fa fa-file-excel-o"></i> <span>Export XML</span></button>
                                                                                                </form>
                                                                                                <br>
                                                                                                <span>Added: {{date('h d-m-Y',$file->getCTime())}}
                                                                                                </span>
                                                                                            </div>

                                                                                        </div>
                                                                                    </a>
                                                                                </div>
                                                                            @empty
                                                                            @endforelse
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
        {{-- <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Attendance22 Files</h6>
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
                                    @forelse($attendanceFiles as $file)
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
        </div> --}}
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
