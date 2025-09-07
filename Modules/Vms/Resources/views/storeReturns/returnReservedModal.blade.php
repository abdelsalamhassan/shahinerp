<!-- Issue Reserved Material Modal -->
<div id="modal_return_reserved_qty" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">{{__('vms::vehicle.returnStoreItems')}}</h5>
            </div>
            <div class="modal-body">
                <div class="form-wrap">
                    <form id="returnReservedMaterialForm" action="{{url('/vms')}}/StoreItemReturns/ReturnReservedMaterial" method="post" enctype="multipart/form-data">
                    {{--<form id="issueReservedMaterialForm" action="{{url('/vms')}}/StoreItemIssues/IssueReservedMaterial" method="post" enctype="multipart/form-data">--}}
                        @csrf

                        <input type="hidden" name="item_return_id" id="item_return_id" value="{{$storeReservedReturns}}" />

                        {{--<input type="hidden" name="issued_for_type" id="issued_for_type_res" value="{{$issued_for_type}}" />--}}
                        <input type="hidden" name="quantity_id" id="hid_returnReserved_qty_id" required >

                        <div class="row">
                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_name')}}</label>
                                <select disabled name="store_item_id" id="return_store_item_id" class="select2 form-control" >
                                    @forelse($storeItems as $storeItem)
                                        <option value="{{$storeItem->id}}" @if($storeItem->id == old('store_item_id')) selected @endif>
                                            {{ $storeItem->item_code }} - {{ $storeItem->item_description }} - {{ $storeItem->itemUnit->item_unit_name }}
                                        </option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            {{--@if($issued_for_type == 'Vehicle')--}}
                            {{--<div class="form-group col-md-6">--}}
                                {{--<label class="control-label mb-10 text-left">{{__('vms::vehicle.issued_for')}}</label>--}}
                                {{--<select name="issued_for_id" id="issue_vehicle_id" class="form-control select2">--}}
                                    {{--@forelse($vehicles as $vehicle)--}}
                                        {{--<option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif >{{ $vehicle->plate_number }}</option>--}}
                                    {{--@empty--}}
                                    {{--@endforelse--}}
                                {{--</select>--}}
                            {{--</div>--}}
                            {{--@elseif($issued_for_type == 'JobOrder')--}}
                                {{--<input type="hidden" name="issued_for_id" id="issued_for_id_res" value="{{$card->id}}" />--}}
                            {{--@endif--}}


                        {{--</div>
                        <div class="row">--}}
                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.request_quantity')}}</label>
                                <input name="return_quantity" id="return_quantity" type="number" required min="0.01" step="0.01" class="form-control input-sm"
                                       value="@if(old('return_quantity')){{ old('return_quantity') }}@endif" >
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
                                    <input type="text" name="return_date" id="allocation_issue_date" class="form-control inpt_dt_pkr" required/>
                                    <span class="input-group-addon">
                                         <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.return_number')}}</label>
                                <input name="return_number" id="alloc_issue_number" type="text" required class="form-control input-sm" value="@if(old('return_number')){{ old('return_number') }}@endif" >
                            </div>
                            <div class="form-group col-md-6">
                                <label for="attachment_notes" class="control-label mb-10">{{__('vms::vehicle.attachment')}}</label>
                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                    <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                    <span class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_attachment')}}</span> <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                        <input type="file" name="return_attachment" id="return_attachment" class="upload" >
                                    </span>
                                    <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> {{__('vms::vehicle.delete')}}</span></a>
                                </div>
                            </div>
                        </div>
                        {{--</div>
                        <div class="row">--}}
                            <div class="row">
                                <div class="form-group col-md-12">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_no')}}</label>
                                    <select name="return_vehicle_id" id="return_reserved_vehicle_id" tabindex="1" class="select2 optional form-control" >
                                        <option></option>
                                        @forelse($vehicles as $vehicle)
                                            <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif >{{$vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en }} - {{$vehicle->vehicle_plate_no_ar.' '.$vehicle->vehicle_plate_char_ar }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                            </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.notes')}}</label>
                                <textarea name="return_notes" id="return_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                            </div>
                        </div>
                        {{--<div class="form-group pt-30 col-md-2">--}}
                            {{--<button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add')}}</button>--}}
                        {{--</div>--}}
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" id="saveBtnReservedReturn" form="returnReservedMaterialForm" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add')}}</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">{{__('vms::vehicle.close')}}</button>
            </div>
        </div>
    </div>
</div>


@section('addCustomScripts')
@parent

<script>
    function resetIssueReservedMaterialForm(){
        $('input[type=hidden]:not("#issued_for_type_res"):not("#issued_for_id_res")').val('');
        $("#issueReservedMaterialForm")[0].reset();
    }
      //////////Save Issue Reserved Material/////////////////
    $('form#issueReservedMaterialForm').submit(function(e){
        e.preventDefault();
        let itemsVehicleQuantitiesTable = $('table#itemsVehicleQuantitiesTable').DataTable();
        let storeItemIssuesTbl         = $('table#tblStoreItemIssues').DataTable();
        var formData                    = new FormData($('#issueReservedMaterialForm')[0]);
        formData.set('_token',$('meta[name="csrf-token"]').attr('content'));
        let url = $(this).attr('action');
        $.ajax({
            type: 'post',
            enctype: 'multipart/form-data',
            url ,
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
                    itemsVehicleQuantitiesTable.draw();
                    storeItemIssuesTbl.draw();
                    let current_reserved_total_price =  $('#total_issue_price').text();
                    $('#total_issue_price').text(parseFloat(current_reserved_total_price) + parseFloat(data.issue.total_price));
                    resetIssueReservedMaterialForm();
                    $('.modal').modal('hide');
                }
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            },
            complete: function () {
                $('body').unblock();
            }
        })
    });
</script>
@endsection

