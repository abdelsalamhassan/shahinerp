@extends('layouts.main')

@section('pageContent')

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{__('production::production.Edit Arrival')}}</h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="panel-wrapper collapse in">
                <div class="panel-body">

                    <form action="{{route('deliveries.updateArrival' , $deliveries->id)}}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('put')
                        <div class="row">

                            <div class="form-group col-sm-4">
                                <label class="control-label mb-10 text-left">{{__('production::production.arrival_date')}}</label>
                                <input type="datetime-local" name="arrival_date"  class="form-control" />
                            </div>

                            <div class="form-group col-sm-4">
                                <label class="control-label mb-10 text-left">{{__('production::production.arrival_kilometres')}}</label>
                                <input type="number" name="arrival_km"  class="form-control" />
                            </div>
                    
                            <div class="form-group col-md-2">
                                <button type="submit" class="btn btn-primary btn-icon-anim mt-30">{{__('production::production.Update')}}</button>
                            </div>
                        </div>
                    </form>
                </div>
                    
            </div>
        </div>
    </div>
</div>





@endsection