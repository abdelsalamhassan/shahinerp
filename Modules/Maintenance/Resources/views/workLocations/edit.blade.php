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
                                   <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.edit_location')}}</h6>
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

                                          <form action="{{url('/maintenance')}}/location/{{$location->id}}" method="POST" >
                                                 @csrf
                                                 @method('PUT')

                                                 <div class="form-group">
                                                        <label for="">{{__('maintenance::maintenance.ar_name')}}</label>
                                                        <input type="text" name="ar_name" class="form-control input-sm" value="{{$location->ar_name}}" >
                                                 </div>
                                                 <div class="form-group">
                                                        <label for="">{{__('maintenance::maintenance.en_name')}}</label>
                                                        <input type="text" name="en_name"  class="form-control input-sm" value="{{$location->en_name}}">
                                                 </div>
                                                 <div class="form-group">
                                                        <label for="">{{__('maintenance::maintenance.code')}}</label>
                                                        <input type="text" name="code"  class="form-control input-sm" value="{{$location->code}}">
                                                 </div>
                                                 <div class="form-gro">
                                                        <label for="">{{__('maintenance::maintenance.note')}}</label>
                                                        <input type="text" class="form-control input-sm" name="note" value="{{$location->note}}">
                                                 </div>

                                                 <div class="form-group pt-30 col-md-2">
                                                        <button type="submit" class="glyphicon glyphicon-plus btn btn-primary "> {{__('maintenance::maintenance.edit')}}</button>
                                                 </div>

                                          </form>

                                   </div>
                            </div>
                     </div>
              </div>
       </div>
@endsection