@extends('layouts.main')
@section('pageContent')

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
                            <table id="datable_1"
                                   class="table table-condensed table-hover table-bordered display txt-center">
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                    <th>{{__('vms::vehicle.store_item_name')}}</th>
                                    <th>{{__('vms::vehicle.quantity')}}</th>
                                    <th>{{__('vms::vehicle.issued_for')}}</th>
                                    <th>{{__('vms::vehicle.added_by')}}</th>
                                    <th>{{__('vms::vehicle.added_date')}}</th>
                                    <th>{{__('vms::vehicle.options')}}</th>
                                </tr>
                                </thead>

                                <tbody>
                                @forelse($storeIssues as $issue)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>
                                            {{--{{ $issue->storeItem->itemType->item_type_ar }} -
                                            {{ $issue->storeItem->itemTrademark->item_trademark_ar }} -
                                            {{ $issue->storeItem->item_specifications }}--}}
                                            {{ $issue->storeItem->item_description_ar }}
                                        </td>
                                        <td>{{$issue->quantity}}</td>
                                        <td>
                                            @if($issue->vehicle)
                                                {{$issue->vehicle->vehicle_plate_no_ar.' '.$issue->vehicle->vehicle_plate_char_ar }}
                                            @else
                                                {{__('vms::vehicle.workshop')}}
                                            @endif
                                        </td>
                                        <td>{{$issue->user->name}}</td>
                                        <td>{{$issue->created_at}}</td>
                                        <td>
                                            @if($issue->issue_attachment)
                                                <a href="/kitcheninventory/StoreItemIssues/{{$issue->id}}/download"
                                                   target="_blank">
                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-download"></i>
                                                    </button>
                                                </a>
                                            @else
                                                <button class="btn btn-default btn-icon-anim btn-square btn-xsm"
                                                        onclick="uploadAttachment('{{$issue->id}}')">
                                                    <i class="fa fa-upload"></i>
                                                </button>
                                            @endif
                                            <form class="inline-block frm_del_vClassification" method="post"
                                                  action="/kitcheninventory/StoreItemIssues/{{$issue->id}}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-danger btn-icon-anim btn-square btn-xsm">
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

<!-- Issue Attachments Modal -->
<div id="issue_attachment_modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
     aria-hidden="true" style="display: none;">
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
                        <label for="attachment_notes"
                               class="control-label mb-10">{{__('vms::vehicle.attachment')}}</label>
                        <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                            <div class="form-control" data-trigger="fileinput"><i
                                        class="glyphicon glyphicon-file fileinput-exists"></i> <span
                                        class="fileinput-filename"></span></div>
                            <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i
                                        class="fa fa-upload"></i> <span
                                        class="fileinput-new btn-text">{{__('vms::vehicle.choose_attachment')}}</span> <span
                                        class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                <input type="file" name="add_issue_attachment" id="add_issue_attachment" class="upload"
                                       required>
                            </span><a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists"
                                      data-dismiss="fileinput"><i class="fa fa-trash"></i><span
                                        class="btn-text">{{__('vms::vehicle.delete')}}</span></a>
                        </div>
                    </div>
                    <div class="form-group">
                        <button type="submit"
                                class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add_attachment')}}</button>
                    </div>
                </form>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">{{__('vms::vehicle.close')}}</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('addCustomScripts')

    @include('kitcheninventory::issues.script')
@endsection

