@extends('layouts.main')

@section('pageContent')

       {{--@include('maintenance::layouts._error')--}}
       <div class="col-md-12">
              <div class="panel panel-default card-view border-panel">
                     <div class="refresh-container">
                            <div class="la-anim-1"></div>
                     </div>
                     <div class="panel-heading">
                            <div class="pull-left">
                                   <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.edit')}} </h6>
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
                                          <form action="{{url('/maintenance')}}/machines/{{$machine->id}}" method="POST" enctype="multipart/form-data">
                                                 @csrf
                                                 @method('PUT')

                                                 <div class="form-group col-md-6">
                                                        <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.store_name')}}</label>
                                                        <select name="maintenance_work_location_id" id="maintenance_work_location_id" required class="select2 form-control" style="direction: ltr" >

                                                               @forelse($machineLocations as $storage)
                                                                      <option value="{{$storage->id}}" {{$storage->id == $machine->maintenance_work_location_id ? 'selected' : ''}} >{{$storage->ar_name}}</option>
                                                               @empty
                                                               @endforelse
                                                        </select>
                                                 </div>
                                                 <div class="form-group col-md-6">
                                                        <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.manufacturer')}} </label>
                                                        <select name="manufacturer" id="manufacturer" required class="select2" style="direction: ltr" >
                                                               <option> {{__('maintenance::maintenance.manufacturer')}} </option>
                                                               @forelse($manufacturers as $manufacturer)
                                                               <option value="{{$manufacturer->id}}" @if($manufacturer->id == $machine->manufacturer_id) selected @endif>{{$manufacturer->en_name}}</option>
                                                               @empty
                                                               @endforelse
                                                        </select>
                                                 </div>
                                                 <div class="form-group col-md-12">
                                                        <label for="">{{__('maintenance::maintenance.arabic_machine_name')}}</label>
                                                        <input type="text" name="machine_name_ar" class="form-control input-sm" value="{{$machine->machine_name_ar}}" >
                                                 </div>
                                                 <div class="form-group col-md-12">
                                                        <label for="">{{__('maintenance::maintenance.english_machine_name')}}</label>
                                                        <input type="text" name="machine_name_en"  class="form-control input-sm" value="{{$machine->machine_name_en}}" >
                                                 </div>

                                                 <div class="form-group col-md-12">
                                                        <label class="control-label mb-10ext-right"> {{__('maintenance::maintenance.choose')}}</label>
                                                        <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                                               <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                                               <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('maintenance::maintenance.choose')}} </span>
                                                              <input type="file" name="machine_photo" value="{{Storage::url($machine->machine_photo)}}" >
                                              </span> <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> {{__('maintenance::maintenance.remove')}}</span></a>
                                                        </div>
                                                 </div>
                                                 <div class="col-md-12  book-desc">
                                                        <div class="card">
                                                               <img class="card-img-top" src="{{ url(Storage::url($machine->machine_photo)) }}" class="img-thumbnail" style="width: 90px;">
                                                        </div>
                                                 </div>
                                               
                                                 <div class="form-group col-md-12">
                                                        <label for=""> {{__('maintenance::maintenance.machine_description')}} </label>
                                                        <input type="text" name="machine_description"  class="form-control input-sm" value="{{$machine->machine_description}}" >
                                                 </div>

                                                 <div class="form-group pt-30 col-md-2">
                                                        <button machine="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button"> {{__('maintenance::maintenance.edit')}}</button>
                                                 </div>

                                          </form>
                                   </div>
                            </div>
                     </div>
              </div>
       </div>

@endsection