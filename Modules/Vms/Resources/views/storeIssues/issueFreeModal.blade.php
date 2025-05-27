<!-- Issue Free Material Modal -->
<div id="modal_issue_free_qty" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">{{__('vms::vehicle.issueStoreItems')}}</h5>
            </div>
            <div class="modal-body">
                <div class="form-wrap">
                    {{--<form action="" method="post" enctype="multipart/form-data" id="issueFreeMaterialForm">--}}
                    <form action="{{url('/vms')}}/StoreItemIssues/IssueFreeMaterial" method="post" enctype="multipart/form-data" id="issueFreeMaterialForm">
                        @csrf
                        <input type="hidden" name="issued_for_type" id="issued_for_type" value="{{$issued_for_type}}" />
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_name')}}</label>
                                <select name="store_item_id" id="store_item_id" class="select2 form-control" >
                                    @forelse($storeItems as $storeItem)
                                        <option value="{{$storeItem->id}}" @if($storeItem->id == old('store_item_id')) selected @endif>
                                            {{ $storeItem->item_code }} - {{ $storeItem->item_description }} - {{ $storeItem->itemUnit->item_unit_name }}
                                        </option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            @if($issued_for_type == 'Vehicle')
                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.issueFor')}}</label>
                                <select name="issued_for_id" id="vehicle_id" class="form-control @if($issued_for_type != 'Vehicle') select2 @else select2optionalv @endif">
                                    @if($issued_for_type == 'Vehicle')
                                    <option></option>
                                    @endif
                                    @forelse($vehicles as $vehicle)
                                        <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif >{{ $vehicle->plate_number }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                                @elseif($issued_for_type == 'JobOrder')
                                <input type="hidden" name="issued_for_id" id="issued_for_id" value="{{$card->id}}" />
                            @endif
                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.required_quantity')}}</label>
                                <input name="quantity" id="quantity" required type="number" min="0.01" step="0.01" class="form-control input-sm" value="@if(old('quantity')){{ old('quantity') }}@endif" >
                            </div>
                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.issue_date')}}</label>
                                <div class="input-group date select_date3">
                                    <input type="text" name="issue_date" id="free_issue_date" class="form-control inpt_dt_pkr" required/>
                                    <span class="input-group-addon">
                                         <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                </div>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.issue_number')}}</label>
                                <input name="issue_number" id="free_issue_number" type="text" required class="form-control input-sm" value="@if(old('issue_number')){{ old('issue_number') }}@endif" >
                            </div>
                            @if($issued_for_type == 'JobOrder')
                                <div class="clearfix"></div>
                            @endif
                            <div class="form-group col-md-6">
                                <label for="attachment_notes" class="control-label mb-10">{{__('vms::vehicle.attachment')}}</label>
                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                    <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                    <span class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_attachment')}}</span> <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                        <input type="file" name="issue_attachment" id="issue_attachment" class="upload" >
                                    </span>
                                    <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text">{{__('vms::vehicle.delete')}} </span></a>
                                </div>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vjob_km_read')}}</label>
                                <input name="km_reading" id="km_reading" type="number" min="1" class="form-control input-sm" value="@if(old('km_reading')){{ old('km_reading') }}@else{{'1000'}}@endif" >
                            </div>
                            @if($issued_for_type == 'JobOrder')
                                <div class="clearfix"></div>
                            @endif
                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.notes')}}</label>

                                <textarea name="issue_notes" id="issue_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                            </div>
                        </div>
                        <div class="form-group pt-30 col-md-2">
                            {{--<button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add')}}</button>--}}
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" id="saveBtnIssue" form="issueFreeMaterialForm" class="btn btn-primary fa fa-plus" style="height: 40px;">{{__('vms::vehicle.add')}}</button>
                <button type="button" class="btn btn-default" data-dismiss="modal" style="height: 40px; width: 90px;">{{__('vms::vehicle.close')}}</button>
            </div>
        </div>
    </div>
</div>


<div id="modal_compIssue_free_qty" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">{{__('vms::vehicle.issueStoreItems')}}</h5>
            </div>
            <div class="modal-body">
                <div class="form-wrap">
                    {{--<form action="" method="post" enctype="multipart/form-data" id="compIssueFreeMaterialForm">--}}
                    <form action="{{url('/vms')}}/StoreItemCompIssues/CompIssueFreeMaterial" method="post" enctype="multipart/form-data" id="compIssueFreeMaterialForm">
                        @csrf
                        <input type="hidden" name="issued_for_type" id="issued_for_type" value="{{$issued_for_type}}" />
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_name')}}</label>
                                <select name="store_item_id" id="store_item_id" class="select2 form-control" >
                                    @forelse($storeItems as $storeItem)
                                        <option value="{{$storeItem->id}}" @if($storeItem->id == old('store_item_id')) selected @endif>
                                            {{ $storeItem->item_code }} - {{ $storeItem->item_description }} - {{ $storeItem->itemUnit->item_unit_name }}
                                        </option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            @if($issued_for_type == 'Vehicle')
                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.issueFor')}}</label>
                                <select name="issued_for_id" id="vehicle_id" class="form-control @if($issued_for_type != 'Vehicle') select2 @else select2optionalv @endif">
                                    @if($issued_for_type == 'Vehicle')
                                    <option></option>
                                    @endif
                                    @forelse($vehicles as $vehicle)
                                        <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif >{{ $vehicle->plate_number }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                                @elseif($issued_for_type == 'JobOrder')
                                <input type="hidden" name="issued_for_id" id="issued_for_id" value="{{$card->id}}" />
                            @endif
                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.required_quantity')}}</label>
                                <input name="quantity" id="quantity" required type="number" min="0.01" step="0.01" class="form-control input-sm" value="@if(old('quantity')){{ old('quantity') }}@endif" >
                            </div>

                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.issue_date')}}</label>
                                <div class="input-group date select_date3">
                                    <input type="text" name="issue_date" id="free_issue_date" class="form-control inpt_dt_pkr" required/>
                                    <span class="input-group-addon">
                                         <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                </div>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.issue_number')}}</label>
                                <input name="issue_number" id="free_issue_number" type="text" required class="form-control input-sm" value="@if(old('issue_number')){{ old('issue_number') }}@endif" >
                            </div>
                            @if($issued_for_type == 'JobOrder')
                                <div class="clearfix"></div>
                            @endif
                            <div class="form-group col-md-6">
                                <label for="attachment_notes" class="control-label mb-10">{{__('vms::vehicle.attachment')}}</label>
                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                    <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                    <span class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_attachment')}}</span> <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                        <input type="file" name="issue_attachment" id="issue_attachment" class="upload" >
                                    </span>
                                    <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text">{{__('vms::vehicle.delete')}} </span></a>
                                </div>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vjob_km_read')}}</label>
                                <input name="km_reading" id="km_reading" type="number" min="1" class="form-control input-sm" value="@if(old('km_reading')){{ old('km_reading') }}@else{{'1000'}}@endif" >
                            </div>
                            @if($issued_for_type == 'JobOrder')
                                <div class="clearfix"></div>
                            @endif
                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.notes')}}</label>

                                <textarea name="issue_notes" id="issue_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                            </div>
                        </div>
                        <div class="form-group pt-30 col-md-2">
                            {{--<button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add')}}</button>--}}
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" id="saveBtnIssue" form="compIssueFreeMaterialForm" class="btn btn-primary fa fa-plus" style="height: 40px;">{{__('vms::vehicle.add')}}</button>
                <button type="button" class="btn btn-default" data-dismiss="modal" style="height: 40px; width: 90px;">{{__('vms::vehicle.close')}}</button>
            </div>
        </div>
    </div>
</div>


@section('addCustomScripts')
@parent

<script>
    function resetFreeMaterialForm(){
        $('#issueFreeMaterialForm input[type=hidden]:not("#issued_for_type"):not("#issued_for_id")').val('');
        $("#issueFreeMaterialForm")[0].reset();

        @if(isset($issued_for_type) && $issued_for_type == 'Vehicle')
        $('select.select2optionalv').val('').trigger('change');
        @endif
    }

    function resetCompFreeMaterialForm(){
        $('#compIssueFreeMaterialForm input[type=hidden]:not("#issued_for_type"):not("#issued_for_id")').val('');
        $("#compIssueFreeMaterialForm")[0].reset();

        @if(isset($issued_for_type) && $issued_for_type == 'Vehicle')
        $('select.select2optionalv').val('').trigger('change');
        @endif
    }
      //////////Save Issue Free Material/////////////////
    $(document).ready(function(){
        $('form#issueFreeMaterialForm').submit(function(e){
            e.preventDefault();
            let itemsFreeQuantitiesTbl = $('table#itemsFreeQuantitiesTable').DataTable();
            let storeItemIssuesTbl = $('table#tblStoreItemIssues').DataTable();
            let totalIssuePriceTbl = $('table#total_issue_price').DataTable();
            var formData = new FormData($('#issueFreeMaterialForm')[0]);
            formData.set('_token',$('meta[name="csrf-token"]').attr('content'));
             let url = $(this).attr('action');
            {{--let url= "{{route('StoreItemIssues.issueFreeQuantity')}}";--}}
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
                        itemsFreeQuantitiesTbl.draw();
                        storeItemIssuesTbl.draw();
                        let current_total_price =  $('#total_issue_price').text();
                        $('#total_issue_price').text(parseFloat(current_total_price) + parseFloat(data.issues.total_price));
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

        //////////////////////////////////////// For CompIssues /////////////////////
        $('form#compIssueFreeMaterialForm').submit(function(e){
            e.preventDefault();
            let itemsFreeCompQuantitiesTbl = $('table#itemsFreeCompQuantitiesTable').DataTable();
            let storeItemCompIssuesTbl = $('table#tblStoreItemCompIssues').DataTable();
            let totalCompIssuePriceTbl = $('table#total_compIssue_price').DataTable();
            var formData = new FormData($('#compIssueFreeMaterialForm')[0]);
            formData.set('_token',$('meta[name="csrf-token"]').attr('content'));
            let url = $(this).attr('action');
            {{--let url= "{{route('StoreItemCompIssues.issueFreeCompQuantity')}}";--}}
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
                        itemsFreeCompQuantitiesTbl.draw();
                        storeItemCompIssuesTbl.draw();
                        let current_compTotal_price =  $('#total_compIssue_price').text();
                        $('#total_compIssue_price').text(parseFloat(current_compTotal_price) + parseFloat(data.issues.total_price));
                        resetCompFreeMaterialForm();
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


        @if(isset($issued_for_type) && $issued_for_type == 'Vehicle')
        $('select.select2optionalv').select2({
            placeholder: '{{__('vms::vehicle.workshop_inventory')}}',
            allowClear:true
        }).trigger('change');
        @endif
    });

</script>
@endsection
