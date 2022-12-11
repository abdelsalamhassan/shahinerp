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
                            <table id="tblStoreItemIssues"
                                   class="table table-condensed table-hover table-bordered display txt-center" >
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                    <th>id</th>
                                    <th>{{__('vms::vehicle.item_code')}}</th>
                                    <th>{{__('vms::vehicle.item_type')}}</th>
{{--                                    <th>{{__('vms::vehicle.part_number')}}</th>--}}
{{--                                    <th>{{__('vms::vehicle.trade_mark')}}</th>--}}
{{--                                    <th>{{__('vms::vehicle.store_item_name')}}</th>--}}
                                    <th>{{__('vms::vehicle.unit')}}</th>
                                    <th>{{__('vms::vehicle.quantity')}}</th>
                                    <th>{{__('vms::vehicle.issued_for')}}</th>
{{--                                    <th>{{__('vms::vehicle.piece_price')}}</th>--}}
                                    <th>{{__('vms::vehicle.total_price')}}</th>
                                    <th>{{__('vms::vehicle.issue_number')}}</th>
                                    <th>{{__('vms::vehicle.issue_date')}}</th>
                                    <th>{{__('vms::vehicle.vjob_km_read')}}</th>
                                    <th>{{__('vms::vehicle.added_by')}}</th>
                                    <th>{{__('vms::vehicle.added_date')}}</th>
                                    <th>{{__('vms::vehicle.notes')}}</th>
                                    <th>{{__('vms::vehicle.options')}}</th>
                                </tr>
                                </thead>

                                <tbody>
{{--                                @forelse($storeIssues as $issue)--}}
{{--                                    <tr>--}}
{{--                                        <td>{{$loop->iteration}}</td>--}}
{{--                                        <td>{{ $issue->storeItem->item_code }}</td>--}}
{{--                                        <td>{{ $issue->storeItem->itemType->item_type_name }}</td>--}}
{{--                                        <td>{{ $issue->storeItem->item_specifications }}</td>--}}
{{--                                        <td>@if($issue->storeItem->itemTrademark){{ $issue->storeItem->itemTrademark->trademark_name }}@endif</td>--}}
{{--                                        --}}{{--<td>{{ $issue->storeItem->item_description }}</td>--}}
{{--                                        <td>{{ $issue->storeItem->itemUnit->item_unit_name }}</td>--}}
{{--                                        <td>{{$issue->quantity}}</td>--}}
{{--                                        <td>--}}
{{--                                            @if($issue->issued_for)--}}
{{--                                                @if($issue->issued_for->plate_number)--}}
{{--                                                {{ $issue->issued_for->plate_number }}--}}
{{--                                                @elseif($issue->issued_for->job_order_number)--}}
{{--                                                    {{ $issue->issued_for->vehicle->plate_number }}<br />{{ $issue->issued_for->job_order_number }}--}}
{{--                                                @endif--}}
{{--                                            @else--}}
{{--                                                {{__('vms::vehicle.workshop')}}--}}
{{--                                            @endif--}}
{{--                                        </td>--}}
{{--                                        --}}{{--<td>{{$issue->unit_price}}</td>--}}
{{--                                        <td>{{$issue->total_price}}</td>--}}
{{--                                        <td>{{$issue->issue_number}}</td>--}}
{{--                                        <td>{{$issue->issue_date}}</td>--}}
{{--                                        <td>{{$issue->km_reading}}</td>--}}
{{--                                        <td>{{$issue->user->name}}</td>--}}
{{--                                        <td>{{$issue->created_at}}</td>--}}
{{--                                        <td>{{$issue->issue_notes}}</td>--}}
{{--                                        <td>--}}
{{--                                            @if($issue->issue_attachment)--}}
{{--                                                <a href="{{url('/vms')}}/StoreItemIssues/{{$issue->id}}/download" target="_blank">--}}
{{--                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm">--}}
{{--                                                        <i class="fa fa-download"></i>--}}
{{--                                                    </button>--}}
{{--                                                </a>--}}
{{--                                            @elseif($issue->issued_for && $issue->issued_for->job_order_attachment)--}}
{{--                                                <a href="{{url('/vms')}}/JobOrders/{{$issue->issued_for->id}}/download" target="_blank">--}}
{{--                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm">--}}
{{--                                                        <i class="fa fa-download"></i>--}}
{{--                                                    </button>--}}
{{--                                                </a>--}}
{{--                                            @else--}}
{{--                                                <button class="btn btn-default btn-icon-anim btn-square btn-xsm" onclick="uploadIssueAttachment('{{$issue->id}}')">--}}
{{--                                                    <i class="fa fa-upload"></i>--}}
{{--                                                </button>--}}
{{--                                            @endif--}}
{{--                                            <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/StoreItemIssues/{{$issue->id}}">--}}
{{--                                                @csrf--}}
{{--                                                @method('DELETE')--}}
{{--                                                <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">--}}
{{--                                                    <i class="fa fa-trash"></i>--}}
{{--                                                </button>--}}
{{--                                            </form>--}}
{{--                                        </td>--}}
{{--                                    </tr>--}}
{{--                                @empty--}}
{{--                                @endforelse--}}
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

<!-- Issue Attachments Modal -->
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
                        <label for="attachment_notes" class="control-label mb-10">{{__('vms::vehicle.attachment')}}</label>
                        <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                            <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                            <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_attachment')}}</span> <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                <input type="file" name="add_issue_attachment" id="add_issue_attachment" class="upload" required>
                            </span><a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text">{{__('vms::vehicle.delete')}}</span></a>
                        </div>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add_attachment')}}</button>
                    </div>
                </form>
{{--                </table>--}}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">{{__('vms::vehicle.close')}}</button>
            </div>
        </div>
    </div>
</div>



<!-- Issue Free Material Modal -->
{{--
<div id="modal_return_qty" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">إرجاع مواد إلى المستودع</h5>
            </div>
            <div class="modal-body">
                <div class="form-wrap">
                    <form action="{{url('/vms')}}/StoreItemIssues/return" method="post" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="item_issue_id" id="item_issue_id" required >
                        <div class="row">
                            <div class="form-group col-md-8">
                                <label class="control-label mb-10 text-left">إسم الصنف</label>
                                <select disabled name="return_store_item_id" id="return_store_item_id" class="select2 form-control" >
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
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">--}}
{{--__('vms::vehicle.vehicle_driver_id')--}}{{--
الكمية</label>
                                <input name="return_quantity" id="return_quantity" type="number" min="1" class="form-control input-sm" value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif" >
                            </div>
                        </div>
                        <div class="row">
                        </div>
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label for="attachment_notes" class="control-label mb-10">المرفق:</label>
                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                    <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                    <span class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">إختر المرفق</span> <span class="fileinput-exists btn-text">تغيير</span>
                                        <input type="file" name="return_attachment" id="return_attachment" class="upload" >
                                    </span>
                                    <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> حذف</span></a>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label class="control-label mb-10 text-left">الملاحظات</label>

                                <textarea name="return_notes" id="return_notes" class="form-control" rows="3" style="resize: none;"></textarea>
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
--}}

