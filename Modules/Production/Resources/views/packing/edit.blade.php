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
                    <h6 class="panel-title txt-dark">{{__('production::production.Edit Delivering')}}</h6>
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

                    <form action="{{route('deliveries.update' ,  $deliveries->id)}}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('put')
                        <div class="row">
                            <div class="form-group col-sm-4">
                                <label class="control-label mb-10 text-left">{{__('production::production.Delivery Date')}}</label>
                                <input type="date"  name="delivery_date" value="{{$deliveries->delivery_date}}" class="form-control" />
                            </div>
                    
                    
                            <div class="form-group col-sm-4">
                                <label class="control-label mb-10 text-left">{{__('production::production.Departure Date')}}</label>
                                <input type="datetime-local" name="departure_date" value="{{$deliveries->departure_date}}" class="form-control" />
                            </div>
                    
                            <div class="form-group col-sm-4">
                                <label class="control-label mb-10 text-left">{{__('production::production.arrival_date')}}</label>
                                <input type="datetime-local" name="arrival_date" value="{{$deliveries->arrival_date}}" class="form-control" />
                            </div>
                    
                        </div>
                        <div class="row">
                            
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('production::production.Select Job')}}</label>
                                <select  class="select2" required name="job_id" id="job_id">
                                @foreach ($job  as $item)
                                    <option value="{{$item->id}}" @if($item->id==$deliveries->job_id) selected @endif>{{$item->contract->Name}}</option>
                                @endforeach
                                </select>
                            </div>
                            
                    
                    
                    
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('production::production.Select Vechile')}}</label>
                                <select  class="select2" required name="vehicle_id" id="vehicle_id">
                                @foreach ($vechiles as $item)
                                    <option value="{{$item->id}}" @if($item->id==$deliveries->vehicle_id) selected @endif>{{$item->plate_number}}</option>
                                @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('production::production.Select Driver')}}</label>
                                <select  class="select2" required name="driver_id" id="driver_id">
                                @foreach ($drivers as $item)
                                <option value="{{$item->id}}" @if($item->id==$deliveries->driver_id) selected @endif>{{$item->employee_identity}}-{{$item->employee_name_en}}</option>
                                @endforeach
                                </select>
                            </div>
                    
                        </div>
                        <div class="row">
                            <div class="form-group col-sm-4">
                                <label class="control-label mb-10 text-left">{{__('production::production.Delivery Note Number')}}</label>
                                <input type="number" name="delivery_note_number" value="{{$deliveries->delivery_note_number}}" class="form-control" />
                            </div>
                            
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('production::production.Departure kilometres')}}</label>
                                <input type="number" name="departure_km" value="{{$deliveries->departure_km}}" class="form-control" />
                            </div>
                            <div class="form-group col-sm-4">
                                <label class="control-label mb-10 text-left">{{__('production::production.arrival_kilometres')}}</label>
                                <input type="number" name="arrival_km" value="{{$deliveries->arrival_km}}" class="form-control" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('production::production.Delivery Note File')}}</label>
                                <input type="file" name="delivery_note_file" class="form-control" />
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('production::production.Weight Noload')}}</label>
                                <input type="number" step="0.01" value="{{old('weight_noload')??$deliveries->weight_noload}}" min=1 name="weight_noload" class="form-control" />
                            </div> 
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('production::production.Weight Onload')}}</label>
                                <input type="number" step="0.01" min="1" value="{{old('weight_onload')??$deliveries->weight_onload}}" name="weight_onload" class="form-control" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('production::production.Delivery Notes')}}</label>
                                <textarea name="notes" id="delivery_notes" class="form-control"></textarea>
                            </div>  
                            <div class="form-group col-md-2">
                                <button type="submit" class="btn btn-primary btn-icon-anim mt-40">{{__('production::production.Update')}}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>




@endsection