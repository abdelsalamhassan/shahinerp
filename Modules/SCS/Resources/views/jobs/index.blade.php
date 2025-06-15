@extends('layouts.main')

@section('pageContent')
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Jobs</h6>
                    </div>
                    <div style="text-align:{{ ($lang == 'ar') ? 'left' : 'right' }};">
                        @if (Auth::user()->hasPermission('SCS Jobs', 'Create'))
                            <button type="button" class="btn btn-primary btn-icon-anim" data-toggle="modal" data-target="#jobModal" onclick="resetForm()">
                                <span>Add File (Job)</span> <i class="fa fa-plus"></i>
                            </button>
                            <button type="button" class="btn btn-info btn-icon-anim" data-toggle="modal" data-target="#QuotationModal" onclick="resetForm()">
                                <span>Add File (Quotation)</span> <i class="fa fa-plus"></i>
                            </button>
                        @endif
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="jobTable" class="table table-condensed table-hover table-bordered display txt-center">
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>ID</th>
                                        <th>Project Name</th>
                                        <th>Inquiry Number</th>
                                        <th>Client Name</th>
                                        <th>Building Type</th>
                                        <th>Length (m)</th>
                                        <th>Width (m)</th>
                                        <th>Crane</th>
                                        <th>Mezzanine</th>
                                        <th>Revision</th>
                                        <th>Total Cost</th>
                                        <th>Status</th>
                                        <th>Notes</th>
                                        <th>Added By</th>
                                        <th>Added Date</th>
                                        <th>Options</th>
                                    </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Job Modal -->
        @if (Auth::user()->hasPermission('SCS Jobs', 'Create') || Auth::user()->hasPermission('SCS Jobs', 'Update'))
            <div class="modal fade" id="jobModal" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <table style="width:100%">
                                <tr>
                                    <td>
                                        <h5 class="modal-title" id="exampleModalLabel">Add Job</h5>
                                    </td>
                                    <td>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">×</span>
                                        </button>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="modal-body">
                            <form id="jobForm" method="post">
                                @csrf
                                <input type="hidden" name="form_type" value="job">
                                <input type="hidden" name="jobId" id="jobId" value="0">
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label class="control-label mb-10 text-left">{{ __('Select Project') }}</label>
                                        <select name="project_id" id="project_id" class="select2" required>
                                            <option value="">{{ __('Choose Project') }}</option>
                                            @foreach($contracts as $contract)
                                                <option value="{{ $contract->ContractID }}"
                                                        @if($contract->ContractID == old('project_id')) selected @endif>
                                                    {{ $contract->Name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label class="control-label mb-10">Building Type</label>
                                        <input name="building_type" id="building_type" type="text" class="form-control" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="control-label mb-10">Building Length (m)</label>
                                        <input name="building_length" id="building_length" type="number" step="0.01" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label class="control-label mb-10">Building Width (m)</label>
                                        <input name="building_width" id="building_width" type="number" step="0.01" class="form-control" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="control-label mb-10">Revision Number</label>
                                        <input name="revision_number" id="revision_number" type="number" step="1" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <input type="checkbox" name="has_crane" id="has_crane" class="form-check-input">
                                        <label class="form-check-label" for="has_crane">Has Crane</label>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <input type="checkbox" name="has_mezzanine" id="has_mezzanine" class="form-check-input">
                                        <label class="form-check-label" for="has_mezzanine">Has Mezzanine</label>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label class="control-label mb-10" for="notes">Notes</label>
                                        <textarea name="notes" id="notes" class="form-control" rows="3"></textarea>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button id="jobSave" type="submit" form="jobForm" class="btn btn-primary btn-icon-anim">
                                <span>Save</span> <i class="fa fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Quotation Modal -->
        @if (Auth::user()->hasPermission('SCS Jobs', 'Create') || Auth::user()->hasPermission('SCS Jobs', 'Update'))
            <div class="modal fade" id="QuotationModal" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <table style="width:100%">
                                <tr>
                                    <td>
                                        <h5 class="modal-title" id="exampleModalLabel">Add Quotation</h5>
                                    </td>
                                    <td>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">×</span>
                                        </button>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="modal-body">
                            <form id="QuotationForm" method="post">
                                @csrf
                                <input type="hidden" name="form_type" value="quotation">
                                <input type="hidden" name="jobId" id="jobId" value="0">
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label class="control-label mb-10 text-left">{{ __('Select Project') }}</label>
                                        <select name="project_id" id="project_id" class="select2" required>
                                            <option value="">{{ __('Choose Project') }}</option>
                                            @foreach($contracts as $contract)
                                                <option value="{{ $contract->ContractID }}"
                                                        @if($contract->ContractID == old('project_id')) selected @endif>
                                                    {{ $contract->Name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label class="control-label mb-10">Building Type</label>
                                        <input name="building_type" id="building_type" type="text" class="form-control" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="control-label mb-10">Building Length (m)</label>
                                        <input name="building_length" id="building_length" type="number" step="0.01" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label class="control-label mb-10">Building Width (m)</label>
                                        <input name="building_width" id="building_width" type="number" step="0.01" class="form-control" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="control-label mb-10">Revision Number</label>
                                        <input name="revision_number" id="revision_number" type="number" step="1" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <input type="checkbox" name="has_crane" id="has_crane" class="form-check-input">
                                        <label class="form-check-label" for="has_crane">Has Crane</label>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <input type="checkbox" name="has_mezzanine" id="has_mezzanine" class="form-check-input">
                                        <label class="form-check-label" for="has_mezzanine">Has Mezzanine</label>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label class="control-label mb-10" for="notes">Notes</label>
                                        <textarea name="notes" id="notes" class="form-control" rows="3"></textarea>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button id="jobSave" type="submit" form="QuotationForm" class="btn btn-primary btn-icon-anim">
                                <span>Save</span> <i class="fa fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@section('addCustomScripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function resetForm() {
            $('#jobForm')[0].reset();
            $('#QuotationForm')[0].reset();
            $('#jobId').val('0');
            $('#project_id').val('').trigger('change'); // Reset Select2
            $('.modal-title').text('Add Job');
        }

        $(document).ready(function() {
            let jobTbl = $('#jobTable').DataTable({
                dom: 'Blfrtip',
                buttons: [
                    { extend: 'copyHtml5', text: '<i class="fa fa-copy"></i>', titleAttr: 'Copy' },
                    { extend: 'excelHtml5', text: '<i class="fa fa-file-excel-o"></i>', titleAttr: 'Excel' },
                    { extend: 'print', text: '<i class="fa fa-print"></i>', exportOptions: { columns: ':visible' } },
                ],
                stateSave: true,
                lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
                processing: true,
                serverSide: true,
                ajax: "{{ route('scsJob.index') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'id', name: 'id', visible: false },
                    { data: 'project_name', name: 'project_name' },
                    { data: 'inquiry_number', name: 'inquiry_number' },
                    { data: 'contract.customer.Name', name: 'contract.customer.Name' },
                    { data: 'building_type', name: 'building_type' },
                    { data: 'building_length', name: 'building_length' },
                    { data: 'building_width', name: 'building_width' },
                    { data: 'has_crane', name: 'has_crane' },
                    { data: 'has_mezzanine', name: 'has_mezzanine' },
                    { data: 'revision_number', name: 'revision_number' },
                    { data: 'total_cost', name: 'total_cost' },
                    { data: 'status', name: 'status' },
                    { data: 'notes', name: 'notes' },
                    { data: 'added_by', name: 'added_by' },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'tbl_options', name: 'tbl_options', orderable: false, searchable: false }
                ],
                order: [[1, "desc"]]
            });

            // Initialize Select2
            $('#project_id').select2({
                placeholder: "{{ __('Choose Project') }}",
                allowClear: true
            });

            // Edit Job
            $(document).on('click', '.edit_job_btn', function() {
                var jobId = $(this).data('id');
                $.ajax({
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    url: "{{ route('scsJob.edit', ':id') }}".replace(':id', jobId),
                    type: 'GET',
                    success: function(data) {
                        $('#jobId').val(data.id);
                        $('#project_id').val(data.project_id).trigger('change');
                        $('#building_type').val(data.building_type);
                        $('#building_length').val(data.building_length);
                        $('#building_width').val(data.building_width);
                        $('#revision_number').val(data.revision_number);
                        $('#notes').val(data.notes || '');
                        $('#has_crane').prop('checked', data.has_crane == 1);
                        $('#has_mezzanine').prop('checked', data.has_mezzanine == 1);
                        $('input[name="form_type"]').val(data.form_type || 'job');

                        $('.modal-title').text('Edit ' + (data.form_type === 'quotation' ? 'Quotation' : 'Job'));
                        $('#' + (data.form_type === 'quotation' ? 'QuotationModal' : 'jobModal')).modal('show');
                    },
                    error: function(xhr) {
                        console.error('Error fetching job:', xhr.responseText);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to load job data.'
                        });
                    }
                });
            });

            // Save Job (Add/Update)
            $('#jobForm').submit(function(e) {
                e.preventDefault();
                let jobId = parseInt($('#jobId').val());
                let method = jobId > 0 ? 'PUT' : 'POST';
                let url = jobId > 0
                    ? "{{ route('scsJob.update', ':id') }}".replace(':id', jobId)
                    : "{{ route('scsJob.store') }}";

                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    data: $(this).serialize() + '&_method=' + method,
                    success: function(data) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: data.message
                        }).then(() => {
                            $('#jobModal').modal('hide');
                            resetForm();
                            jobTbl.ajax.reload();
                            if (method === 'POST' && data.redirect_url) {
                                window.location.href = data.redirect_url;
                            }
                        });
                    },
                    error: function(xhr) {
                        let errorMessage = xhr.responseJSON?.message || 'An error occurred while saving the job.';
                        let errorTitle = 'Error';

                        if (xhr.status === 403) {
                            errorTitle = 'Unauthorized';
                            errorMessage = xhr.responseJSON.message || 'You do not have permission to perform this action.';
                        } else if (xhr.status === 422) {
                            errorTitle = 'Cannot Save';
                            errorMessage = xhr.responseJSON.message || 'Validation error occurred.';
                        }

                        Swal.fire({
                            icon: 'error',
                            title: errorTitle,
                            text: errorMessage
                        });

                        console.error('Error saving job:', xhr.responseText);
                    }
                });
            });

            // Save Quotation (Add/Update)
            $('#QuotationForm').submit(function(e) {
                e.preventDefault();
                let jobId = parseInt($('#jobId').val());
                let method = jobId > 0 ? 'PUT' : 'POST';
                let url = jobId > 0
                    ? "{{ route('scsJob.update', ':id') }}".replace(':id', jobId)
                    : "{{ route('scsJob.store') }}";

                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    data: $(this).serialize() + '&_method=' + method,
                    success: function(data) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: data.message
                        }).then(() => {
                            $('#QuotationModal').modal('hide');
                            resetForm();
                            jobTbl.ajax.reload();
                            if (method === 'POST' && data.redirect_url) {
                                window.location.href = data.redirect_url;
                            }
                        });
                    },
                    error: function(xhr) {
                        let errorMessage = xhr.responseJSON?.message || 'An error occurred while saving the quotation.';
                        let errorTitle = 'Error';

                        if (xhr.status === 403) {
                            errorTitle = 'Unauthorized';
                            errorMessage = xhr.responseJSON.message || 'You do not have permission to perform this action.';
                        } else if (xhr.status === 422) {
                            errorTitle = 'Cannot Save';
                            errorMessage = xhr.responseJSON.message || 'Validation error occurred.';
                        }

                        Swal.fire({
                            icon: 'error',
                            title: errorTitle,
                            text: errorMessage
                        });

                        console.error('Error saving quotation:', xhr.responseText);
                    }
                });
            });

            // Delete Job
            $(document).on('click', '.deleteJob', function(e) {
                e.preventDefault();
                var jobId = $(this).data('id');
                Swal.fire({
                    title: 'Are you sure you want to delete this job?',
                    text: "This action cannot be undone!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Confirm!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                            url: "{{ route('scsJob.destroy', ':id') }}".replace(':id', jobId),
                            type: 'DELETE',
                            success: function(data) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    text: data.message
                                });
                                jobTbl.ajax.reload();
                            },
                            error: function(xhr) {
                                let errorMessage = xhr.responseJSON?.message || 'An error occurred while deleting the job.';
                                let errorTitle = 'Error';

                                if (xhr.status === 403) {
                                    errorTitle = 'Unauthorized';
                                    errorMessage = xhr.responseJSON.message || 'You do not have permission to delete this job.';
                                } else if (xhr.status === 422) {
                                    errorTitle = 'Cannot Delete';
                                    errorMessage = xhr.responseJSON.message || 'Cannot delete job because it has associated materials.';
                                } else if (xhr.status === 404) {
                                    errorTitle = 'Not Found';
                                    errorMessage = 'Job not found.';
                                }

                                Swal.fire({
                                    icon: 'error',
                                    title: errorTitle,
                                    text: errorMessage
                                });

                                console.error('Error deleting job:', xhr.responseText);
                            }
                        });
                    }
                });
            });

            // Close Job
            $(document).on('click', '.closeJob', function(e) {
                e.preventDefault();
                var jobId = $(this).data('id');
                Swal.fire({
                    title: 'Are you sure you want to close this job?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, close it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                            url: "{{ route('scsJob.close', ':id') }}".replace(':id', jobId),
                            type: 'POST',
                            success: function(data) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Closed!',
                                    text: data.message
                                });
                                jobTbl.ajax.reload();
                            },
                            error: function(xhr) {
                                let errorMessage = xhr.responseJSON?.message || 'An error occurred while closing the job.';
                                let errorTitle = 'Error';

                                if (xhr.status === 403) {
                                    errorTitle = 'Unauthorized';
                                    errorMessage = xhr.responseJSON.message || 'You do not have permission to close this job.';
                                } else if (xhr.status === 422) {
                                    errorTitle = 'Cannot Close';
                                    errorMessage = xhr.responseJSON.message || 'Job is already closed.';
                                }

                                Swal.fire({
                                    icon: 'error',
                                    title: errorTitle,
                                    text: errorMessage
                                });

                                console.error('Error closing job:', xhr.responseText);
                            }
                        });
                    }
                });
            });

            // Convert Quotation to Job
            $(document).on('click', '.convertToJob', function(e) {
                e.preventDefault();
                var jobId = $(this).data('id');
                Swal.fire({
                    title: 'Are you sure you want to convert this quotation to a job?',
                    text: "This action cannot be undone!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, convert it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                            url: "{{ route('scsJob.convertToJob', ':id') }}".replace(':id', jobId),
                            type: 'POST',
                            success: function(data) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Converted!',
                                    text: data.message
                                });
                                jobTbl.ajax.reload();
                            },
                            error: function(xhr) {
                                let errorMessage = xhr.responseJSON?.message || 'An error occurred while converting the quotation.';
                                let errorTitle = 'Error';

                                if (xhr.status === 403) {
                                    errorTitle = 'Unauthorized';
                                    errorMessage = xhr.responseJSON.message || 'You do not have permission to convert this quotation.';
                                } else if (xhr.status === 422) {
                                    errorTitle = 'Cannot Convert';
                                    errorMessage = xhr.responseJSON.message || 'This record is not a quotation.';
                                }

                                Swal.fire({
                                    icon: 'error',
                                    title: errorTitle,
                                    text: errorMessage
                                });

                                console.error('Error converting quotation:', xhr.responseText);
                            }
                        });
                    }
                });
            });

        });
    </script>
@endsection
