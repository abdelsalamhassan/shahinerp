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
                        <h6 class="panel-title txt-dark">Edit Factory</h6>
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
                            <form action="{{url('/management')}}/factories/{{$factory->id}}" method="post">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">{{__('management::management.ar_name')}}</label>
                                    <input type="text" name="ar_name" class="form-control" value="{{$factory->ar_name}}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">{{__('management::management.en_name')}}</label>
                                    <input type="text" name="en_name" class="form-control" value="{{$factory->en_name}}">
                                </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">{{__('management::management.code')}}</label>
                                    <input name="code" type="text" class="form-control input-sm" value="{{ $factory->code}}" >
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">{{__('management::management.note')}}</label>
                                    <textarea name="note" type="text" class="form-control input-sm" >{{$factory->note}}</textarea>
                                </div>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">{{__('management::management.edit')}}</button>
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