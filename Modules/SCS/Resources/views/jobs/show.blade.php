@extends('layouts.main')

@section('pageContent')
    <div class="form-wrap">
        <!-- Forms Section: Add Materials -->
        @if(!$job->is_closed && Auth::user()->hasPermission('SCS Jobs', 'Update'))
            <div class="row">
                <!-- Add Materials Form -->
                <div class="col-md-12">
                    <div class="panel panel-default card-view border-panel">
                        <div class="panel-heading">
                            <div class="pull-left">
                                <h6 class="panel-title txt-dark">{{ __('Add Job Materials') }}</h6>
                            </div>
                            <div class="pull-right">
                                <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                                    <i class="zmdi zmdi-chevron-down"></i>
                                    <i class="zmdi zmdi-chevron-up"></i>
                                </a>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <div id="collapse_1" class="panel-wrapper collapse in">
                            <div class="panel-body">
                                <form action="{{ route('scsJob.storeMaterials', $job->id) }}" method="post" id="frmGetDvPieces">
                                    @csrf
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label class="control-label mb-10 text-left">{{ __('Category') }}</label>
                                            <select class="form-control select2" required name="category_id" id="category_id">
                                                <option value="">{{ __('Select Category') }}</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label class="control-label mb-10 text-left">{{ __('Material') }}</label>
                                            <select class="form-control select2" required name="material_id" id="material_id">
                                                <option value="">{{ __('Select Material') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label class="control-label mb-10">{{ __('Code') }}</label>
                                            <input name="code" id="code" type="text" class="form-control" readonly>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label class="control-label mb-10">{{ __('Unit Book Price') }}</label>
                                            <input name="unit_book_price" id="unit_book_price" type="number" step="0.01" class="form-control" readonly>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label class="control-label mb-10">{{ __('Unit Weight') }}</label>
                                            <input name="unit_weight" id="unit_weight" type="number" step="0.01" class="form-control" readonly>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label class="control-label mb-10">{{ __('Quantity') }} <span id="unit_label"></span></label>
                                            <input name="quantity" id="quantity" type="number" step="0.01" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label class="control-label mb-10">{{ __('Total Weight') }}</label>
                                            <input name="total_weight" id="total_weight" type="number" step="0.01" class="form-control" readonly>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label class="control-label mb-10">{{ __('Total Cost') }}</label>
                                            <input name="total_cost" id="total_cost" type="number" step="0.01" class="form-control" readonly>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-12">
                                            <button type="submit" class="btn btn-primary btn-icon-anim">{{ __('Add Material') }}</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Materials Table -->
        <div class="row mt-20">
            <div class="col-sm-12">
                <div class="panel panel-default border-panel card-view">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">{{ __('Materials For Job') }}: <span style="font-size: 20px;color: #dd4b39">{{ $job->contract->Name }}</span></h6>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table table-condensed table-hover table-bordered display txt-center">
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>{{ __('Parent') }}</th>
                                    <th>{{ __('Category') }}</th>
                                    <th>{{ __('Material') }}</th>
                                    <th>{{ __('Quantity') }}</th>
                                    <th>{{ __('Unit') }}</th>
                                    <th>{{ __('Unit Weight') }}</th>
                                    <th>{{ __('Total Weight') }}</th>
                                    <th>{{ __('Unit Book Price') }}</th>
                                    <th>{{ __('Total Cost') }}</th>
                                    @if(!$job->is_closed && Auth::user()->hasPermission('SCS Jobs', 'Update'))
                                        <th>{{ __('Actions') }}</th>
                                    @endif
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($job->materials as $material)
                                    <tr>
                                        <td>{{ $material->category->parent_category ?? 'N/A' }}</td>
                                        <td>{{ $material->category->name }}</td>
                                        <td>{{ $material->name }}</td>
                                        <td>{{ $material->pivot->quantity }}</td>
                                        <td>{{ $material->unit ?? 'N/A' }}</td>
                                        <td>{{ $material->unit_weight }}</td>
                                        <td>{{ $material->pivot->total_weight }}</td>
                                        <td>{{ number_format($material->unit_book_price, 2) }}</td>
                                        <td>{{ number_format($material->pivot->total_cost, 2) }}</td>
                                        @if(!$job->is_closed && Auth::user()->hasPermission('SCS Jobs', 'Update'))
                                            <td>
                                                <button class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteMaterial"
                                                        data-job-id="{{ $job->id }}"
                                                        data-material-id="{{ $material->id }}">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-20 text-right">
                            <h5><strong>{{ __('Total Materials Cost') }}: <span style="color: #00cc00">{{ number_format($totalMaterialsCost, 2) }}</span></strong></h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Design Files Table (Commented Out) -->
        {{-- @if(Auth::user()->hasPermission('SCS Jobs', 'Read'))
            <div class="row mt-20">
                <div class="col-sm-12">
                    <div class="panel panel-default border-panel card-view">
                        <div class="panel-heading">
                            <div class="pull-left">
                                <h6 class="panel-title txt-dark">{{ __('Uploaded Design Files') }}</h6>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <div class="panel-body">
                            @if($job->designFiles->isEmpty())
                                <p>{{ __('No design files uploaded yet.') }}</p>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-condensed table-hover table-bordered display txt-center">
                                        <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>{{ __('File Type') }}</th>
                                            <th>{{ __('Original File Name') }}</th>
                                            <th>{{ __('Uploaded By') }}</th>
                                            <th>{{ __('Uploaded At') }}</th>
                                            <th>{{ __('Actions') }}</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($job->designFiles as $file)
                                            <tr>
                                                <td>{{ $file->file_type }}</td>
                                                <td>{{ $file->original_file_name ?? basename($file->file_path) }}</td>
                                                <td>{{ $file->addedBy->name ?? 'N/A' }}</td>
                                                <td>{{ $file->created_at->format('Y-m-d H:i:s') }}</td>
                                                <td>
                                                    <a href="{{ Storage::url($file->file_path) }}" class="btn btn-info btn-icon-anim btn-square btn-xsm" target="_blank">
                                                        <i class="fa fa-download"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif --}}

        <!-- Upload Design File Form (Commented Out) -->
        {{-- @if(!$job->is_closed && Auth::user()->hasPermission('SCS Jobs', 'Update'))
            <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-default card-view border-panel">
                        <div class="panel-heading">
                            <div class="pull-left">
                                <h6 class="panel-title txt-dark">{{ __('Upload Design File') }}</h6>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <div class="panel-body">
                            <form action="{{ route('scsJob.uploadDesignFile', $job->id SnapLogic, Inc.) }}" method="post" enctype="multipart/form-data" id="uploadDesignForm">
                                @csrf
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="file_type">{{ __('File Type') }}</label>
                                        <select name="file_type" id="file_type" class="form-control" required>
                                            <option value="">{{ __('Select Type') }}</option>
                                            <option value="MBS">MBS</option>
                                            <option value="Staad">Staad</option>
                                            <option value="Sap">Sap</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="design_file">{{ __('Design File') }}</label>
                                        <input type="file" name="design_file" id="design_file" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <button type="submit" class="btn btn-primary btn-icon-anim">
                                            <i class="fa fa-upload"></i> {{ __('Upload File') }}
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif --}}

        <!-- Action Buttons -->
        <div class="row mt-20">
            <div class="col-sm-12 text-center">
                @if(Auth::user()->hasPermission('SCS Jobs', 'Read'))
                    <a href="{{ route('scsJob.exportPdf', $job->id) }}" class="btn btn-primary btn-icon-anim">
                        <i class="fa fa-file-pdf-o"></i> {{ __('Export PDF') }}
                    </a>
                    <a href="{{ route('scsJob.exportEstimate', $job->id) }}" class="btn btn-info btn-icon-anim">
                        <i class="fa fa-file-pdf-o"></i> {{ __('Export Estimate') }}
                    </a>
                    <a href="{{ route('scsJob.exportQuoteFact', $job->id) }}" class="btn btn-success btn-icon-anim">
                        <i class="fa fa-file-pdf-o"></i> {{ __('Export Quote Fact') }}
                    </a>
                @endif
{{--                @if(!$job->is_closed && Auth::user()->hasPermission('SCS Jobs', 'Close'))--}}
                    <button type="button" class="btn btn-warning btn-icon-anim closeJob" data-id="{{ $job->id }}">
                        <i class="fa fa-lock"></i> {{ __('Close Job') }}
                    </button>
{{--                @endif--}}
            </div>
        </div>
    </div>
@endsection

@section('addCustomScripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // Initialize Select2
            $('#category_id, #material_id').select2({
                placeholder: "{{ __('Select') }}",
                allowClear: true
            });

            // Populate materials based on category
            $('#category_id').change(function() {
                var categoryId = $(this).val();
                $('#material_id').empty().append('<option value="">{{ __("Select Material") }}</option>');
                $('#code, #unit_book_price, #unit_weight, #quantity, #total_weight, #total_cost, #unit_label').val('').text('');

                if (categoryId) {
                    $.ajax({
                        url: "{{ route('scsJob.getMaterialsByCategory', ':categoryId') }}".replace(':categoryId', categoryId),
                        type: 'GET',
                        success: function(data) {
                            $.each(data, function(key, value) {
                                $('#material_id').append(
                                    '<option value="' + value.id + '" ' +
                                    'data-code="' + (value.code || '') + '" ' +
                                    'data-unit_book_price="' + (value.unit_book_price || '') + '" ' +
                                    'data-unit_weight="' + (value.unit_weight || '') + '" ' +
                                    'data-unit="' + (value.unit || '') + '">' +
                                    value.name +
                                    '</option>'
                                );
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Failed to load materials.'
                            });
                        }
                    });
                }
            });

            // Fill inputs when material is selected
            $('#material_id').change(function() {
                var selectedOption = $(this).find('option:selected');
                var code = selectedOption.data('code') || '';
                var unitBookPrice = selectedOption.data('unit_book_price') || '';
                var unitWeight = selectedOption.data('unit_weight') || '';
                var unit = selectedOption.data('unit') || '';

                $('#code').val(code);
                $('#unit_book_price').val(unitBookPrice);
                $('#unit_weight').val(unitWeight);
                $('#unit_label').text(unit);
                $('#quantity, #total_weight, #total_cost').val('');
            });

            // Calculate total_weight and total_cost
            $('#quantity').on('input', function() {
                var quantity = parseFloat($(this).val()) || 0;
                var unitWeight = parseFloat($('#unit_weight').val()) || 0;
                var unitBookPrice = parseFloat($('#unit_book_price').val()) || 0;

                var totalWeight = quantity * unitWeight;
                var totalCost = quantity * unitBookPrice;

                $('#total_weight').val(totalWeight.toFixed(2));
                $('#total_cost').val(totalCost.toFixed(2));
            });

            // Handle material form submission
            $('#frmGetDvPieces').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    data: $(this).serialize(),
                    success: function(data) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: data.message
                        }).then(() => location.reload());
                    },
                    error: function(xhr) {
                        let errorMessage = xhr.responseJSON?.message || 'An error occurred while adding the material.';
                        let errorTitle = 'Error';

                        if (xhr.status === 403) {
                            errorTitle = 'Unauthorized';
                            errorMessage = xhr.responseJSON.message || 'You do not have permission to add materials.';
                        } else if (xhr.status === 422) {
                            errorTitle = 'Cannot Add';
                            errorMessage = xhr.responseJSON.message || 'Material already added to this job.';
                        } else if (xhr.status === 404) {
                            errorTitle = 'Not Found';
                            errorMessage = 'Material not found.';
                        }

                        Swal.fire({
                            icon: 'error',
                            title: errorTitle,
                            text: errorMessage
                        });

                        console.error('Error adding material:', xhr.responseText);
                    }
                });
            });

            // Handle delete material
            $(document).on('click', '.deleteMaterial', function(e) {
                e.preventDefault();
                var jobId = $(this).data('job-id');
                var materialId = $(this).data('material-id');
                Swal.fire({
                    title: '{{ __('Are you sure?') }}',
                    text: '{{ __('You are about to delete this material from the job!') }}',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: '{{ __('Yes, delete it!') }}'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                            url: "{{ route('scsJob.destroyMaterial', ['job' => ':jobId', 'material' => ':materialId']) }}"
                                .replace(':jobId', jobId).replace(':materialId', materialId),
                            type: 'DELETE',
                            success: function(data) {
                                Swal.fire({
                                    icon: 'success',
                                    title: '{{ __('Deleted!') }}',
                                    text: data.message
                                }).then(() => location.reload());
                            },
                            error: function(xhr) {
                                let errorMessage = xhr.responseJSON?.message || 'An error occurred while deleting the material.';
                                let errorTitle = 'Error';

                                if (xhr.status === 403) {
                                    errorTitle = 'Unauthorized';
                                    errorMessage = xhr.responseJSON.message || 'You do not have permission to delete materials.';
                                } else if (xhr.status === 404) {
                                    errorTitle = 'Not Found';
                                    errorMessage = xhr.responseJSON.message || 'Material not found in this job.';
                                } else if (xhr.status === 422) {
                                    errorTitle = 'Cannot Delete';
                                    errorMessage = xhr.responseJSON.message || 'Cannot delete material from a closed job.';
                                }

                                Swal.fire({
                                    icon: 'error',
                                    title: errorTitle,
                                    text: errorMessage
                                });

                                console.error('Error deleting material:', xhr.responseText);
                            }
                        });
                    }
                });
            });

            // Handle close job
            $(document).on('click', '.closeJob', function(e) {
                e.preventDefault();
                var jobId = $(this).data('id');
                Swal.fire({
                    title: '{{ __('Are you sure?') }}',
                    text: '{{ __('You are about to close this job. This action cannot be undone!') }}',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: '{{ __('Yes, close it!') }}'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                            url: "{{ route('scsJob.close', ':id') }}".replace(':id', jobId),
                            type: 'POST',
                            success: function(data) {
                                Swal.fire({
                                    icon: 'success',
                                    title: '{{ __('Closed!') }}',
                                    text: data.message
                                }).then(() => location.reload());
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

            // Handle file upload (Commented Out)
            {{-- $('#uploadDesignForm').submit(function(e) {
                e.preventDefault();
                Swal.fire({
                    title: '{{ __('Uploading...') }}',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });
                var formData = new FormData(this);
                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(data) {
                        Swal.close();
                        Swal.fire({
                            icon: 'success',
                            title: '{{ __('Success') }}',
                            text: data.message
                        }).then(() => location.reload());
                    },
                    error: function(xhr) {
                        Swal.close();
                        let errorMessage = xhr.responseJSON?.message || 'An error occurred while uploading the file.';
                        let errorTitle = 'Error';

                        if (xhr.status === 403) {
                            errorTitle = 'Unauthorized';
                            errorMessage = xhr.responseJSON.message || 'You do not have permission to upload files.';
                        } else if (xhr.status === 422) {
                            errorTitle = 'Cannot Upload';
                            errorMessage = xhr.responseJSON.message || 'Validation error occurred.';
                        }

                        Swal.fire({
                            icon: 'error',
                            title: errorTitle,
                            text: errorMessage
                        });

                        console.error('Error uploading file:', xhr.responseText);
                    }
                });
            }); --}}
        });
    </script>
@endsection
