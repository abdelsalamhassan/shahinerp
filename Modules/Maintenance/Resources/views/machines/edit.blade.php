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
                                   <h6 class="panel-title txt-dark">إ{{__('maintenance::maintenance.edit')}} </h6>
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
                                                 <div class="form-group">
                                                        <label for="">{{__('maintenance::maintenance.arabic_machine_name')}}</label>
                                                        <input type="text" name="machine_name_ar" class="form-control input-sm" value="{{$machine->machine_name_ar}}" >
                                                 </div>
                                                 <div class="form-group">
                                                        <label for="">{{__('maintenance::maintenance.english_machine_name')}}</label>
                                                        <input type="text" name="machine_name_en"  class="form-control input-sm" value="{{$machine->machine_name_en}}" >
                                                 </div>
                                                 {{--<div class="form-group">--}}
                                                        {{--<label for="">Equipment No</label>--}}
                                                        {{--<input type="text" name="machine_equipment_no"  class="form-control input-sm" value="{{$machine->machine_equipment_no}}" >--}}
                                                 {{--</div>--}}
                                                 <div class="form-group">
                                                        <input id="file-5" name="machine_photo" class="file" type="file" multiple data-preview-file-type="any" data-upload-url="#" value="{{$machine->machine_photo}}">
                                                 </div>
                                                 <div class="form-group">
                                                        <label for="">AMI</label>
                                                        <input type="text" name="machine_ami"  class="form-control input-sm" value="{{$machine->machine_ami}}" >
                                                 </div>
                                                 <div class="form-group">
                                                        <label for=""> {{__('maintenance::maintenance.machine_decription')}} </label>
                                                        <input type="text" name="machine_description"  class="form-control input-sm" value="{{$machine->machine_description}}" >
                                                 </div>
                                                 <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.store_name')}}</label>
                                                        <select name="maintenance_storage_id" id="maintenance_storage_id" required class="select2 form-control" style="direction: ltr" >

                                                               @forelse($storages as $storage)
                                                                      <option value="{{$storage->id}}" {{$storage->id == $machine->maintenance_storage_id ? 'selected' : ''}} >{{$storage->storage_name_ar}}</option>
                                                               @empty
                                                               @endforelse
                                                        </select>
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