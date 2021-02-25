@extends('layouts.main')
@section('pageContent')

    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">Add New Service </h6>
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
                        <form action="{{url('/maintenance')}}/services" method="POST" enctype="multipart/form-data" >
                            @csrf
                            @method('POST')
                            <div class="form-group">
                                <label for="service_name">Service Name</label>
                                <input type="text" name="service_name" class="form-control input-sm" value="{{old('service_name')}}" >
                            </div>
                            <div class="form-group">
                                <label for="service_description">Service Description</label>
                                <input type="text" name="service_description" class="form-control input-sm" value="{{old('service_description')}}" >
                            </div>
                            <div class="form-group">
                                <label for="service_notes">Notes</label>
                                <input type="text" name="service_notes" class="form-control input-sm" value="{{old('service_notes')}}" rows="3" style="resize: none;">
                            </div>

                            <div class="form-group pt-30 col-md-2">
                                <button type="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button"> {{__('maintenance::maintenance.add')}}</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection
