@extends('layouts.main')
@section('pageContent')

    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark"> {{__('maintenance::maintenance.edit_request')}}  </h6>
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
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table class="table table-condensed table-hover table-bordered display txt-center">
                                <tbody>
                                    <tr>
                                        <th style="width:10%;" class="bg-primary txt-light">{{__('maintenance::maintenance.user')}}</th>
                                        <td style="width:25%;">{{$maintenanceRequest->formanCreator->name }}</td>
                                        <th style="width:10%;" class="bg-primary txt-light">{{__('maintenance::maintenance.request_number')}}</th>
                                        <td style="width:25%;">{{$maintenanceRequest->request_number}}</td>
                                        <th style="width:10%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.date')}}</th>
                                        <td style="width:20%;direction: ltr !important;" >{{ $maintenanceRequest->request_date }}</td>
                                    </tr>
                                    
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <hr style="border-top: 2px solid #8f8f8f">
                    <div class="form-wrap">
                        <form action="{{url('/maintenance')}}/request/{{$maintenanceRequest->id}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row"> 
                                <div class="form-group col-md-6">
                                    <label for="">{{__('maintenance::maintenance.machine_name')}}  </label>
                                    <select name="maintenance_machine_id" id="maintenance_machine_id" class="select2" style="direction: ltr">
                                        <option value="">{{__('maintenance::maintenance.choose')}} </option>
                                            @foreach($user_machines as $machine)
                                                <option value="{{$machine->maintenance_machine_id}}" {{$machine->maintenance_machine_id == $maintenanceRequest->maintenance_machine_id ? 'selected' : '' }}>{{$machine->machine->machine_description}}</option>
                                            @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10ext-right">  {{__('maintenance::maintenance.attachment')}}  </label>
                                    <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                        <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                        <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('maintenance::maintenance.choose')}} </span>
                                            <input type="file" name="request_attachment" value="{{$maintenanceRequest->request_attachment}}" >
                                        </span> <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> {{__('maintenance::maintenance.remove')}} </span></a>
                                    </div>
                                    @if($maintenanceRequest->request_attachment)
                                        <div class="col-md-12 offset-md-3 book-desc">
                                            <div class="card">
                                                <img class="card-img-top" src="{{ url(Storage::url($maintenanceRequest->request_attachment)) }}" class="img-thumbnail image-preview" style="width: 100px;">
                                            </div>
                                        </div>
                                    @endif  
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-12">
                                        <label for="problem">{{__('maintenance::maintenance.problem')}}  </label>
                                        <textarea type="text" name="problem" class="form-control input-lg"   rows="10">{{$maintenanceRequest->problem}}</textarea>
                                </div>
                            </div>
                                
                                <button request="submit" class=" btn btn-primary  btn-anim submit_button" > <i class="glyphicon glyphicon-edit"></i><span class="btn-text">{{__('maintenance::maintenance.edit')}}</span> </button><br>
                             </div>
                            </div>
                        </form>
                    </div>
                  
                </div>
            </div>

        </div>
    </div>
    {{--        End of edit request         --}}


@endsection


