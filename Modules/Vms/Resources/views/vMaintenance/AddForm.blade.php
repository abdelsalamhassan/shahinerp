<!-- Form Row -->
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">إدخال عملية صيانة خارجية</h6>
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
                        <form action="{{url('/vms')}}/ExternalMaintenance" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                {{--<div class="form-group col-md-2">
									<label class="control-label mb-10 text-left">جهة الشراء</label>
									<select name="purchase_requester_id" name="purchase_requester_id" class="select2 form-control" >
										@forelse($requesters as $requester)
											<option value="{{$requester->id}}" @if($requester->id == old('purchase_requester_id')) selected @endif>{{$requester->purchase_requester_ar }}</option>
										@empty
										@endforelse
									</select>
								</div>--}}
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">رقم طلب الشراء</label>
                                    <select name="purchase_request_id" id="purchase_request_id" class="select2 form-control" >
                                        @forelse($requests as $request)
                                            <option value="{{$request->id}}" {{--@if($request->id == old('purchase_request_id')) selected @endif--}}>{{$request->request_number }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">رقم فاتورة الشراء</label>
                                    <select name="purchase_invoice_id" id="purchase_invoice_id" class="form-control" >
                                        <option></option>
                                        @forelse($invoices as $invoice)
                                            <option value="{{$invoice->id}}" {{--@if($invoice->id == old('purchase_invoice_id')) selected @endif--}}>{{$invoice->invoice_number }} - {{$invoice->supplier->supplier_name_ar }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label class="control-label mb-10 text-left">عنصر الصيانة</label>
                                    <select name="invoice_service_id" id="invoice_service_id" class="select2 form-control" >
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">إدخال على</label>
                                    <select name="vehicle_id" id="vehicle_id" class="form-control select2" >
                                        @forelse($vehicles as $vehicle)
                                            <option value="{{$vehicle->id}}" {{--@if($vehicle->id == old('vehicle_id')) selected @endif --}}>{{$vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en }} - {{$vehicle->vehicle_plate_no_ar.' '.$vehicle->vehicle_plate_char_ar }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_driver_id')--}}الكمية</label>
                                    <input name="quantity" id="quantity" type="number" min="1" class="form-control input-sm" value="1{{--@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif--}}" >
                                </div>
                                <div class="form-group col-md-1">
                                    <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_driver_id')--}}الوحدة</label>
                                    <input name="service_unit" id="service_unit" type="text" class="form-control input-sm" readonly >
                                </div>
                                <div class="form-group col-md-1">
                                    <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_driver_id')--}}سعر الوحدة</label>
                                    <input name="unit_price" id="unit_price" type="text" class="form-control input-sm" readonly >
                                </div>
                                <div class="form-group col-md-1">
                                    <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_driver_id')--}}الإجمالى</label>
                                    <input name="total_price" id="total_price" type="text" class="form-control input-sm" readonly >
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_notes')--}}الملاحظات</label>

                                    <textarea name="service_notes" id="service_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                </div>
                                <div class="form-group col-md-3 pt-30">
                                    <label for="attachment_notes" class="control-label mb-10">المرفق:</label>
                                    <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                        <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                        <span class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">إختر المرفق</span> <span class="fileinput-exists btn-text">تغيير</span>
                                                <input type="file" name="service_attachment" id="service_attachment" class="upload" >
                                            </span>
                                        <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> حذف</span></a>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group pt-30 col-md-2">
                                <button type="submit" class="btn btn-primary btn-icon-anim">إضافة</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /Form Row -->
