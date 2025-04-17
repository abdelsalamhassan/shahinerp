@extends('layouts.main')

@section('pageContent')
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Materials</h6>
                    </div>

                    <div style="text-align:{{ $lang == 'ar' ? 'left' : 'right' }};">
                        <button type="button" class="btn btn-primary btn-icon-anim" data-toggle="modal" data-target="#materialModal" onclick="resetForm()">
                            <span>Add Material</span> <i class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="materialTable" class="table table-condensed table-hover table-bordered display txt-center">
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>ID</th>
                                        <th>Parent</th>
                                        <th>Category</th>
                                        <th>Name</th>
                                        <th>Specs</th>
                                        <th>Code</th>
                                        <th>Grade</th>
                                        <th>Unit</th>
                                        <th>Unit Weight</th>
                                        <th>Unit Book Price</th>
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

        <!-- Material Modal -->
        <div class="modal fade" id="materialModal" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel">Add Material</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="materialForm" method="post">
                            @csrf
                            <input type="hidden" name="materialId" id="materialId" value="0">

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="control-label mb-10">Category</label>
                                    <select name="category_id" id="category_id" class="form-control select2" required>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label class="control-label mb-10">Code</label>
                                    <input name="code" id="code" type="text" class="form-control" required>
                                </div>
                            </div>
                            <!-- Two Columns per Row -->
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="control-label mb-10">Name</label>
                                    <input name="name" id="name" type="text" class="form-control" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label class="control-label mb-10">Specs</label>
                                    <input name="specs" id="specs" type="text" class="form-control" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="control-label mb-10">Grade</label>
                                    <input name="grade" id="grade" type="text" class="form-control" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label class="control-label mb-10">Unit</label>
                                    <input name="unit" id="unit" type="text" class="form-control" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="control-label mb-10">Unit Weight</label>
                                    <input name="unit_weight" id="unit_weight" type="number" step="0.01" class="form-control" required>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label class="control-label mb-10">Unit Book Price</label>
                                    <input name="unit_book_price" id="unit_book_price" type="number" step="0.01" class="form-control" required>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button id="materialSave" type="submit" form="materialForm" class="btn btn-primary btn-icon-anim">
                            <span>Save</span> <i class="fa fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Update Price Modal -->
        <div class="modal fade" id="updatePriceModal" role="dialog" aria-labelledby="updatePriceLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="updatePriceLabel">Update Price For : </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="updatePriceForm">
                            @csrf
                            <input type="hidden" name="materialId" id="updateMaterialId">
                            <div class="form-group">
                                <label for="newPrice">New Price</label>
                                <input type="number" step="0.01" class="form-control" id="newPrice" name="unit_book_price" required>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" form="updatePriceForm" class="btn btn-primary">Update Price</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Import Price Modal -->
        <div class="modal fade" id="importPriceModal" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Import Material Prices</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="importPriceForm" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="excel_file">Upload Excel File</label>
                                <input type="file" class="form-control" id="excel_file" name="excel_file" accept=".xlsx, .xls" required>
                                <small class="text-muted">File must have headers: <code>name</code> and <code>price</code></small>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" form="importPriceForm" class="btn btn-primary">Import</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Price History Modal -->
        <div class="modal fade" id="priceHistoryModal" role="dialog" aria-labelledby="priceHistoryLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="priceHistoryLabel">Price Change History</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th>Old Price</th>
                                <th>New Price</th>
                                <th>Updated By</th>
                                <th>Changed At</th>
                                <th>Method</th>
                            </tr>
                            </thead>
                            <tbody id="priceHistoryBody"></tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('addCustomScripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function resetForm() {
            $('#materialForm')[0].reset();
            $('#materialId').val('0');
            $('.modal-title').text('Add Material');

            // Pre-select "Web Plates" category
            var webPlatesCategoryId = {{ $webPlatesCategoryId ?? 'null' }};
            if (webPlatesCategoryId) {
                $('#category_id').val(webPlatesCategoryId).trigger('change');
            }
        }

        $(document).ready(function() {
            let materialTbl = $('#materialTable').DataTable({
                dom: 'Blfrtip',
                buttons: ['copyHtml5', 'excelHtml5', 'print'],
                stateSave: true,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                processing: true,
                serverSide: true,
                ajax: "{{ route('materials.web_plates') }}", // Updated to use the webPlates route
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'id', name: 'id', visible: false },
                    { data: 'parent_category', name: 'parent_category' },
                    { data: 'category_name', name: 'category_name' },
                    { data: 'name', name: 'name' },
                    { data: 'specs', name: 'specs' },
                    { data: 'code', name: 'code' },
                    { data: 'grade', name: 'grade' },
                    { data: 'unit', name: 'unit' },
                    { data: 'unit_weight', name: 'unit_weight' },
                    { data: 'unit_book_price', name: 'unit_book_price' },
                    { data: 'added_by', name: 'added_by' },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'tbl_options', name: 'tbl_options', orderable: false, searchable: false }
                ],
                order: [[1, "desc"]]
            });

            // Edit Material
            $(document).on('click', '.edit_material_btn', function() {
                var materialId = $(this).data('id');
                $.ajax({
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    url: "{{ route('materials.edit', ':id') }}".replace(':id', materialId),
                    type: 'GET',
                    success: function(data) {
                        $('#materialId').val(data.id);
                        $('#category_id').val(data.category_id).trigger('change'); // Trigger change for Select2
                        $('#name').val(data.name);
                        $('#specs').val(data.specs);
                        $('#code').val(data.code);
                        $('#grade').val(data.grade);
                        $('#unit').val(data.unit);
                        $('#unit_weight').val(data.unit_weight);
                        $('#unit_book_price').val(data.unit_book_price);
                        $('.modal-title').text('Edit Material');
                        $('#materialModal').modal('show');
                    },
                    error: function(xhr) {
                        Swal.fire('Error', 'Failed to fetch material data.', 'error');
                    }
                });
            });

            // Save Material (Add/Update)
            $('#materialForm').submit(function(e) {
                e.preventDefault();
                let materialId = $('#materialId').val();
                let method = materialId > 0 ? 'PUT' : 'POST';
                let url = materialId > 0
                    ? "{{ route('materials.update', ':id') }}".replace(':id', materialId)
                    : "{{ route('materials.store') }}";

                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    data: $(this).serialize() + '&_method=' + method,
                    success: function(data) {
                        Swal.fire('Success', data.message, 'success');
                        $('#materialModal').modal('hide');
                        resetForm();
                        materialTbl.ajax.reload();
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            let errorMessage = '';
                            for (let field in errors) {
                                errorMessage += errors[field].join('<br>') + '<br>';
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                html: errorMessage,
                            });
                        } else {
                            Swal.fire('Error', 'Failed to save material.', 'error');
                        }
                    }
                });
            });

            // Delete Material
            $(document).on('click', '.deleteMaterial', function() {
                var materialId = $(this).data('id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This action cannot be undone!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                            url: "{{ route('materials.destroy', ':id') }}".replace(':id', materialId),
                            type: 'DELETE',
                            success: function(data) {
                                Swal.fire('Deleted!', data.message, 'success');
                                materialTbl.ajax.reload();
                            },
                            error: function(xhr) {
                                Swal.fire('Error', 'Failed to delete material.', 'error');
                            }
                        });
                    }
                });
            });

            $(document).on('click', '.updatePriceBtn', function() {
                var materialId = $(this).data('id');
                var currentPrice = $(this).data('price');
                var currentMaterialName = $(this).data('name');

                $('#updateMaterialId').val(materialId);
                $('#newPrice').val(currentPrice);
                $('#updatePriceModal').modal('show');
                $('#updatePriceLabel').text("Update Price For: " + currentMaterialName);
            });

            $('#updatePriceForm').submit(function(e) {
                e.preventDefault();
                var materialId = $('#updateMaterialId').val();
                var newPrice = $('#newPrice').val();

                $.ajax({
                    type: 'POST',
                    url: "{{ route('materials.update', ':id') }}".replace(':id', materialId),
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    data: {
                        unit_book_price: newPrice,
                        _method: 'PUT'
                    },
                    success: function(data) {
                        Swal.fire('Success', data.message, 'success');
                        $('#updatePriceModal').modal('hide');
                        materialTbl.ajax.reload();
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            let errorMessage = '';
                            for (let field in errors) {
                                errorMessage += errors[field].join('<br>') + '<br>';
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                html: errorMessage,
                            });
                        } else {
                            Swal.fire('Error', 'Failed to update price.', 'error');
                        }
                    }
                });
            });

            // Import Price via Excel
            $('#importPriceForm').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);

                $.ajax({
                    url: "{{ route('materials.importPrice') }}",
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(data) {
                        Swal.fire('Success', data.message, 'success');
                        $('#importPriceModal').modal('hide');
                        materialTbl.ajax.reload();
                    },
                    error: function(xhr) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message
                            ? xhr.responseJSON.message
                            : 'Failed to import prices.';
                        Swal.fire('Error', errorMessage, 'error');
                    }
                });
            });

            // Update Price History
            $(document).on('click', '.priceHistoryBtn', function() {
                var materialId = $(this).data('id');
                var currentMaterialName = $(this).data('name');
                $.ajax({
                    url: "{{ route('materials.priceHistory', ':id') }}".replace(':id', materialId),
                    type: 'GET',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(data) {
                        var tbody = $('#priceHistoryBody');
                        tbody.empty();
                        if (data.length === 0) {
                            tbody.append('<tr><td colspan="5">No price history available.</td></tr>');
                        } else {
                            $.each(data, function(index, entry) {
                                tbody.append(`
                                    <tr>
                                        <td>${entry.old_price ?? 'N/A'}</td>
                                        <td>${entry.new_price}</td>
                                        <td>${entry.user ? entry.user.name : 'N/A'}</td>
                                        <td>${new Date(entry.changed_at).toLocaleString()}</td>
                                        <td>${entry.update_method || 'N/A'}</td>
                                    </tr>
                                `);
                            });
                        }
                        $('#priceHistoryModal').modal('show');
                        $('#priceHistoryLabel').text("History Price For: " + currentMaterialName);
                    },
                    error: function(xhr) {
                        Swal.fire('Error', 'Failed to load price history.', 'error');
                    }
                });
            });
        });
    </script>
@endsection
