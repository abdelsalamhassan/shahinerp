@extends('layouts.main')

@section('pageContent')
    <div class="col-md-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                @if(Auth::user()->hasPermission('Strumis SalesQuotationReport', 'Create'))
                    <button type="button" class="btn btn-primary btn-icon-anim" data-toggle="modal" data-target="#createSalesQuotationReportModal">
                        <i class="fa fa-plus"></i> Create Sales Quotation Report
                    </button>
                @endif
                <div class="pull-left">
                    <h6 class="panel-title txt-dark"></h6>
                </div>
                <div class="clearfix"></div>
            </div>
            <br>
            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table id="SalesQuotationReportsTable" class="table table-condensed table-hover table-bordered display txt-center" style="width: 100%;">
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                    <th>ID</th>
                                    <th>Revision</th>
                                    <th>Enquiry</th>
                                    <th>Customer</th>
                                    <th>Estimation Date</th>
                                    <th>Estimation Cost</th>
                                    <th>Quotation Date</th>
                                    <th>Quotation Cost</th>
                                    <th>Status</th>
                                    <th>Added By</th>
                                    <th>Created At</th>
                                    <th>Updated At</th>
                                    <th>Options</th>
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Sales Quotation Report Modal -->
    <div class="modal fade" id="createSalesQuotationReportModal" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Create Sales Quotation Report</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="salesQuotationReportForm" method="post">
                        @csrf
                        <input type="hidden" name="form_submit" value="1">

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="control-label mb-10">Revision</label>
                                <input type="number" name="revision" id="revision" class="form-control" value="0" min="0" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="control-label mb-10">Customer</label>
                                <select name="CustomerID" id="CustomerID" class="form-control select2" required>
                                    <option value="">Select Customer</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->CustomerID }}">{{ $customer->Name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="control-label mb-10">Enquiry</label>
                                <select name="EnquiryID" id="EnquiryID" class="form-control select2" required>
                                    <option value="">Select Enquiry</option>
                                    @foreach($enquiries as $enquiry)
                                        <option value="{{ $enquiry->EnquiryID }}">{{ $enquiry->Name }}</option>
                                    @endforeach
                                </select>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="control-label mb-10">Estimation Date</label>
                                <div class="input-group date datetimepicker1">
                                    <input type="text" name="estimation_date" id="estimation_date" class="form-control" required>
                                    <span class="input-group-addon">
                                        <span class="fa fa-calendar"></span>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-6 form-group">
                                <label class="control-label mb-10">Estimation Cost</label>
                                <input type="number" name="estimation_cost" id="estimation_cost" step="0.01" min="0" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="control-label mb-10">Quotation Date</label>
                                <div class="input-group date datetimepicker1">
                                    <input type="text" name="quotation_date" id="quotation_date" class="form-control" required>
                                    <span class="input-group-addon">
                                        <span class="fa fa-calendar"></span>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-6 form-group">
                                <label class="control-label mb-10">Quotation Cost</label>
                                <input type="number" name="quotation_cost" id="quotation_cost" step="0.01" min="0" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="control-label mb-10">Status</label>
                                <select name="status" id="status" class="form-control" required>
                                    <option value="">Select Status</option>
                                    <option value="Draft">Draft</option>
                                    <option value="Submitted">Submitted</option>
                                    <option value="Approved">Approved</option>
                                    <option value="Rejected">Rejected</option>
                                </select>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Sales Quotation Report Modal -->
    <div class="modal fade" id="editSalesQuotationReportModal" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Sales Quotation Report</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editSalesQuotationReportForm" method="post">
                        @csrf
                        <input type="hidden" name="edit_form_submit" value="1">
                        <input type="hidden" name="id" id="edit_id">

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="control-label mb-10">Revision</label>
                                <input type="number" name="revision" id="edit_revision" class="form-control" min="0" required>
                            </div>
                        </div>

                        <div class="row">

                            <div class="col-md-6 form-group">
                                <label class="control-label mb-10">Customer</label>
                                <select name="CustomerID" id="edit_CustomerID" class="form-control select2" required>
                                    <option value="">Select Customer</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->CustomerID }}">{{ $customer->Name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="control-label mb-10">Enquiry</label>
                                <select name="EnquiryID" id="edit_EnquiryID" class="form-control select2" required>
                                    <option value="">Select Enquiry</option>
                                    @foreach($enquiries as $enquiry)
                                        <option value="{{ $enquiry->EnquiryID }}">{{ $enquiry->Name }}</option>
                                    @endforeach
                                </select>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="control-label mb-10">Estimation Date</label>
                                <div class="input-group date datetimepicker1">
                                    <input type="text" name="estimation_date" id="edit_estimation_date" class="form-control" required>
                                    <span class="input-group-addon">
                                        <span class="fa fa-calendar"></span>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-6 form-group">
                                <label class="control-label mb-10">Estimation Cost</label>
                                <input type="number" name="estimation_cost" id="edit_estimation_cost" step="0.01" min="0" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="control-label mb-10">Quotation Date</label>
                                <div class="input-group date datetimepicker1">
                                    <input type="text" name="quotation_date" id="edit_quotation_date" class="form-control" required>
                                    <span class="input-group-addon">
                                        <span class="fa fa-calendar"></span>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-6 form-group">
                                <label class="control-label mb-10">Quotation Cost</label>
                                <input type="number" name="quotation_cost" id="edit_quotation_cost" step="0.01" min="0" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="control-label mb-10">Status</label>
                                <select name="status" id="edit_status" class="form-control" required>
                                    <option value="">Select Status</option>
                                    <option value="Draft">Draft</option>
                                    <option value="Submitted">Submitted</option>
                                    <option value="Approved">Approved</option>
                                    <option value="Rejected">Rejected</option>
                                </select>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Show Sales Quotation Report Modal -->
    <div class="modal fade" id="showSalesQuotationReportModal" role="dialog" aria-labelledby="showModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="showModalLabel">Sales Quotation Report Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="col-md-4 control-label">Revision:</label>
                                <div class="col-md-8">
                                    <p class="form-control-static" id="show_revision"></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="col-md-4 control-label">Enquiry:</label>
                                <div class="col-md-8">
                                    <p class="form-control-static" id="show_enquiry"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="col-md-4 control-label">Customer:</label>
                                <div class="col-md-8">
                                    <p class="form-control-static" id="show_customer"></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="col-md-4 control-label">Estimation Date:</label>
                                <div class="col-md-8">
                                    <p class="form-control-static" id="show_estimation_date"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="col-md-4 control-label">Estimation Cost:</label>
                                <div class="col-md-8">
                                    <p class="form-control-static" id="show_estimation_cost"></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="col-md-4 control-label">Quotation Date:</label>
                                <div class="col-md-8">
                                    <p class="form-control-static" id="show_quotation_date"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="col-md-4 control-label">Quotation Cost:</label>
                                <div class="col-md-8">
                                    <p class="form-control-static" id="show_quotation_cost"></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="col-md-4 control-label">Status:</label>
                                <div class="col-md-8">
                                    <p class="form-control-static" id="show_status"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="col-md-4 control-label">Added By:</label>
                                <div class="col-md-8">
                                    <p class="form-control-static" id="show_added_by"></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="col-md-4 control-label">Created At:</label>
                                <div class="col-md-8">
                                    <p class="form-control-static" id="show_created_at"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="col-md-4 control-label">Updated At:</label>
                                <div class="col-md-8">
                                    <p class="form-control-static" id="show_updated_at"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="edit_from_show">Edit</button>
                    <button type="button" class="btn btn-info" id="print_from_show">Print PDF</button>
                </div>
            </div>
        </div>
    </div>
@endsection

<!-- ... Previous HTML remains unchanged ... -->

@section('addCustomScripts')
    <script>
        $(document).ready(function () {
            // Set up CSRF token for all AJAX requests
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Delete confirmation
            $(document).on('click', '.btn-delete-item', function() {
                var clickedButton = $(this);
                swal({
                    title: 'Are you sure you want to delete?',
                    text: 'This action cannot be undone!',
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: 'Yes, delete it!',
                    confirmButtonColor: "red",
                    cancelButtonText: 'Cancel',
                    closeOnConfirm: false
                }, function (isConfirmed) {
                    if (isConfirmed) {
                        clickedButton.closest('form').submit();
                    }
                });
            });

            // Initialize DataTable
            var dataTable = $('table#SalesQuotationReportsTable').dataTable({
                dom: 'Blfrtip',
                buttons: [
                    {
                        extend: 'copyHtml5',
                        text: '<i class="fa fa-copy"></i>',
                        titleAttr: 'Copy'
                    },
                    {
                        extend: 'excelHtml5',
                        text: '<i class="fa fa-file-excel-o"></i>',
                        titleAttr: 'Excel',
                        customize: function(xlsx) {
                            var sheet = xlsx.xl.worksheets['sheet1.xml'];
                            $('row c', sheet).each(function() {
                                var cell = $(this);
                                var value = cell.find('v').text();
                                if (!isNaN(value) && value !== '') {
                                    cell.removeAttr('s');
                                }
                            });
                        }
                    },
                    {
                        extend: 'print',
                        text: '<i class="fa fa-print"></i>',
                        exportOptions: { columns: ':visible' },
                        customize: function (win) {
                            $(win.document.body).css('font-size', '10pt');
                        }
                    },
                    {
                        text: '<i class="fa fa-file-code-o"></i>',
                        titleAttr: 'JSON Collection',
                        action: function (e, dt, button, config) {
                            var data = dt.buttons.exportData();
                            $.fn.dataTable.fileSave(new Blob([JSON.stringify(data)]), 'Export.json');
                        }
                    },
                    {
                        extend: 'colvis',
                        colvis: 'Change columns',
                        columnText: function (dt, idx, title) { return (idx+1)+': '+title; },
                        text: '<i class="fa fa-spin fa-eye-slash"></i>',
                        titleAttr: 'Column visibility'
                    },
                ],
                stateSave: true,
                lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
                processing: true,
                serverSide: true,
                ajax: "{{ url('/strumis/sales-quotation-reports') }}",
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    {data: 'id', name: 'id', visible: false},
                    {data: 'revision', name: 'revision'},
                    {data: 'enquiry.Name', name: 'enquiry.Name'},
                    {data: 'customer.Name', name: 'customer.Name'},
                    {data: 'estimation_date', name: 'estimation_date'},
                    {data: 'estimation_cost', name: 'estimation_cost'},
                    {data: 'quotation_date', name: 'quotation_date'},
                    {data: 'quotation_cost', name: 'quotation_cost'},
                    {data: 'status', name: 'status'},
                    {data: 'user.name', name: 'user.name'},
                    {data: 'created_at', name: 'created_at'},
                    {data: 'updated_at', name: 'updated_at'},
                    {data: 'tbl_options', name: 'tbl_options'}
                ],
                order: [[1, "desc"]]
            });

            // Initialize date pickers
            $('.datetimepicker1 input').datetimepicker({
                format: 'YYYY-MM-DD',
            });

            // Initialize select2
            $('.select2').select2({
                dropdownParent: $('#createSalesQuotationReportModal')
            });
            $('#editSalesQuotationReportModal .select2').select2({
                dropdownParent: $('#editSalesQuotationReportModal')
            });

            // Create form submission
            $('#salesQuotationReportForm').on('submit', function(e) {
                e.preventDefault();
                var form = $(this);
                var url = "{{ url('/strumis/sales-quotation-report') }}";

                $.ajax({
                    type: "POST",
                    url: url,
                    data: form.serialize(),
                    success: function(response) {
                        if (response.success) {
                            $('#createSalesQuotationReportModal').modal('hide');
                            form[0].reset();
                            $('.select2').val('').trigger('change');
                            dataTable.api().ajax.reload();
                            swal("Success!", response.message, "success");
                        }
                    },
                    error: function(xhr) {
                        var errors = xhr.responseJSON.errors || {general: ['An error occurred. Please try again.']};
                        var errorMessage = Object.values(errors).flat().join('<br>');
                        swal("Error!", errorMessage, "error");
                    }
                });
            });

            // Edit form submission
            $('#editSalesQuotationReportForm').on('submit', function(e) {
                e.preventDefault();
                var form = $(this);
                var reportId = $('#edit_id').val();
                var url = "{{ url('/strumis/sales-quotation-report') }}/" + reportId;

                // Add method spoofing for PUT
                var formData = form.serialize() + '&_method=PUT';

                $.ajax({
                    type: "POST",
                    url: url,
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            $('#editSalesQuotationReportModal').modal('hide');
                            dataTable.api().ajax.reload();
                            swal("Success!", response.message, "success");
                        }
                    },
                    error: function(xhr) {
                        var errors = xhr.responseJSON.errors || {general: ['An error occurred. Please try again.']};
                        var errorMessage = Object.values(errors).flat().join('<br>');
                        swal("Error!", errorMessage, "error");
                    }
                });
            });

            // Show report details
            $(document).on('click', '.show-report', function() {
                var reportId = $(this).data('id');

                $.ajax({
                    type: "GET",
                    url: "{{ url('/strumis/sales-quotation-reports') }}",
                    data: {report_id: reportId},
                    success: function(response) {
                        if (response.success) {
                            var report = response.report;
                            $('#show_revision').text(report.revision);
                            $('#show_enquiry').text(report.enquiry ? report.enquiry.Name : 'N/A');
                            $('#show_customer').text(report.customer ? report.customer.Name : 'N/A');
                            $('#show_estimation_date').text(report.estimation_date);
                            $('#show_estimation_cost').text(parseFloat(report.estimation_cost).toFixed(2));
                            $('#show_quotation_date').text(report.quotation_date);
                            $('#show_quotation_cost').text(parseFloat(report.quotation_cost).toFixed(2));

                            var statusHtml = {
                                'Draft': '<span class="label label-warning">Draft</span>',
                                'Submitted': '<span class="label label-info">Submitted</span>',
                                'Approved': '<span class="label label-success">Approved</span>',
                                'Rejected': '<span class="label label-danger">Rejected</span>'
                            }[report.status] || '<span class="label label-default">' + report.status + '</span>';
                            $('#show_status').html(statusHtml);

                            $('#show_added_by').text(report.user ? report.user.name : 'N/A');
                            $('#show_created_at').text(report.created_at);
                            $('#show_updated_at').text(report.updated_at);

                            $('#edit_from_show').data('id', report.id);
                            $('#print_from_show').data('id', report.id);

                            $('#showSalesQuotationReportModal').modal('show');
                        }
                    }
                });
            });

            // Customer-Enquiry relationship in create form
            $('#CustomerID').on('change', function() {
                var customerID = $(this).val();
                if (customerID) {
                    $.ajax({
                        type: "GET",
                        url: "{{ url('/strumis/sales-quotation-reports') }}",
                        data: {customer_id: customerID},
                        success: function(response) {
                            if (response.success) {
                                var enquiries = response.enquiries;
                                $('#EnquiryID').empty().append('<option value="">Select Enquiry</option>');
                                $.each(enquiries, function(key, enquiry) {
                                    $('#EnquiryID').append('<option value="' + enquiry.EnquiryID + '">' + enquiry.Name + '</option>');
                                });
                                $('#EnquiryID').trigger('change');
                            }
                        }
                    });
                } else {
                    $('#EnquiryID').empty().append('<option value="">Select Enquiry</option>').trigger('change');
                }
            });

            // Customer-Enquiry relationship in edit form
            $('#edit_CustomerID').on('change', function() {
                var customerID = $(this).val();
                if (customerID) {
                    $.ajax({
                        type: "GET",
                        url: "{{ url('/strumis/sales-quotation-reports') }}",
                        data: {customer_id: customerID},
                        success: function(response) {
                            if (response.success) {
                                var enquiries = response.enquiries;
                                var currentEnquiryID = $('#edit_EnquiryID').val();
                                $('#edit_EnquiryID').empty().append('<option value="">Select Enquiry</option>');
                                $.each(enquiries, function(key, enquiry) {
                                    $('#edit_EnquiryID').append('<option value="' + enquiry.EnquiryID + '">' + enquiry.Name + '</option>');
                                });
                                if (currentEnquiryID && enquiries.some(e => e.EnquiryID == currentEnquiryID)) {
                                    $('#edit_EnquiryID').val(currentEnquiryID);
                                }
                                $('#edit_EnquiryID').trigger('change');
                            }
                        }
                    });
                } else {
                    $('#edit_EnquiryID').empty().append('<option value="">Select Enquiry</option>').trigger('change');
                }
            });

            // Edit report
            $(document).on('click', '.edit-report, #edit_from_show', function() {
                var reportId = $(this).data('id');
                $('#showSalesQuotationReportModal').modal('hide');

                $.ajax({
                    type: "GET",
                    url: "{{ url('/strumis/sales-quotation-reports') }}",
                    data: {report_id: reportId},
                    success: function(response) {
                        if (response.success) {
                            var report = response.report;
                            $('#edit_id').val(report.id);
                            $('#edit_revision').val(report.revision);
                            $('#edit_CustomerID').val(report.CustomerID).trigger('change');

                            setTimeout(function() {
                                $('#edit_EnquiryID').val(report.EnquiryID).trigger('change');
                            }, 500);

                            $('#edit_estimation_date').val(report.estimation_date);
                            $('#edit_estimation_cost').val(report.estimation_cost);
                            $('#edit_quotation_date').val(report.quotation_date);
                            $('#edit_quotation_cost').val(report.quotation_cost);
                            $('#edit_status').val(report.status);

                            $('#editSalesQuotationReportModal').modal('show');
                        }
                    }
                });
            });

            // Print PDF report
            $(document).on('click', '.print-report, #print_from_show', function() {
                var reportId = $(this).data('id');
                window.open("{{ url('/strumis/sales-quotation-reports/pdf') }}/" + reportId, '_blank');
            });
        });
    </script>
@endsection
