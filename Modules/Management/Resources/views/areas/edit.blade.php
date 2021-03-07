@extends('layouts.main')

@section('pageContent')
    <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Edit Area</h6>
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
                            <form action="{{url('/management')}}/areas/{{$area}}" method="post">
                                @csrf
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">Area Name Arabic</label>
                                    <input type="text" name="ar_name" class="form-control" value="{{$area->ar_name}}">
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">Area Name English</label>
                                    <input type="text" name="en_name" class="form-control" value="{{$area->en_name}}">
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">Area Code</label>
                                    <input name="code" type="text" class="form-control input-sm" value="{{ $area -> code}}" >
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">Note</label>
                                    <textarea name="note" type="text" class="form-control input-sm" value="{{ $area -> note }}" ></textarea>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">Note</label>
                                    <select name="factory_id" id="" class="select2" style="direction: ltr">
                                        <option value="">{{__('maintenance::maintenance.choose')}}</option>
                                        @foreach($factories as $factory)
                                            <option value="{{$factory->id}}" {{ $factory -> id == $area-> factory_id ? 'selected' : '' }}>{{$factory->en_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->

@stop