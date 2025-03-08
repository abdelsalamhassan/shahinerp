@extends('layouts.main')

@section('pageContent')
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Materials</h6>
                    </div>
                    <div style="text-align:{{ ($lang == 'ar') ? 'left' : 'right' }};">
                        <button type="button" class="btn btn-primary btn-icon-anim" data-toggle="modal" data-target="#materialModal" onclick="resetForm()">
                            <span>Add Material</span>  <i class="fa fa-plus"></i>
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
                                        <th>Category</th>
                                        <th>Name</th>
                                        <th>Specs</th>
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
        <div class="modal fade" id="materialModal" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <table style="width:100%">
                            <tr>
                                <td>
                                    <h5 class="modal-title" id="exampleModalLabel">Add Material</h5>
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
                        <form id="materialForm" method="post">
                            @csrf
                            <input type="hidden" name="materialId" id="materialId" value="0">
                            <div class="form-group">
                                <label class="control-label mb-10">Category</label>
                                <select name="category_id" id="category_id" class="form-control" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="control-label mb-10">Name</label>
                                <input name="name" id="name" type="text" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label class="control-label mb-10">Specs</label>
                                <input name="specs" id="specs" type="text" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label class="control-label mb-10">Unit</label>
                                <input name="unit" id="unit" type="text" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label class="control-label mb-10">Unit Weight</label>
                                <input name="unit_weight" id="unit_weight" type="number" step="0.01" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label class="control-label mb-10">Unit Book Price</label>
                                <input name="unit_book_price" id="unit_book_price" type="number" step="0.01" class="form-control" required>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button id="materialSave" type="submit" form="materialForm" class="btn btn-primary btn-icon-anim">
                            <span>Save</span>  <i class="fa fa-plus"></i>
                        </button>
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
        }

        $(document).ready(function() {
            let materialTbl = $('#materialTable').DataTable({
                dom: 'Blfrtip',
                buttons: [
                    { extend: 'copyHtml5', text: '<i class="fa fa-copy"></i>', titleAttr: 'Copy' },
                    { extend: 'excelHtml5', text: '<i class="fa fa-file-excel-o"></i>', titleAttr: 'Excel' },
                    { extend: 'print', text: '<i class="fa fa-print"></i>', exportOptions: { columns: ':visible' } },
                    {
                        text: '<i class="fa fa-file-code-o"></i>',
                        titleAttr: 'JSON Collection',
                        action: function(e, dt, button, config) {
                            var data = dt.buttons.exportData();
                            $.fn.dataTable.fileSave(
                                new Blob([JSON.stringify(data)]),
                                'Export.json'
                            );
                        }
                    },
                    { extend: 'colvis', text: '<i class="fa fa-eye-slash"></i>', titleAttr: 'Column visibility' }
                ],
                stateSave: true,
                lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
                processing: true,
                serverSide: true,
                ajax: "{{ route('materials.index') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'id', name: 'id', visible: false },
                    { data: 'category_name', name: 'category_name' },
                    { data: 'name', name: 'name' },
                    { data: 'specs', name: 'specs' },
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
                        $('#category_id').val(data.category_id);
                        $('#name').val(data.name);
                        $('#specs').val(data.specs);
                        $('#unit').val(data.unit);
                        $('#unit_weight').val(data.unit_weight);
                        $('#unit_book_price').val(data.unit_book_price);
                        $('.modal-title').text('Edit Material');
                        $('#materialModal').modal('show');
                    },
                    error: function(xhr) {
                        console.error('Error fetching material:', xhr.responseText);
                    }
                });
            });

            // Save Material (Add/Update)
            $('#materialForm').submit(function(e) {
                e.preventDefault();
                let materialId = parseInt($('#materialId').val());
                let token = $('#materialForm').find('input[name="_token"]').val();
                let method = (materialId > 0) ? 'PUT' : 'POST';
                let url = (materialId > 0)
                    ? "{{ route('materials.update', ':id') }}".replace(':id', materialId)
                    : "{{ route('materials.store') }}";

                $.ajax({
                    type: 'post',
                    url: url,
                    headers: { 'X-CSRF-TOKEN': token },
                    data: $(this).serialize() + '&_method=' + method,
                    success: function(data) {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: data.message
                            });
                            $('#materialModal').modal('hide');
                            resetForm();
                            materialTbl.ajax.reload();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.message
                            });
                        }
                    },
                    error: function(xhr) {
                        console.error('Error saving material:', xhr.responseText);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred while saving the material.'
                        });
                    }
                });
            });

            // Delete Material
            $(document).on('click', '.deleteMaterial', function(e) {
                e.preventDefault();
                var materialId = $(this).data('id');

                Swal.fire({
                    title: 'Are you sure you want to delete this material?',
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
                            url: "{{ route('materials.destroy', ':id') }}".replace(':id', materialId),
                            type: 'DELETE',
                            success: function(data) {
                                if (data.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Deleted!',
                                        text: data.message
                                    });
                                    materialTbl.ajax.reload();
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: data.message
                                    });
                                }
                            },
                            error: function(xhr) {
                                console.error('Error deleting material:', xhr.responseText);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'An error occurred while deleting the material.'
                                });
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
