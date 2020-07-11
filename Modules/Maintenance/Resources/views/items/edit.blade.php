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
                                   <h6 class="panel-title txt-dark"> {{__('maintenance::maintenance.edit')}}  </h6>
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
                                          <form action="{{url('/maintenance')}}/items/{{$item->id}}" method="POST" enctype="multipart/form-data">
                                                 @csrf
                                                 @method('PUT')
                                                 <div class="form-group">
                                                        <label for="">{{__('maintenance::maintenance.arabic_item_name')}} </label>
                                                        <input type="text" name="item_name_ar" class="form-control input-sm" value="{{$item->item_name_ar}}" >
                                                 </div>
                                                 <div class="form-group">
                                                        <label for="">{{__('maintenance::maintenance.english_item_name')}} </label>
                                                        <input type="text" name="item_name_en"  class="form-control input-sm" value="{{$item->item_name_en}}" >
                                                 </div>

                                              <div class="form-group">
                                                  <label for="">{{__('maintenance::maintenance.item_description')}} </label>
                                                  <input type="text" name="item_description"  class="form-control input-sm" value="{{$item->item_description}}" >
                                              </div>
                                                      <div class="form-group col-md-12">
                                                          <label class="control-label mb-10ext-right"> {{__('maintenance::maintenance.choose')}} </label>
                                                          <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                                              <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                                              <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('maintenance::maintenance.choose')}}  </span>
                                                      <input type="file" name="item_image" value="{{old('item_image')}}" >
                                                        </span> <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput">
                                                                  <i class="fa fa-trash"></i><span class="btn-text"> {{__('maintenance::maintenance.remove')}} </span></a>
                                                          </div>
                                                      </div>

                                              <div class="form-group"> <div class="form-group col-md-5">
                                                      <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.primary_unit')}}  </label>
                                                      <select name="item_primary_unit_id" id="item_primary_unit_id" required class="select2" style="direction: ltr" >
                                                          <option>Pick One</option>
                                                          @forelse($units as $unit)
                                                              <option value="{{$unit->id}}" {{$unit->id == $item->item_primary_unit_id ? 'selected' :''}}>{{$unit->unit_name_en}}</option>
                                                          @empty
                                                          @endforelse
                                                      </select>
                                                  </div>
                                                  <div class="form-group"> <div class="form-group col-md-5">
                                                          <label class="control-label mb-10 text-left">  {{__('maintenance::maintenance.secondary_unit')}} </label>
                                                          <select name="item_secondary_unit_id" id="maintenance_item_secondary_unit_id" required class="select2" style="direction: ltr" >
                                                              <option>{{__('maintenance::maintenance.choose')}} </option>
                                                              @forelse($units as $unit)
                                                                  <option value="{{$unit->id}}" {{$unit->id == $item->item_secondary_unit_id ? 'selected' :''}}>{{$unit->unit_name_en}}</option>
                                                              @empty
                                                              @endforelse
                                                          </select>
                                                      </div>
                                              </div>
                                                 <div class="form-group col-md-5">
                                                        <label class="control-label mb-10 text-left"> {{__('maintenance::maintenance.shelve')}}  </label>
                                                        <select name="maintenance_shelve_id" id="maintenance_shelve_id" required class="select2" style="direction: ltr" >
                                                               <option> Pick One  </option>
                                                               @forelse($shelves as $shelve)
                                                                      <option value="{{$shelve->id}}" {{$shelve->id == $item->maintenance_shelve_id ?'selected':''}} >{{$shelve->shelve_name_ar}}</option>
                                                               @empty
                                                               @endforelse
                                                        </select>
                                                 </div>
                                                 <div class="form-group col-md-5">
                                                        <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.item_type')}}  </label>
                                                        <select name="maintenance_type_id" id="maintenance_type_id" required class="select2" style="direction: ltr" >
                                                               <option> {{__('maintenance::maintenance.choose')}}   </option>
                                                               @forelse($types as $type)
                                                                      <option value="{{$type->id}}" {{$type->id == $item->maintenance_type_id ? 'selected':''}}>{{$type->type_name_ar}}</option>
                                                               @empty
                                                               @endforelse
                                                        </select>
                                                 </div>


                                                 <div class="form-group pt-30 col-md-2">
                                                        <button item="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button"> {{__('maintenance::maintenance.edit')}} </button>
                                                 </div>

                                          </form>
                                   </div>
                            </div>
                     </div>
              </div>
       </div>

       @endsection

