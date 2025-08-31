@extends('layouts.main')

@section('pageContent')
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{ $pageTitle }}</h6>
                    </div>
                    <div style="text-align:{{ ($lang == 'ar') ? 'left' : 'right' }};">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#createPackingModal">
                            <i class="fa fa-plus"></i> Add Packing
                        </button>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="packingsTable" class="table table-condensed table-hover table-bordered display txt-center">
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Code</th>
                                        <th>Finance Code</th>
                                        <th>Top Layer</th>
                                        <th>Bottom Layer</th>
                                        <th>SWP Type</th>
                                        <th>SWP Thickness</th>
                                        <th>Items</th>
                                        <th>Options</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($packings as $idx => $packing)
                                        <tr>
                                            <td>{{ $idx + 1 }}</td>
                                            <td>{{ $packing->name }}</td>
                                            <td>{{ $packing->code }}</td>
                                            <td>{{ $packing->finance_code }}</td>
                                            <td>{{ $packing->topLayer ? $packing->topLayer->name : '-' }}</td>
                                            <td>{{ $packing->bottomLayer ? $packing->bottomLayer->name : '-' }}</td>
                                            <td>{{ $packing->swpType ? $packing->swpType->name : '-' }}</td>
                                            <td>{{ $packing->swpThk ? $packing->swpThk->name : '-' }}</td>
                                            <td>{{ $packing->items_count }}</td>
                                            <td>
                                                <button class="btn btn-info btn-icon-anim btn-square btn-xsm showPackingBtn" data-id="{{ $packing->id }}">
                                                    <i class="fa fa-eye"></i>
                                                </button>
                                                <button class="btn btn-primary btn-icon-anim btn-square btn-xsm  editPackingBtn" data-id="{{ $packing->id }}">
                                                    <i class="fa fa-edit"></i>
                                                </button>
                                                <button class="btn btn-danger btn-icon-anim btn-square btn-xsm deletePackingBtn" data-id="{{ $packing->id }}">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create Packing Modal -->
        <div class="modal fade" id="createPackingModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Create Packing</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="packingForm" action="{{ route('swp.store') }}" method="POST">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="packing_name">Packing Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="packing_name" name="name" placeholder="Enter packing name" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="packing_code">Code</label>
                                    <input type="text" class="form-control" id="packing_code" name="code" placeholder="Enter code">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="finance_code">Finance Code</label>
                                    <input type="text" class="form-control" id="finance_code" name="finance_code" placeholder="Enter finance code">
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="top_layer">Top Layer <span class="text-danger">*</span></label>
                                    <select class="form-control select2" id="top_layer" name="top_layer" required>
                                        <option value="">Select Top Layer</option>
                                        @foreach($top_layers as $material)
                                            <option value="{{ $material->id }}">{{ $material->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="bottom_layer">Bottom Layer <span class="text-danger">*</span></label>
                                    <select class="form-control select2" id="bottom_layer" name="bottom_layer" required>
                                        <option value="">Select Bottom Layer</option>
                                        @foreach($bottom_layers as $material)
                                            <option value="{{ $material->id }}">{{ $material->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="swp_type">SWP Type <span class="text-danger">*</span></label>
                                    <select class="form-control select2" id="swp_type" name="swp_type" required>
                                        <option value="">Select SWP Type</option>
                                        @foreach($swp_type as $material)
                                            <option value="{{ $material->id }}">{{ $material->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="swp_thk">SWP Thickness <span class="text-danger">*</span></label>
                                    <select class="form-control select2" id="swp_thk" name="swp_thk" required>
                                        <option value="">Select SWP Thickness</option>
                                        @foreach($swp_thk as $material)
                                            <option value="{{ $material->id }}">{{ $material->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row">

                            </div>

                            <div class="form-group">
                                <label for="packing_notes">Notes</label>
                                <textarea class="form-control" id="packing_notes" name="notes" rows="2" placeholder="Optional notes"></textarea>
                            </div>
{{--                            <div class="form-group">--}}
{{--                                <label for="product_selector">Add Sandwich Panels</label>--}}
{{--                                <div class="input-group">--}}
{{--                                    <select id="product_selector" class="form-control select2">--}}
{{--                                        <option value="">Select a product</option>--}}
{{--                                        @foreach($products as $product)--}}
{{--                                            <option value="{{ $product->id }}">{{ $product->title_ar }}</option>--}}
{{--                                        @endforeach--}}
{{--                                    </select>--}}
{{--                                    <span class="input-group-btn">--}}
{{--                                        <button type="button" id="add_product_btn" class="btn btn-primary">Add</button>--}}
{{--                                    </span>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="table-wrap">--}}
{{--                                <div class="table-responsive">--}}
{{--                                    <table id="packingItemsTable" class="table table-condensed table-hover table-bordered display txt-center">--}}
{{--                                        <thead class="bg-primary txt-light">--}}
{{--                                        <tr>--}}
{{--                                            <th>#</th>--}}
{{--                                            <th>Product</th>--}}
{{--                                            <th>Quantity</th>--}}
{{--                                            <th>Actions</th>--}}
{{--                                        </tr>--}}
{{--                                        </thead>--}}
{{--                                        kell--}}
{{--                                        <tbody></tbody>--}}
{{--                                    </table>--}}
{{--                                </div>--}}
{{--                            </div>--}}
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success">
                                    <i class="fa fa-save"></i> Create Packing
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Packing Modal -->
        <div class="modal fade" id="editPackingModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Packing</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="editPackingForm" method="POST">
                            <input type="hidden" name="id" id="edit_packing_id">
                            <div class="form-group">
                                <label for="edit_packing_name">Packing Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_packing_name" name="name" placeholder="Enter packing name" required>
                            </div>
                            <div class="form-group">
                                <label for="edit_packing_code">Code</label>
                                <input type="text" class="form-control" id="edit_packing_code" name="code" placeholder="Enter code">
                            </div>
                            <div class="form-group">
                                <label for="edit_finance_code">Finance Code</label>
                                <input type="text" class="form-control" id="edit_finance_code" name="finance_code" placeholder="Enter finance code">
                            </div>
                            <div class="form-group">
                                <label for="edit_top_layer">Top Layer <span class="text-danger">*</span></label>
                                <select class="form-control select2" id="edit_top_layer" name="top_layer" required>
                                    <option value="">Select Top Layer</option>
                                    @foreach($top_layers as $material)
                                        <option value="{{ $material->id }}">{{ $material->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="edit_bottom_layer">Bottom Layer <span class="text-danger">*</span></label>
                                <select class="form-control select2" id="edit_bottom_layer" name="bottom_layer" required>
                                <option value="">Select Bottom Layer</option>
                                @foreach($bottom_layers as $material)
                                    <option value="{{ $material->id }}">{{ $material->name }}</option>
                                    @endforeach
                                    </select>
                            </div>
                            <div class="form-group">
                                <label for="edit_swp_type">SWP Type <span class="text-danger">*</span></label>
                                <select class="form-control select2" id="edit_swp_type" name="swp_type" required>
                                    <option value="">Select SWP Type</option>
                                    @foreach($swp_type as $material)
                                        < AngularFireModule.initializeApp(environment.firebaseConfig),
                                        <option value="{{ $material->id }}">{{ $material->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="edit_swp_thk">SWP Thickness <span class="text-danger">*</span></label>
                                <select class="form-control select2" id="edit_swp_thk" name="swp_thk" required>
                                    <option value="">Select SWP Thickness</option>
                                    @foreach($swp_thk as $material)
                                        <option value="{{ $material->id }}">{{ $material->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="edit_packing_notes">Notes</label>
                                <textarea class="form-control" id="edit_packing_notes" name="notes" rows="2" placeholder="Optional notes"></textarea>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success">
                                    <i class="fa fa-save"></i> Update Packing
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Details Modal -->
        <div class="modal fade" id="packingDetailsModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="packingDetailsLabel">Packing Details</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label><strong>Name:</strong></label>
                            <span id="details_name"></span>
                        </div>
                        <div class="form-group">
                            <label><strong>Code:</strong></label>
                            <span id="details_code"></span>
                        </div>
                        <div class="form-group">
                            <label><strong>Finance Code:</strong></label>
                            <span id="details_finance_code"></span>
                        </div>
                        <div class="form-group">
                            <label><strong>Top Layer:</strong></label>
                            <span id="details_top_layer"></span>
                        </div>
                        <div class="form-group">
                            <label><strong>Bottom Layer:</strong></label>
                            <span id="details_bottom_layer"></span>
                        </div>
                        <div class="form-group">
                            <label><strong>SWP Type:</strong></label>
                            <span id="details_swp_type"></span>
                        </div>
                        <div class="form-group">
                            <label><strong>SWP Thickness:</strong></label>
                            <span id="details_swp_thk"></span>
                        </div>
                        <div class="form-group">
                            <label><strong>Notes:</strong></label>
                            <span id="details_notes"></span>
                        </div>
                        <div class="form-group">
                            <label><strong>Added By:</strong></label>
                            <contact-form></contact-form>
                            <span id="details_added_by"></span>
                        </div>
                        <div class="form-group">
                            <label></strong>Updated By:</strong></label>
                            <span id="details_updated_by"></span>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('addCustomScripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>

        $('#packingForm').on('submit', function(e) {
            e.preventDefault();
            const formData = $(this).serialize();
            $.ajax({
                url: '{{ route('swp.store') }}',
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                data: formData,
                success: function(res) {
                    Swal.fire('Success', res.message, 'success');
                    $('#createPackingModal').modal('hide');
                    window.location.reload();
                },
                error: function(xhr) {
                    Swal.fire('Error', xhr.responseJSON?.message || 'Failed to create packing', 'error');
                }
            });
        });

        $('#editPackingForm').on('submit', function(e) {
            e.preventDefault();
            const formData = $(this).serialize();
            const packingId = $('#edit_packing_id').val();
            $.ajax({
                url: '{{ route('swp.update', ':id') }}'.replace(':id', packingId),
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                data: formData,
                success: function(res) {
                    Swal.fire('Success', res.message, 'success');
                    $('#editPackingModal').modal('hide');
                    window.location.reload();
                },
                error: function(xhr) {
                    Swal.fire('Error', xhr.responseJSON?.message || 'Failed to update packing', 'error');
                }
            });
        });

        $(document).on('click', '.showPackingBtn', function() {
            const id = $(this).data('id');
            $.ajax({
                url: '{{ route('swp.show', ':id') }}'.replace(':id', id),
                type: 'GET',
                success: function(data) {
                    $('#packingDetailsLabel').text('Packing: ' + data.name);
                    $('#details_name').text(data.name);
                    $('#details_code').text(data.code || '-');
                    $('#details_finance_code').text(data.finance_code || '-');
                    $('#details_top_layer').text(data.top_layer?.name || '-');
                    $('#details_bottom_layer').text(data.bottom_layer?.name || '-');
                    $('#details_swp_type').text(data.swp_type?.name || '-');
                    $('#details_swp_thk').text(data.swp_thk?.name || '-');
                    $('#details_notes').text(data.notes || '-');
                    $('#details_added_by').text(data.added_by || '-');
                    $('#details_updated_by').text(data.updated_by || '-');
                    const tbody = $('#packingDetailsBody');
                    tbody.empty();
                    if (!data.items.length) {
                        tbody.append('<tr><td colspan="2">No items</td></tr>');
                    } else {
                        data.items.forEach(function(item) {
                            tbody.append(`<tr><td>${item.product_name || item.product_id}</td><td>${item.quantity}</td></tr>`);
                        });
                    }
                    $('#packingDetailsModal').modal('show');
                }
            });
        });

        $(document).on('click', '.editPackingBtn', function() {
            const id = $(this).data('id');
            $.ajax({
                url: '{{ route('swp.show', ':id') }}'.replace(':id', id),
                type: 'GET',
                success: function(data) {
                    $('#edit_packing_id').val(data.id);
                    $('#edit_packing_name').val(data.name);
                    $('#edit_packing_code').val(data.code);
                    $('#edit_finance_code').val(data.finance_code);
                    $('#edit_top_layer').val(data.top_layer?.id || '').trigger('change');
                    $('#edit_bottom_layer').val(data.bottom_layer?.id || '').trigger('change');
                    $('#edit_swp_type').val(data.swp_type?.id || '').trigger('change');
                    $('#edit_swp_thk').val(data.swp_thk?.id || '').trigger('change');
                    $('#edit_packing_notes').val(data.notes);
                    const tbody = $('#editPackingItemsTable tbody');
                    tbody.empty();
                    itemIndex = 0;
                    data.items.forEach(function(item) {
                        addItemRow(item.product_id, item.product_name, 'editPackingItemsTable');
                        $(`#editPackingItemsTable tbody tr:last input[name="items[${itemIndex}][quantity]"]`).val(item.quantity);
                    });
                    $('#editPackingModal').modal('show');
                }
            });
        });

        $(document).on('click', '.deletePackingBtn', function() {
            const id = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: 'This action cannot be undone!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('swp.destroy', ':id') }}'.replace(':id', id),
                        type: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                        success: function(res) {
                            Swal.fire('Deleted!', res.message, 'success');
                            window.location.reload();
                        }
                    });
                }
            });
        });
    </script>
@endsection
