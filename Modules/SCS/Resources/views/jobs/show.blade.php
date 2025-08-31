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
                                <!-- Tabs -->
                                <div class="pills-struct " id="Tab">
                                    <ul role="tablist" class="nav nav-pills nav-pills-rounded">
                                    <li role="presentation" class="active">
                                        <a href="#materials-tab" aria-controls="materials-tab" role="tab" data-toggle="tab">
                                            <i class="fa fa-cubes"></i> {{ __('Materials') }}
                                        </a>
                                    </li>
                                    <li role="presentation">
                                        <a href="#packings-tab" aria-controls="packings-tab" role="tab" data-toggle="tab">
                                            <i class="fa fa-archive"></i> {{ __('Sandwich Panel Packings') }}
                                        </a>
                                    </li>
                                </ul>
                                </div>

                                <!-- Tab Content -->
                                <div class="tab-content">
                                    <!-- Materials Tab -->
                                    <div role="tabpanel" class="tab-pane active" id="materials-tab">
                                        <div class="panel-body">
                                            <div class="form-wrap">
                                                <form action="{{ route('scsJob.storeMaterials', $job->id) }}"
                                                      method="post" id="frmGetDvPieces">
                                                    @csrf
                                                    <div class="row">
                                                        <div class="form-group col-md-6">
                                                            <label
                                                                class="control-label mb-10 text-left">{{ __('Category') }}</label>
                                                            <select class="form-control select2" required
                                                                    name="category_id" id="category_id">
                                                                <option value="">{{ __('Select Category') }}</option>
                                                                @foreach ($categories as $category)
                                                                    <option
                                                                        value="{{ $category->id }}">{{ $category->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label
                                                                class="control-label mb-10 text-left">{{ __('Material') }}</label>
                                                            <select class="form-control select2" required
                                                                    name="material_id" id="material_id">
                                                                <option value="">{{ __('Select Material') }}</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="form-group col-md-6">
                                                            <label class="control-label mb-10">{{ __('Code') }}</label>
                                                            <input name="code" id="code" type="text"
                                                                   class="form-control" readonly>
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label
                                                                class="control-label mb-10">{{ __('Unit Book Price') }}</label>
                                                            <input name="unit_book_price" id="unit_book_price"
                                                                   type="number" step="0.01" class="form-control"
                                                                   readonly>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="form-group col-md-6">
                                                            <label
                                                                class="control-label mb-10">{{ __('Unit Weight') }}</label>
                                                            <input name="unit_weight" id="unit_weight" type="number"
                                                                   step="0.01" class="form-control" readonly>
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label class="control-label mb-10">{{ __('Quantity') }}
                                                                <span id="unit_label"></span></label>
                                                            <input name="quantity" id="quantity" type="number"
                                                                   step="0.01" class="form-control" required>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="form-group col-md-6">
                                                            <label
                                                                class="control-label mb-10">{{ __('Total Weight') }}</label>
                                                            <input name="total_weight" id="total_weight" type="number"
                                                                   step="0.01" class="form-control" readonly>
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label
                                                                class="control-label mb-10">{{ __('Total Cost') }}</label>
                                                            <input name="total_cost" id="total_cost" type="number"
                                                                   step="0.01" class="form-control" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="form-group col-md-12">
                                                            <button type="submit"
                                                                    class="btn btn-primary btn-icon-anim">{{ __('Add Material') }}</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Packings Tab -->
                                    <div role="tabpanel" class="tab-pane" id="packings-tab">
                                        <div class="panel-body">
                                            <div class="form-wrap">
                                        <form action="{{ route('scsJob.storePacking', $job->id) }}" method="post" id="frmAddPacking">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-6">
                                                    <label class="control-label mb-10 text-left">{{ __('Select Packing') }}</label>
                                                    <select class="form-control select2" required name="packing_id" id="packing_id">
                                                        <option value="">{{ __('Select Packing') }}</option>
                                                        @foreach ($packings as $packing)
                                                            <option value="{{ $packing->id }}">
                                                                {{ $packing->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label class="control-label mb-10">{{ __('Quantity') }}</label>
                                                    <input name="quantity" id="packing_quantity" type="number" step="0.01" class="form-control" required min="1">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <div id="packing-details" class="alert alert-info" style="display: none;">
                                                        <strong>{{ __('Packing Details:') }}</strong>
                                                        <div id="packing-items-list"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <button type="submit" class="btn btn-success btn-icon-anim">
                                                        <i class="fa fa-archive"></i> {{ __('Add Packing') }}
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    </div>
                                    </div>
                                </div>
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
                                    <th>{{ __('Type') }}</th>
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
                                        <td>
                                            <span class="label label-primary">{{ __('Material') }}</span>
                                        </td>
                                        <td>{{ $material->category->parent_category ?? 'N/A' }}</td>
                                        <td>{{ $material->category->name }}</td>
                                        <td>{{ $material->name }}</td>
                                        <td>{{ $material->pivot->quantity }}</td>
                                        <td>{{ $material->unit ?? 'N/A' }}</td>
                                        <td>{{ $material->unit_weight }}</td>
                                        <td>{{ $material->pivot->total_weight }}</td>
                                        <td>{{ number_format($material->pivot->unit_book_price, 2) }}</td>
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

                                @foreach ($job->packings as $packing)
                                    <tr>
                                        <td>
                                            <span class="label label-info">{{ __('Packing') }}</span>
                                        </td>
                                        <td>{{ $packing->name }}</td>
                                        <td>{{ __('Sandwich Panel') }}</td>
                                        <td>{{ $packing->name }} ({{ $packing->items_count }} items)</td>
                                        <td>{{ $packing->pivot->quantity }}</td>
                                        <td>{{ __('Pack') }}</td>
                                        <td>{{ __('N/A') }}</td>
                                        <td>{{ __('N/A') }}</td>
                                        <td>{{ __('N/A') }}</td>
                                        <td>{{ __('N/A') }}</td>
                                        @if(!$job->is_closed && Auth::user()->hasPermission('SCS Jobs', 'Update'))
                                            <td>
                                                <button class="btn btn-info btn-icon-anim btn-square btn-xsm showPackingDetails"
                                                        data-packing-id="{{ $packing->id }}"
                                                        data-packing-name="{{ $packing->name }}"
                                                        title="{{ __('View Packing Details') }}">
                                                    <i class="fa fa-info"></i>
                                                </button>
                                                <button class="btn btn-danger btn-icon-anim btn-square btn-xsm deletePacking"
                                                        data-job-id="{{ $job->id }}"
                                                        data-packing-id="{{ $packing->id }}"
                                                        title="{{ __('Delete Packing') }}">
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

        <!-- Packing Details Modal -->
        <div class="modal fade" id="packingDetailsModal" tabindex="-1" role="dialog" aria-labelledby="packingDetailsModalLabel">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <h4 class="modal-title" id="packingDetailsModalLabel">
                            <i class="fa fa-archive"></i> {{ __('Packing Details') }}: <span id="packingName"></span>
                        </h4>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead class="bg-primary txt-light">
                                            <tr>
                                                <th>{{ __('#') }}</th>
                                                <th>{{ __('Name') }}</th>
                                                <th>{{ __('Code') }}</th>
                                                <th>{{ __('Top Layer') }}</th>
                                                <th>{{ __('Bottom Layer') }}</th>
                                                <th>{{ __('Foam') }}</th>
                                                <th>{{ __('Thickness') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody id="packingItemsTable">
                                            <!-- Packing items will be loaded here -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">{{ __('Close') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('addCustomScripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $('.js-switch-1').each(function () {
            new Switchery($(this)[0], {
                color: '#7c8bc7', jackColor: '#9decff', disabled: false
            });
        });
        $('.js-switch-2').each(function () {
            new Switchery($(this)[0], {
                color: '#7c8bc7', jackColor: '#9decff', disabled: false
            });
        });
        $(document).ready(function() {
            // Initialize Select2
            $('#category_id, #material_id, #packing_id').select2({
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

            // Handle packing selection
            $('#packing_id').change(function() {
                var selectedOption = $(this).find('option:selected');
                var itemsCount = selectedOption.data('items') || 0;

                if (selectedOption.val()) {
                    $('#packing-details').show();
                    $('#packing-items-list').html('<p>{{ __("This packing contains") }} ' + itemsCount + ' {{ __("items") }}</p>');
                } else {
                    $('#packing-details').hide();
                }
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

            // Handle packing form submission
            $('#frmAddPacking').submit(function(e) {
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
                        let errorMessage = xhr.responseJSON?.message || 'An error occurred while adding the packing.';
                        let errorTitle = 'Error';

                        if (xhr.status === 403) {
                            errorTitle = 'Unauthorized';
                            errorMessage = xhr.responseJSON.message || 'You do not have permission to add packings.';
                        } else if (xhr.status === 422) {
                            errorTitle = 'Cannot Add';
                            errorMessage = xhr.responseJSON.message || 'Packing already added to this job.';
                        }

                        Swal.fire({
                            icon: 'error',
                            title: errorTitle,
                            text: errorMessage
                        });

                        console.error('Error adding packing:', xhr.responseText);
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

            // Handle delete packing
            $(document).on('click', '.deletePacking', function(e) {
                e.preventDefault();
                var jobId = $(this).data('job-id');
                var packingId = $(this).data('packing-id');
                Swal.fire({
                    title: '{{ __('Are you sure?') }}',
                    text: '{{ __('You are about to delete this packing from the job!') }}',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: '{{ __('Yes, delete it!') }}'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                            url: "{{ route('scsJob.destroyPacking', ['job' => ':jobId', 'packing' => ':packingId']) }}"
                                .replace(':jobId', jobId).replace(':packingId', packingId),
                            type: 'DELETE',
                            success: function(data) {
                                Swal.fire({
                                    icon: 'success',
                                    title: '{{ __('Deleted!') }}',
                                    text: data.message
                                }).then(() => location.reload());
                            },
                            error: function(xhr) {
                                let errorMessage = xhr.responseJSON?.message || 'An error occurred while deleting the packing.';
                                let errorTitle = 'Error';

                                if (xhr.status === 403) {
                                    errorTitle = 'Unauthorized';
                                    errorMessage = xhr.responseJSON.message || 'You do not have permission to delete packings.';
                                } else if (xhr.status === 404) {
                                    errorTitle = 'Not Found';
                                    errorMessage = xhr.responseJSON.message || 'Packing not found in this job.';
                                } else if (xhr.status === 422) {
                                    errorTitle = 'Cannot Delete';
                                    errorMessage = xhr.responseJSON.message || 'Cannot delete packing from a closed job.';
                                }

                                Swal.fire({
                                    icon: 'error',
                                    title: errorTitle,
                                    text: errorMessage
                                });

                                console.error('Error deleting packing:', xhr.responseText);
                            }
                        });
                    }
                });
            });

            // Handle show packing details
            $(document).on('click', '.showPackingDetails', function(e) {
                e.preventDefault();
                var packingId = $(this).data('packing-id');
                var packingName = $(this).data('packing-name');

                // Set the packing name in the modal
                $('#packingName').text(packingName);

                // Show loading in the table
                $('#packingItemsTable').html('<tr><td colspan="4" class="text-center"><i class="fa fa-spinner fa-spin"></i> {{ __("Loading...") }}</td></tr>');

                // Show the modal
                $('#packingDetailsModal').modal('show');

                // Load packing details via AJAX
                $.ajax({
                    url: "{{ route('swp.show', ':packingId') }}".replace(':packingId', packingId),
                    type: 'GET',
                    success: function(data) {
                        var itemsHtml = '';
                        if (data && Object.keys(data).length > 0) {
                            itemsHtml = '<tr>' +
                                '<td>1</td>' +
                                '<td>' + (data.name || 'N/A') + '</td>' +
                                '<td>' + (data.code || 'N/A') + '</td>' +
                                '<td>' + (data.top_layer ? data.top_layer.name : 'N/A') + '</td>' +
                                '<td>' + (data.bottom_layer ? data.bottom_layer.name : 'N/A') + '</td>' +
                                '<td>' + (data.swp_thk ? data.swp_thk.name : 'N/A') + '</td>' +
                                '<td>' + (data.swp_type ? data.swp_type.name : 'N/A') + '</td>' +
                                '</tr>';
                        } else {
                            itemsHtml = '<tr><td colspan="7" class="text-center">{{ __("No items found in this packing.") }}</td></tr>';
                        }
                        $('#packingItemsTable').html(itemsHtml);
                    },
                    error: function(xhr) {
                        $('#packingItemsTable').html('<tr><td colspan="7" class="text-center text-danger">{{ __("Error loading packing details.") }}</td></tr>');
                        console.error('Error loading packing details:', xhr.responseText);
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
        });
    </script>
@endsection
