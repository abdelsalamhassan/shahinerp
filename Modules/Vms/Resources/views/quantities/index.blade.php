@extends('layouts.main')

@section('pageContent')

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">كميات المواد بالمستودع</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div  class="pills-struct">
                            <ul role="tablist" class="nav nav-pills nav-pills-rounded" id="store_quantities_tab_menu">
                                <li class="active" role="presentation"><a aria-expanded="true"  data-toggle="tab" role="tab" id="free_quantities_tab_lnk" href="#free_quantities_table_tab">مواد مستودع الورشة</a></li>
                                <li role="presentation"><a  data-toggle="tab" id="reserved_quantities_table_lnk" role="tab" href="#reserved_quantities_table_tab" aria-expanded="false">المواد المخصصة للمركبات</a></li>

                            </ul>
                            <div class="tab-content" id="store_quantities_tab">
                                <div id="free_quantities_table_tab" class="tab-pane fade active in" role="tabpanel">
                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table class="table table-condensed table-hover table-bordered display txt-center datatables" >
                                                <thead class="bg-primary txt-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>إسم الصنف</th>
                                                    <th>الكمية</th>
                                                    <th>الخيارات</th>
                                                </tr>
                                                </thead>

                                                <tbody>
                                                @forelse($itemsFreeQuantities as $freeQuantity)
                                                    <tr>
                                                        <td>{{$loop->iteration}}</td>
                                                        <td>
                                                            {{ $freeQuantity->itemType->item_type_ar }} -
                                                            {{ $freeQuantity->itemTrademark->item_trademark_ar }} -
                                                            {{ $freeQuantity->item_specifications }}
                                                        </td>
                                                        <td>{{ intval($freeQuantity->itemFreeQuantity())}}</td>
                                                        <td>
                                                            <a href="/vms/StoreItemQuantities/{{$freeQuantity->id}}/newEntry" target="_blank" title="إدخال كمية للمستودع">
                                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                                    <i class="fa fa-plus"></i>
                                                                </button>
                                                            </a>
                                                            @if( $freeQuantity->itemFreeQuantity() )
                                                                <form onsubmit="return false" class="inline-block">
                                                                    <input type="hidden" class="hid_store_item_id" value="{{ $freeQuantity->id }}">
                                                                    <input type="hidden" class="hid_free_qty" value="{{ intval($freeQuantity->itemFreeQuantity())}}">
                                                                    <button class="btn btn-danger btn-icon-anim btn-square btn-xsm btn_issue_free_qty">
                                                                        <i class="fa fa-minus"></i>
                                                                    </button>
                                                                </form>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @empty
                                                @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div id="reserved_quantities_table_tab" class="tab-pane fade" role="tabpanel">
                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table class="table table-condensed table-hover table-bordered display txt-center datatables" >
                                                <thead class="bg-primary txt-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>إسم الصنف</th>
                                                    <th>الكمية</th>
                                                    <th>مخصصة إلى</th>
                                                    <th>الخيارات</th>
                                                </tr>
                                                </thead>

                                                <tbody>
                                                @forelse($itemsReservations as $reservation)
                                                    @foreach($reservation->itemReservedQuantities as $reservedQuantity)
                                                    <tr>
                                                        <td>{{$loop->iteration}}</td>
                                                        <td>
                                                            {{ $reservation->itemType->item_type_ar }} -
                                                            {{ $reservation->itemTrademark->item_trademark_ar }} -
                                                            {{ $reservation->item_specifications }}
                                                        </td>
                                                        <td>{{ $reservedQuantity->available_quantity }}</td>
                                                        <td>
                                                            {{ $reservedQuantity->vehicle->vehicle_plate_no_ar.' '.$reservedQuantity->vehicle->vehicle_plate_char_ar }}</td>
                                                        <td>
                                                            @if( $reservedQuantity->available_quantity )
                                                                <form onsubmit="return false" class="inline-block">
                                                                    <input type="hidden" class="hid_item_id" value="{{ $reservation->id }}">
                                                                    <input type="hidden" class="hid_vehicle_id" value="{{ $reservedQuantity->vehicle->id }}">
                                                                    <input type="hidden" class="hid_qty_id" value="{{ $reservedQuantity->id }}">
                                                                    <input type="hidden" class="hid_qty" value="{{ $reservedQuantity->available_quantity}}">
                                                                    <button class="btn btn-danger btn-icon-anim btn-square btn-xsm btn_issue_reserved_qty">
                                                                        <i class="fa fa-minus"></i>
                                                                    </button>
                                                                </form>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                @empty
                                                @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /DataTable Row -->


    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">مخرجات المستودع</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>إسم الصنف</th>
                                        <th>الكمية</th>
                                        <th>صرف إلى</th>
                                        <th>أضيف بواسطة</th>
                                        <th>أضيف بتاريخ</th>
                                        <th>الخيارات</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($storeIssues as $issue)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>
                                                {{ $issue->storeItem->itemType->item_type_ar }} -
                                                {{ $issue->storeItem->itemTrademark->item_trademark_ar }} -
                                                {{ $issue->storeItem->item_specifications }}
                                            </td>
                                            <td>{{$issue->quantity}}</td>
                                            <td>
                                                @if($issue->vehicle)
                                                    {{$issue->vehicle->vehicle_plate_no_ar.' '.$issue->vehicle->vehicle_plate_char_ar }}
                                                @else
                                                    {{'للورشة'}}
                                                @endif
                                            </td>
                                            <td>{{$issue->user->name}}</td>
                                            <td>{{$issue->created_at}}</td>
                                            <td>
                                                @if($issue->issue_attachment)
                                                    <a href="/vms/StoreItemIssues/{{$issue->id}}/download" target="_blank">
                                                        <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-download"></i>
                                                        </button>
                                                    </a>
                                                    @else
                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm" onclick="uploadAttachment('{{$issue->id}}')">
                                                        <i class="fa fa-upload"></i>
                                                    </button>
                                                @endif
                                                <form class="inline-block frm_del_vClassification" method="post" action="/vms/StoreItemIssues/{{$issue->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /DataTable Row -->



    <!-- Issue Free Material Modal -->
    <div id="modal_issue_free_qty" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">صرف مواد من المستودع</h5>
                </div>
                <div class="modal-body">
                    <div class="form-wrap">
                        <form action="/vms/StoreItemIssues/IssueFreeMaterial" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">إسم الصنف</label>
                                    <select name="store_item_id" id="store_item_id" class="select2 form-control" >
                                        @forelse($storeItems as $storeItem)
                                            <option value="{{$storeItem->id}}" @if($storeItem->id == old('store_item_id')) selected @endif>
                                                {{ $storeItem->itemType->item_type_ar }} -
                                                {{ $storeItem->itemTrademark->item_trademark_ar }} -
                                                {{ $storeItem->item_specifications }}
                                                ({{ $storeItem->itemUnit->item_unit_ar }})
                                            </option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">صرف إلى</label>
                                    <select name="vehicle_id" id="vehicle_id" class="form-control select2">
                                        @forelse($vehicles as $vehicle)
                                            <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif >{{$vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en }} - {{$vehicle->vehicle_plate_no_ar.' '.$vehicle->vehicle_plate_char_ar }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_driver_id')--}}الكمية المطلوبة</label>
                                    <input name="quantity" id="quantity" type="number" min="1" class="form-control input-sm" value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif" >
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="attachment_notes" class="control-label mb-10">المرفق:</label>
                                    <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                        <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                        <span class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">إختر المرفق</span> <span class="fileinput-exists btn-text">تغيير</span>
                                        <input type="file" name="issue_attachment" id="issue_attachment" class="upload" >
                                    </span>
                                        <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> حذف</span></a>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">الملاحظات</label>

                                    <textarea name="issue_notes" id="issue_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                </div>
                            </div>
                            <div class="form-group pt-30 col-md-2">
                                <button type="submit" class="btn btn-primary btn-icon-anim">إضافة</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Issue Reserved Material Modal -->
    <div id="modal_issue_reserved_qty" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">صرف مواد مخصصة من المستودع</h5>
                </div>
                <div class="modal-body">
                    <div class="form-wrap">
                        <form action="/vms/StoreItemIssues/IssueReservedMaterial" method="post" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="quantity_id" id="hid_issue_qty_id" required >
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">إسم الصنف</label>
                                    <select disabled name="store_item_id" id="issue_store_item_id" class="select2 form-control" >
                                        @forelse($storeItems as $storeItem)
                                            <option value="{{$storeItem->id}}" @if($storeItem->id == old('store_item_id')) selected @endif>
                                                {{ $storeItem->itemType->item_type_ar }} -
                                                {{ $storeItem->itemTrademark->item_trademark_ar }} -
                                                {{ $storeItem->item_specifications }}
                                                ({{ $storeItem->itemUnit->item_unit_ar }})
                                            </option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">صرف إلى</label>
                                    <select name="vehicle_id" id="issue_vehicle_id" class="form-control select2">
                                        @forelse($vehicles as $vehicle)
                                            <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif >{{$vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en }} - {{$vehicle->vehicle_plate_no_ar.' '.$vehicle->vehicle_plate_char_ar }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_driver_id')--}}الكمية المطلوبة</label>
                                    <input name="quantity" id="quantity" type="number" min="1" class="form-control input-sm" value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif" >
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="attachment_notes" class="control-label mb-10">المرفق:</label>
                                    <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                        <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                        <span class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">إختر المرفق</span> <span class="fileinput-exists btn-text">تغيير</span>
                                        <input type="file" name="issue_attachment" id="issue_attachment" class="upload" >
                                    </span>
                                        <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> حذف</span></a>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">الملاحظات</label>

                                    <textarea name="issue_notes" id="issue_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                </div>
                            </div>
                            <div class="form-group pt-30 col-md-2">
                                <button type="submit" class="btn btn-primary btn-icon-anim">إضافة</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Vehicle Attachments Modal -->
    <div id="issue_attachment_modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog bd-example-modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">مرفقات عملية الإخراج</h5>
                </div>
                <div class="modal-body">
                    <form id="frm_add_issue_attachment" method="post" action="" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="attachment_notes" class="control-label mb-10">المرفق:</label>
                            <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">إختر المرفق</span> <span class="fileinput-exists btn-text">تغيير</span>
                                <input type="file" name="add_issue_attachment" id="add_issue_attachment" class="upload" required>
                            </span><a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> حذف</span></a>
                            </div>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-icon-anim">إضافة المرفق</button>
                        </div>
                    </form>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('addCustomScripts')
    <script>
        $(document).ready(function(){
            $('button.btn_issue_free_qty').click(function () {
                var item_id = parseInt($(this).parent().find('input.hid_store_item_id').val());
                var qty     = parseInt($(this).parent().find('input.hid_free_qty').val());
                if(isNaN(item_id) || isNaN(qty) || item_id < 1 || qty <1){
                    showError('خطا','خطا فى بيانات أو كمية الصنف ')
                }else{
                    $('select#store_item_id option').attr('disabled',true);
                    $("select#store_item_id option[value='"+item_id+"']").attr('disabled',false);
                    $('select#store_item_id').val(item_id).select2().trigger('change');
                    $('input#quantity').attr('max',qty).val(qty);
                    $('div#modal_issue_free_qty').modal();
                }
            });

            $('button.btn_issue_reserved_qty').click(function () {
                var item_id     = parseInt($(this).parent().find('input.hid_item_id').val());
                var vehicle_id  = parseInt($(this).parent().find('input.hid_vehicle_id').val());
                var qty_id      = parseInt($(this).parent().find('input.hid_qty_id').val());
                var qty         = parseInt($(this).parent().find('input.hid_qty').val());
                if(isNaN(item_id) || isNaN(vehicle_id) || isNaN(qty_id) || isNaN(qty) || item_id < 1 || vehicle_id <1 || qty_id < 1 || qty <1){
                    showError('خطا','خطا فى بيانات أو كمية الصنف ')
                }else{
                    $('select#issue_store_item_id').val(item_id).trigger('change');

                    $('select#issue_vehicle_id option').attr('disabled',true);
                    $("select#issue_vehicle_id option[value='"+vehicle_id+"']").attr('disabled',false);
                    $('select#issue_vehicle_id').val(vehicle_id).select2().trigger('change');

                    $('input#hid_issue_qty_id').val(qty_id);
                    $('input#quantity').attr('max',qty).val(qty);
                    $('div#modal_issue_reserved_qty').modal();
                }
            });
        });

        function uploadAttachment(issue_id) {

            action_url = '/vms/StoreItemIssues/'+issue_id+'/upload';
            $('form#frm_add_issue_attachment').attr('action',action_url);
            $('div#issue_attachment_modal').modal();
        }
    </script>
@endsection
