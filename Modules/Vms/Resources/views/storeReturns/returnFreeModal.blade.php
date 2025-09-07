
<!-- Return Material Modal -->
<div id="modal_return_qty" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">{{__('vms::vehicle.returnStoreItems')}}</h5>
            </div>
            <div class="modal-body">
                <div class="form-wrap">
                    {{--<form id="returnMaterialForm" action="{{url('/vms')}}/StoreItemIssues/IssueFreeMaterial" method="post" enctype="multipart/form-data">--}}
                        <form id="returnMaterialForm" action="{{url('/vms')}}/StoreItemReturns/ReturnFreeMaterial" method="post">
                        {{--<form id="invoiceItemForm" action="" method="post">--}}
                            @csrf
                            {{--<input type="hidden" id="item_return_id" value=" ">--}}
                            {{--<input type="hidden" id="item_return_id" value=" {{old('id')}}">--}}
                            {{--<input type="hidden" name="item_return_id" value="{{old('item_return_id')}}">--}}

                            {{--<input type="hidden" name="issued_for_type" id="issued_for_type" value="{{$issued_for_type}}" />--}}
                            <input type="hidden" name="item_return_id" id="item_return_id" value="{{$storeReturns}}" />

                            <div class="form-body">
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label class="control-label mb-10 text-left">
                                            {{__('vms::vehicle.item_name')}}
                                            <i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;" title="Return Store Item" id="return_store_item_modal_btn"></i>
                                        </label>
                                        <select name="store_item_id" id="store_item_id"   tabindex="1" required class="select2 optional" style="direction: ltr">
                                            @forelse($storeItems as $storeItem)
                                                <option value="{{$storeItem->id}}" @if($storeItem->id == old('store_item_id')) selected @endif>
                                                    {{ $storeItem->item_code }} - {{ $storeItem->item_description }} - {{ $storeItem->itemUnit->item_unit_name }}
                                                </option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.quantity')}}</label>
                                        <input name="return_quantity" id="return_quantity" tabindex="1" type="number" required min="0.0001" step="0.0001"
                                               class="form-control input-sm" value="@if(old('return_quantity')){{ old('return_quantity') }} @else {{'1'}}@endif" >
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.purchase_requester')}}</label>
                                        <select name="purchase_requester_id" tabindex="1" id="item_purchase_requester_id" class="select2 optional form-control" >
                                            <option></option>
                                            @forelse($requesters as $requester)
                                                <option value="{{$requester->id}}" @if($requester->id == old('purchase_requester_id')) selected @endif>{{$requester->purchase_requester_ar }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.return_date')}}</label>
                                        <div class="input-group date select_date3">
                                            <input type="text" name="return_date" id="free_issue_date" class="form-control inpt_dt_pkr" required/>
                                            <span class="input-group-addon">
                                                <span class="glyphicon glyphicon-calendar"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    {{--<div class="form-group col-md-6">--}}
                                        {{--<label class="control-label mb-10 text-left">{{__('vms::vehicle.request_number')}}</label>--}}
                                        {{--<select name="purchase_request_id" tabindex="1" id="item_purchase_request_id" class="select2 optional form-control" >--}}
                                            {{--<option></option>--}}
                                            {{--@forelse($requests as $request)--}}
                                                {{--<option value="{{$request->id}}" @if($request->id == old('purchase_request_id')) selected @endif>{{$request->request_number }}</option>--}}
                                            {{--@empty--}}
                                            {{--@endforelse--}}
                                        {{--</select>--}}
                                    {{--</div>--}}
                                    <div class="form-group col-md-6">
                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.return_number')}}</label>
                                        <input name="return_number" id="free_issue_number" type="text" required class="form-control input-sm" value="@if(old('return_number')){{ old('return_number') }}@endif" >
                                    </div>
                                    {{--@if($issued_for_type == 'JobOrder')--}}
                                        {{--<div class="clearfix"></div>--}}
                                    {{--@endif--}}
                                    <div class="form-group col-md-6">
                                        <label for="attachment_notes" class="control-label mb-10">{{__('vms::vehicle.attachment')}}</label>
                                        <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                            <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                            <span class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_attachment')}}</span> <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                                <input type="file" name="return_attachment" id="return_attachment" class="upload" >
                                            </span>
                                            <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text">{{__('vms::vehicle.delete')}} </span></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_no')}}</label>
                                        <select name="return_vehicle_id" id="item_vehicle_id" tabindex="1" class="select2 optional form-control" >
                                            <option></option>
                                            @forelse($vehicles as $vehicle)
                                                <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif >{{$vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en }} - {{$vehicle->vehicle_plate_no_ar.' '.$vehicle->vehicle_plate_char_ar }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.return_notes')}}</label>
                                        <textarea name="return_notes" tabindex="1" id="return_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                    </div>
                                </div>
                            </div>
                        </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" id="saveBtnReturn" form="returnMaterialForm" class="btn btn-primary fa fa-plus" style="height: 40px;">{{__('vms::vehicle.add')}}</button>
                <button type="button" class="btn btn-default" data-dismiss="modal" style="height: 40px; width: 90px;">{{__('vms::vehicle.close')}}</button>
            </div>
        </div>
    </div>
</div>


@section('addCustomScripts')
@parent

<script>
    function resetFreeMaterialForm(){
        // $('#returnMaterialForm input[type=hidden]:not("#issued_for_type"):not("#issued_for_id")').val('');
        $('#returnMaterialForm input[type=hidden]').val('');
        $('#return_quantity').val('');
        $("#returnMaterialForm")[0].reset();

        {{--@if(isset($issued_for_type) && $issued_for_type == 'Vehicle')--}}
        {{--$('select.select2optionalv').val('').trigger('change');--}}
        {{--@endif--}}
    }

    $(document).ready(function(){
        ////////////////// For Return Material Form ///////////////////////////////////////////////////////
        $('form#returnMaterialForm').submit(function(e){
            e.preventDefault();
            let itemsFreeQuantitiesTbl = $('table#itemsFreeQuantitiesTable').DataTable();
            let storeItemReturnsTbl = $('table#tblStoreItemReturns').DataTable();
            let totalReturnPriceTbl = $('table#total_return_price').DataTable();
            var formData = new FormData($('#returnMaterialForm')[0]);
            formData.set('_token',$('meta[name="csrf-token"]').attr('content'));
             let url = $(this).attr('action');
            {{--let url= "{{route('StoreItemReturns.returnFreeQuantity')}}";--}}
            $.ajax({
                type: 'post',
                enctype: 'multipart/form-data',
                url ,
                {{--url: '{{ route('PurchaseInvoice.addPurchaseInvoiceItem',['purchaseInvoice'=>$purchaseInvoice->id]) }}',--}}
                data: formData,
                processData: false,
                cache:false,
                contentType: false,
                beforeSend: function () {
                    blockElement($('body'));
                },
                success: function(data){
                    if (data.success) {
                        showSuccess("Success", data.message);
                        itemsFreeQuantitiesTbl.draw();
                        storeItemReturnsTbl.draw();
                        let current_total_price =  $('#total_return_price').text();
                        $('#total_return_price').text(parseFloat(current_total_price) + parseFloat(data.issues.total_price));
                        resetFreeMaterialForm();
                        $('.modal').modal('hide');
                    }
                }, error:function(reject){
                    showError('Error',reject.responseJSON.message)
                },
                complete: function () {
                    $('body').unblock();
                }
            });
        });

        {{--@if(isset($issued_for_type) && $issued_for_type == 'Vehicle')--}}
        {{--$('select.select2optionalv').select2({--}}
            {{--placeholder: '{{__('vms::vehicle.workshop_inventory')}}',--}}
            {{--allowClear:true--}}
        {{--}).trigger('change');--}}
        {{--@endif--}}
    });

</script>
@endsection
