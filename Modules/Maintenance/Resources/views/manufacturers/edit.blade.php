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
                                   <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.edit_manufacturer')}}</h6>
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
                            <form action="{{url('/maintenance')}}/manufacturer/{{$manufacturer->id}}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.ar_name')}}</label>
                                <input type="text" name="ar_name" class="form-control input-sm" value="{{$manufacturer->ar_name}}" >
                            </div>
                            <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.en_name')}}</label>
                                <input type="text" name="en_name"  class="form-control input-sm" value="{{$manufacturer->en_name}}" >
                            </div>
                            <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.address')}}</label>
                                <input type="text" name="address" class="form-control input-sm" value="{{$manufacturer->address}}" >
                            </div>
                            <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.phone')}}</label>
                                <input type="text" name="phone" data-mask="+99 999 999 999" class="form-control input-sm {{ App::isLocale('en')  ? "text-left" : "text-right" }}" value="{{$manufacturer->phone}}" dir="ltr">
                            </div>
                             <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.contacts')}}</label>
                                <textarea type="text" name="website" class="form-control input-sm">{{$manufacturer->website}}</textarea>
                            </div>
    
                            <div class="form-group">
                                <label class="control-label mb-10">{{__('maintenance::maintenance.country')}}</label>
                                <select name="country" id="country" required class="select2 country" style="direction: ltr" >
                                    <option>{{__('maintenance::maintenance.choose')}}</option>
                                    @forelse($countries as $country)
                                        <option value="{{$country->id}}" @if($country->id == $manufacturer->country_id) selected @endif >{{$country->code}} -- {{$country->en_country}}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>

                            <div class="form-group pt-30 col-md-2">
                                <button type="submit" class="btn btn-primary btn-anim submit_button"><i class="glyphicon glyphicon-pencil"></i><span class="btn-text">{{__('maintenance::maintenance.edit')}}</span></button>
                            </div>
                        </form>
                                   </div>
                            </div>
                     </div>
              </div>
       </div>
@endsection
