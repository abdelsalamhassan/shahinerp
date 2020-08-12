@extends('layouts.main')

@section('pageContent')

    <div class="col-md-12">
        <div class="table-wrap">
                                <div class="table-responsive">
                                    <table class="table table-condensed table-hover table-bordered display txt-center">
                                        <tbody>
                                            <tr>
                                                <th style="width:12%;" class="bg-primary txt-light">{{__('maintenance::maintenance.user')}}</th>
                                                <td style="width:13%;">{{ Auth()->user()->name }}</td>
                                                <th style="width:12%;" class="bg-primary txt-light">{{__('maintenance::maintenance.noRequestsOpen')}}</th>
                                                <td style="width:13%;">{{count($requests)}}</td>
                                                <th style="width:12%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.noRequestsClosed')}}</th>
                                                <td style="width:13%;direction: ltr !important;" >{{ count($requests) }}</td>
                                                <th style="width:12%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.noRequests')}}</th>
                                                <td style="width:13%;">{{count($requests)}}</td>
                                            </tr>
                                          
                                        </tbody>
                                    </table>
                                </div>
                            </div>
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.add_new_request')}}</h6>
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
                        <form action="{{url('/maintenance')}}/requests" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <div class="row">
<<<<<<< HEAD
                                <div class="form-group col-md-6">
                                    <label for="">{{__('maintenance::maintenance.machine_name')}} </label>
                                    <select name="maintenance_machine_id" id="maintenance_machine_id" class="select2"
                                            style="direction: ltr">
                                        <option value="">{{__('maintenance::maintenance.machine_has_problem')}} </option>
                                        @foreach($user_machines as $machine)
                                            <option value="{{$machine->maintenance_machine_id}}"
                                                    @if($machine->maintenance_machine_id == old('maintenance_machine_id')) selected @endif > {{$machine->machine->machine_description}}</option>
                                        @endforeach
                                    </select>
                                </div>     

<<<<<<< HEAD
                                 <div class="form-group col-md-6">
                                    <label class="control-label mb-10ext-right"> {{__('maintenance::maintenance.attachment')}}  </label>
                                    <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                        <div class="form-control" data-trigger="fileinput"><i class="glyphicon glyphicon-file fileinput-exists"></i> 
                                            <span class="fileinput-filename"></span>
                                        </div>
                                        <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i>
                                        <span class="fileinput-new btn-text">{{__('maintenance::maintenance.choose')}} </span>
                                            <input type="file" name="request_attachment"  value="{{old('requet_attachment')}}">
                                        </span> 
                                        <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput">
                                            <i class="fa fa-trash"></i><span class="btn-text"> {{__('maintenance::maintenance.remove')}} </span>
                                        </a>
                                    </div>
=======

                                <div class="form-group col-md-6">
                                    <label for="problem">{{__('maintenance::maintenance.problem')}}  </label>
                                    <textarea type="text" name="problem" class="form-control input-lg" value="" style="resize: none">{{old('problem')}}</textarea>
=======
                           <div class="form-group col-md-5">
                                <label for="">{{__('maintenance::maintenance.machine_name')}} </label>
                                <select name="maintenance_machine_id" id="maintenance_machine_id" class="select2"
                                        style="direction: ltr">
                                    <option value="">{{__('maintenance::maintenance.machine_has_problem')}} </option>
                                    @foreach($user_machines as $machine)
                                        <option value="{{$machine->id}}"
                                                @if($machine->id == old('maintenance_machine_id')) selected @endif > {{$machine->machine->machine_description}}</option>

                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col-md-3">
                                <label> {{__('maintenance::maintenance.problem_condition')}}</label>
                                <div class="form-group">
                                    <label for="problem_history">{{__('maintenance::maintenance.new')}} </label>
                                    <input name="problem_history" type="checkbox" value="1" class="js-switch js-switch-1"  data-color="#76c880" data-secondary-color="#ed6f56"{{ (old('problem_history')) ? 'checked' : ''}}/>
                                    <label for="problem_history"> {{__('maintenance::maintenance.old')}}  </label>
>>>>>>> alamir
>>>>>>> c157357604f4cbecbcf1efcdbc1d86445f02a812
                                </div>
 
                            </div>
<<<<<<< HEAD
                            <div class="row">
                            <div class="form-group col-md-12">
                                    <label for="problem">{{__('maintenance::maintenance.problem')}}  </label>
                                    <textarea type="text" name="problem" class="form-control input-lg"   rows="10">{{old('problem')}}</textarea>
                                </div>
                            </div>
                       
=======
<<<<<<< HEAD
=======

                            <div class="form-group col-md-4">
                                <label for="">{{__('maintenance::maintenance.history_problem')}} </label>
                                <select name="maintenance_machine_id" id="maintenance_machine_id" class="select2"
                                        style="direction: ltr">
                                    <option value="">{{__('maintenance::maintenance.choose_history_problem')}} </option>
                                    @foreach($user_machines as $machine)
                                        <option value="{{$machine->id}}"
                                                @if($machine->id == old('maintenance_machine_id')) selected @endif > {{@$machine->machine->machine_description}}</option>

                                    @endforeach
                                </select>
                            </div>
                            </div>


                            <div class="form-group">
                                <label for="problem">{{__('maintenance::maintenance.problem')}}  </label>
                                <textarea type="text" name="problem" class="form-control input-lg" value="" style="resize: none">{{old('problem')}}</textarea>
                            </div>

>>>>>>> alamir

                            <div class="form-group col-md-6">
                                <label class="control-label mb-10ext-right"> {{__('maintenance::maintenance.attachment')}}  </label>
                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                    <div class="form-control" data-trigger="fileinput"><i
                                                class="glyphicon glyphicon-file fileinput-exists"></i> <span
                                                class="fileinput-filename"></span></div>
                                    <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i
                                                class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('maintenance::maintenance.choose')}} </span>
                                        <input type="file" name="request_attachment"
                                               value="{{old('requet_attachment')}}">
                                    </span> <a href="#"
                                               class="input-group-addon btn btn-danger btn-anim fileinput-exists"
                                               data-dismiss="fileinput"><i class="fa fa-trash"></i><span
                                                class="btn-text"> {{__('maintenance::maintenance.remove')}} </span></a>
                                </div>
                            </div>


>>>>>>> c157357604f4cbecbcf1efcdbc1d86445f02a812
                            <div class="form-group pt-60 col-md-6">
                                <button request="submit" class="btn btn-primary btn-anim submit_button"> <i class="glyphicon glyphicon-wrench"></i>
                                    <span class="btn-text">{{__('maintenance::maintenance.add_request')}}</span>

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
                    <h6 class="panel-title txt-dark"> {{__('maintenance::maintenance.requests')}}  </h6>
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
                                    <th>{{__('maintenance::maintenance.request_number')}} </th>
                                    <th>{{__('maintenance::maintenance.machine_name')}} </th>
                                    <th>{{__('maintenance::maintenance.problem')}} </th>
                                    <th>{{__('maintenance::maintenance.request_condition')}} </th>
                                    <th>{{__('maintenance::maintenance.machine_photo')}} </th>
                                    
                                    <th>{{__('maintenance::maintenance.is_fixed')}} </th>
                                    
                                    <th>{{__('maintenance::maintenance.created_at')}} </th>
                                    <th>{{__('maintenance::maintenance.options')}} </th>
                                </tr>
                                </thead>
                                <tbody>

                                @forelse( $requests as $request )
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$request->request_number}}</td>
                                        <td>{{@$request->machine->machine_description}}</td>
                                        <td>{{$request->problem}}</td>
                                        <td >
                                            @if( $request->is_accepted === null)
                                                <span class="label label-default font-15 bold status">  {{__('maintenance::maintenance.under_review')}} </span>
                                            @elseif ($request->is_accepted === 0)
                                                <span class="label label-danger font-15 bold status"> {{__('maintenance::maintenance.rejected')}} </span>
                                            @elseif($request->is_accepted == 1 && $request->is_finished === null )
                                                <span class="label label-success font-15 bold status">{{__('maintenance::maintenance.accepted')}} </span>
                                            @elseif(!$request->is_received  && $request->is_finished  && !$request->is_closed)
                                                <span class="label label-warning font-15 bold status"> {{__('maintenance::maintenance.finished')}} </span>
                                            @elseif ($request->is_received == 1 && $request->is_finished == 1 && !$request->is_closed )
                                                <span class="label label-info font-15 bold status"> {{__('maintenance::maintenance.received')}} </span>
                                             @elseif ($request->is_closed == 1)
                                                <span class="label label-success font-15 bold status"> {{__('maintenance::maintenance.closed')}} </span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="col-md-6 offset-md-3 book-desc">
                                                <div class="card">
                                                    
                                                        <img class="card-img-top"
                                                            src="{{ config('app.url').Storage::url(@$request->machine->machine_photo) }}"
                                                            class="img-thumbnail" style="width: 80px;">


                                                </div>
                                            </div>
                                        </td>
                                   
                                        <td>
                                            @if(!$request->is_closed == 1 && ( $request->is_received == 1 ||  $request->is_finished == 1))
                                                <form class="btn-group" method="post" action="{{url('/maintenance')}}/request/reopen/{{$request->id}}">
                                                    @method('PUT')
                                                    @csrf
                                                    <div class="btn-group-sm">
                                                        <button type="button" class="btn btn-danger  btn-anim submit_button reOpen txt-light" ><i class="glyphicon glyphicon-repeat"></i>
                                                            <span class="btn-text">{{__('maintenance::maintenance.reopen')}}</span>
                                                        </button>
                                                    </div>
                                                </form>
                                            @endif
                                            @if(!$request->is_received  && $request->is_finished  && !$request->is_closed)
                                             <form class="btn-group" method="post" action="{{url('/maintenance')}}/request/received/{{$request->id}}">
                                                    @method('PUT')
                                                    @csrf
                                                    <div class="btn-group-sm">
                                                        <button type="button" class="btn btn-dark  btn-anim submit_button received txt-light" style="background: #337ab7;
                                                                border: solid 1px #337ab7;"><i class="glyphicon glyphicon-thumbs-up"></i>
                                                            <span class="btn-text">{{__('maintenance::maintenance.received')}}</span>
                                                        </button>
                                                    </div>
                                                </form>
                                            @endif  

                                        </td>
                                      
                                        <td>{{$request->created_at}}</td>
                                        <td>
                                            @if(!$request->is_accepted == 1)
                                            <a href="{{url('/maintenance')}}/request/{{$request->id}}/edit">
                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                    <i class="fa fa-pencil"></i>
                                                </button>
                                            </a>
                                            
                                            <form class="inline-block frm_del_vClassification" method="post"
                                                  action="{{url('/maintenance')}}/request/{{$request->id}}/">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                        class="btn btn-danger btn-icon-anim btn-square btn-xsm result">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                            @endif
                                            @if($request->request_attachment)
                                                    <a href="{{url('/maintenance')}}/request/{{$request->id}}/download" target="_blank">
                                                        <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-download"></i>
                                                        </button>
                                                    </a>
                                            @else
                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm" onclick="uploadRequestAttachment('{{$request->id}}')">
                                                        <i class="fa fa-upload"></i>
                                                    </button>
                                            @endif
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
    <!-- Job Order Attachments Modal -->
    <div id="request_attachment_modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog bd-example-modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">{{__('maintenance::maintenance.attachmentMR')}}</h5>
                </div>
                <div class="modal-body">
                    <form id="frm_add_request_attachment" method="post" action="" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.attachment')}}</label>
                            <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                <div class="form-control" data-trigger="fileinput">
                                    <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                    <span class="fileinput-filename"></span>
                                </div>
                                <span class="input-group-addon fileupload btn btn-default btn-anim btn-file">
                                    <i class="fa fa-upload"></i>
                                    <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_file')}}</span>
                                    <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                    <input type="file" name="request_attachment" id="add_request_attachment" />
                                </span>
                                <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput">
                                    <i class="fa fa-trash"></i>
                                    <span class="btn-text">{{__('vms::vehicle.delete')}}</span>
                                </a>
                            </div>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add_attachment')}}</button>
                        </div>
                    </form>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- /Job Order Attachment Modal -->
@endsection

@section('addCustomScripts')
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

            $('button.reOpen').click(function () {
                var clickedButton = $(this);
                swal({
                    title: "Open Problem Policy",
                    text: "Maintenance Work Will be Starting again Soon",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "reOpen",
                    cancelButtonText: "Cancel",
                    closeOnConfirm: false
                }, function (isConfirmed) {
                    if (isConfirmed) {
                        clickedButton.closest('form').submit();
                    } else {
                        return false;
                    }
                });//end of swal notification
            });

            $('button.received').click(function () {
                var clickedButton = $(this);
                swal({
                    title: "Receive Problem Solved",
                    text: "Maintenance Work Finished And Your Request Will Be Closed",
                    type: "info",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "received",
                    cancelButtonText: "Cancel",
                    closeOnConfirm: false
                }, function (isConfirmed) {
                    if (isConfirmed) {
                        clickedButton.closest('form').submit();
                    } else {
                        return false;
                    }
                });//end of swal notification
            });

            function uploadRequestAttachment(request_id) {
                action_url = sys_base_url+'/maintenance/request/'+request_id+'/upload';
                $('form#frm_add_request_attachment').attr('action',action_url);
                $('div#request_attachment_modal').modal();
            }

        });

    </script>

@endsection
