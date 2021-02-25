<div id="tab_add_service" class="tab-pane fade @if(old('service_description')) active in @endif" role="tabpanel">
    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div  id="collapse_1" class="panel-wrapper collapse in">
                <div  class="panel-body">
                    <div class="form-wrap">

                        <form action="{{url('/maintenance')}}/purchase_requests/{{$maintenancePurchaseRequest->id}}/addService" method="post">
                            @csrf

                            <div class="form-body">
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label class="control-label mb-10 text-left">  {{__('maintenance::maintenance.request_type')}} </label>
                                        <select name="PRType2" id="PRType2" class="select2 form-control" required>
                                            <option value=""> {{__('maintenance::maintenance.ChooseRequestFor')}} </option>
                                            <option value="stock"> {{__('maintenance::maintenance.stock')}} </option>
                                            <option value="maintenancejobOrder"> {{__('maintenance::maintenance.JobOrder')}}</option>
                                            <option value="maintenanceRequest"> {{__('maintenance::maintenance.MaintenanceRequest')}}</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6" id="TypeSelect2"> </div>
                                </div>

                                <div class="row">
                                    <div class="form-group col-md-5">
                                        <label for="service_id" class="control-label mb-10 text-left"> Services </label>
                                        <select name="service_id" id="service_id" required class="select2 service_id" style="direction: ltr" >
                                            {{--<option>    {{__('maintenance::maintenance.choose')}} </option>--}}
                                            @forelse($services as $service)
                                                <option value="{{$service->id}}" @if($service->id == old('service_id')) selected @endif>{{$service->service_name}}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>

                                    <div class="form-group col-md-5 " id="machine">
                                        <label for="machine_id" class="control-label mb-10 text-left"> Machines </label>
                                        <select name="machine_id"  class="select2 machine_id" id="machine_id"
                                                style="direction: ltr">
                                            {{--<option></option>--}}
                                            {{--@forelse($machines as $machine)--}}
                                                {{--<option value="{{$machine->id}}"--}}
                                                        {{--@if($machine->id == old('machine_id')) selected @endif>{{$machine->machine_name_en }}</option>--}}
                                            {{--@empty--}}
                                            {{--@endforelse--}}
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.required_quantity')}}</label>
                                        <input name="quantity" id="quantity2" type="number" class="form-control input-sm" value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif" >
                                    </div>
                                </div>
                                <div class="row">
                                    {{--<div class="form-group col-md-6">--}}
                                        {{--<label class="control-label mb-10 text-left">{{__('vms::vehicle.service_description')}}</label>--}}
                                        {{--<input type="text" name="service_description" id="service_description" class="form-control input-sm" />--}}
                                    {{--</div>--}}
                                    {{--<div class="form-group col-md-2">--}}
                                        {{--<label class="control-label mb-10 text-left"> {{__('maintenance::maintenance.unit')}}</label>--}}
                                        {{--<select name="units" id="units" required class="select2" style="direction: ltr" disabled>--}}
                                        {{--</select>--}}
                                    {{--</div>--}}

                                </div>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.notes')}}</label>
                                        <textarea name="service_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mb-0">
                                <button type="submit" class="btn btn-primary btn-icon btn-icon-anim">
                                    <span>{{__('vms::vehicle.add_for_purchace')}}</span>
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
