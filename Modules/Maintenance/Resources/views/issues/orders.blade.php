@extends('layouts.main')

@section('addStyles')
    <style>
        button#createOrder span i {
            color: #ffffff;
        }

        button#createOrder:hover>span i {
            color: #d2252b;
        }

    </style>
@endsection

@section('pageContent')
    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{ __('maintenance::maintenance.orders') }} </h6>
                    </div>
                    <div class="pull-right">

                        <button id="createOrder" class="btn btn-primary btn-lable-wrap left-label btn-icon-anim">
                            <span class="btn-text">{{ __('maintenance::maintenance.new_issue') }}</span>
                            <span class="btn-label">
                                <i class="fa fa-plus"></i>
                            </span>
                        </button>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="datable_1"
                                    class="table table-condensed responsive table-hover table-bordered display txt-center">
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th> {{ __('maintenance::maintenance.issue_order_number') }}</th>
                                            <th> {{ __('maintenance::maintenance.issue_order_date') }}</th>
                                            <th> {{ __('maintenance::maintenance.request_status') }}</th>
                                            <th> {{ __('maintenance::maintenance.order_cost') }}</th>
                                            <th> {{ __('maintenance::maintenance.added_by') }}</th>
                                            <th> {{ __('maintenance::maintenance.order_type') }}</th>
                                            <th> {{ __('maintenance::maintenance.notes') }} </th>
                                            <th>{{ __('maintenance::maintenance.options') }}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse($issueOrders as $issueOrder)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td class="font-weight-bold">{{ $issueOrder->number }}</td>
                                                <td>{{ $issueOrder->date }}</td>
                                                <td>
                                                    @if (!$issueOrder->is_saved)
                                                        <span
                                                            class="label label-default font-15 bold">{{ __('maintenance::maintenance.under_creation') }}</span>
                                                    @elseif($issueOrder->is_saved)
                                                        <span class="label label-success font-15 bold">
                                                            {{ __('maintenance::maintenance.order_saved') }}</span>
                                                    @else
                                                        <span class="label label-warning font-15 bold">
                                                            {{ __('maintenance::maintenance.unknown') }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($issueOrder->is_saved)
                                                        {{ $issueOrder->total_price }}
                                                    @else
                                                        <span class="label label-warning font-15 bold">
                                                            {{ __('maintenance::maintenance.issue_order_must_saved') }}
                                                        </span>
                                                    @endif
                                                </td>

                                                <td>{{ $issueOrder->user->name }}</td>
                                                <td>NO: {{ $issueOrder->type_id }}--{{ $issueOrder->type }} </td>
                                                <td>{{ $issueOrder->notes }}</td>

                                                <td>
                                                    <a href="{{ url('/maintenance') }}/IssueOrders/{{ $issueOrder->id }}"
                                                        target="_blank">
                                                        <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-folder-open"></i>
                                                        </button>
                                                    </a>
                                                    @if ($issueOrder->attachment)

                                                        <a href="{{ url('/maintenance') }}/IssueOrders/{{ $issueOrder->id }}/download"
                                                            target="_blank">
                                                            <button
                                                                class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                                <i class="fa fa-download"></i>
                                                            </button>
                                                        </a>
                                                    @endif
                                                    @if (!$issueOrder->is_saved)
                                                        <form class="inline-block frm_del_vClassification" method="post"
                                                            action="{{ url('/maintenance') }}/IssueOrders/{{ $issueOrder->id }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button"
                                                                class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endif

                                                    @if (!Auth::user()->hasPermission('Maintenance Issue Orders', 'Update'))

                                                        @if ($issueOrder->is_saved)
                                                            <form class="btn-group" method="post"
                                                                action="{{ url('/maintenance') }}/IssueOrders/reopen/{{ $issueOrder->id }}">
                                                                @method('PUT')
                                                                @csrf
                                                                <div class="btn-group-sm">
                                                                    <button type="button"
                                                                        class="btn btn-danger  btn-anim submit_button reOpen txt-light">
                                                                        <i class="glyphicon glyphicon-repeat"></i>
                                                                        <span
                                                                            class="btn-text">{{ __('maintenance::maintenance.reopen') }}</span>
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        @endif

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
                </div>
            </div>
        </div>
    </div>
    <!-- /DataTable Row -->

    <!-- Issue Order  Modal -->
    <div id="modal_issue_order" class="modal  fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"
        style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">Issue Order Details</h5>
                </div>
                <div class="modal-body">
                    <div class="form-wrap">
                        <form method="post" action="{{ url('/maintenance') }}/IssueOrders">
                            @csrf
                            <div class="row">

                                <div class="form-group col-md-12" id="dateDiv">
                                    <label class="control-label mb-10 text-left">Issue Order Date</label>
                                    <div class="input-group date">
                                        <input name="orderDate" id="orderDate" type="text"
                                            class="form-control  orderDatePicker" required>
                                        <span class="input-group-addon">
                                            <span class="fa fa-calendar"></span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">
                                        {{ __('maintenance::maintenance.order_type') }} </label>
                                    <select name="issueType" id="IssueType" class="select2 form-control">
                                        <option value="">Choose Issue Order For:</option>
                                        <option value="maintenanceJobOrder">Job Order</option>
                                        <option value="maintenanceRequest">Maintenance Request</option>
                                        <option value="maintenanceDaily">Daily Store Issues</option>
                                    </select>
                                </div>

                                <div class="form-group col-md-6" id="TypeSelect">
                                </div>

                            </div>

                            <div class="form-group pt-30 col-md-2">
                                <button type="submit" class="btn btn-primary btn-icon-anim">Create</button>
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



@endsection


@section('addCustomScripts')
    <script>
        $(document).ready(function() {

            var today = new Date();
            today.setDate(today.getDate());

            $('input.orderDatePicker').datetimepicker({
                format: 'YYYY-MM-DD',
                maxDate: today
            });

            $('#createOrder').click(function() {
                $('div#modal_issue_order').modal();
            });


            // Select Issue Order Type

            $('#IssueType').on('change', function() {

                if ($(this).val() == "maintenanceJobOrder") {
                    $('#dateDiv').show();
                    $('#orderDate').attr('required');
                    $('#TypeSelect').empty();
                    $('#TypeSelect').append(
                        '<label class="control-label mb-10 text-left">  {{ __('maintenance::maintenance.JobNumber') }} </label>' +
                        '<select name="jobNumber" id="JobNumber" class="select2 form-control" required>' +
                        '<option value="">Choose Job Order</option>' +
                        @forelse($jobOrders as $job)'+
                            '<option value="{{ $job->id }}">
                                {{ $job->job_order_number . ' ' . $job->location->ar_name . ' ' . $job->location->en_name }}</option>'+
                        '@empty'+
                            '@endforelse' +
                        '</select>'
                    );
                    $('#JobNumber').select2();

                } else if ($(this).val() == "maintenanceRequest") {
                    $('#dateDiv').show();
                    $('#orderDate').attr('required');
                    $('#TypeSelect').empty();
                    $('#TypeSelect').append(
                        '<label class="control-label mb-10 text-left">  {{ __('maintenance::maintenance.RequestNumber') }} </label>' +
                        '<select name="requestNumber" id="RequestNumber" class="select2 form-control" required>' +
                        '<option value="">Choose Maintenance Requests</option>' +
                        @forelse($maintenanceRequests as $request)'+
                            '<option value="{{ $request->id }}">{{ $request->request_number }}</option>'+
                        '@empty'+
                            '@endforelse' +
                        '</select>'
                    );
                    $('#RequestNumber').select2();
                } else if ($(this).val() == "maintenanceDaily") {
                    $('#TypeSelect').empty();
                    $('#orderDate').removeAttr('required');
                } else {
                    $('#TypeSelect').empty();
                }

            });

            // END Select Issue Order Type
            $('body').on('click', 'button.frm_del_vClassification_submit', function() {
                var clickedButton = $(this);
                swal({
                    title: "هل تريد حقا حذف العنصر ؟",
                    text: "سيتم حذف العنصر نهائيا من النظام",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "حذف العنصر",
                    cancelButtonText: "إلغاء",
                    closeOnConfirm: false
                }, function(isConfirmed) {
                    if (isConfirmed) {
                        clickedButton.closest('form').submit();
                    } else {
                        return false;
                    }
                });
            });
        });

        $('body').on('click', 'button.reOpen', function() {
            var clickedButton = $(this);
            swal({
                title: "Open Problem Policy",
                text: "Maintenance Work Will be Starting again !!",
                type: "error",
                showCancelButton: true,
                dangerMode: true,
                confirmButtonText: "ReOpen",
                cancelButtonText: "Cancel",
                closeOnConfirm: false
            }, function(isConfirmed) {
                if (isConfirmed) {
                    clickedButton.closest('form').submit();
                } else {
                    return false;
                }
            }); //end of swal notification
        });
    </script>
@endsection
