@extends('layouts.main')

@section('pageContent')
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Category Materials</h6>
                    </div>
                    <div style="text-align:{{ ($lang == 'ar') ? 'left' : 'right' }};">
                        <button type="button" class="btn btn-primary btn-icon-anim" data-toggle="modal" data-target="#categoryModal" onclick="resetForm()">
                            <span>Add Category</span>  <i class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="categoryTable" class="table table-condensed table-hover table-bordered display txt-center">
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>ID</th>
                                        <th>Parent Category</th>
                                        <th>Name</th>
                                        <th>Description</th>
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

        <!-- Category Modal -->
        <div class="modal fade" id="categoryModal" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <table style="width:100%">
                            <tr>
                                <td>
                                    <h5 class="modal-title" id="exampleModalLabel">Add Category</h5>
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
                        <form id="categoryForm" method="post">
                            @csrf
                            <input type="hidden" name="categoryId" id="categoryId" value="0">
                            <label for="parent_category">Parent Category:</label>
                            <select name="parent_category" id="parent_category" class="select2" required>
                                <option value="">Select a category</option>
                                <option value="steel">Steel</option>
                                <option value="accessories">Accessories (ACC)</option>
                                <option value="buyouts">Buyouts (BO)</option>
                                <option value="insulation">Insulation</option>
                            </select>

                            <div class="form-group">
                                <label class="control-label mb-10">Name</label>
                                <input name="name" id="name" type="text" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label class="control-label mb-10">Description</label>
                                <textarea name="description" id="description" class="form-control" required></textarea>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button id="categorySave" type="submit" form="categoryForm" class="btn btn-primary btn-icon-anim">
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
            $('#categoryForm')[0].reset();
            $('#categoryId').val('0');
            $('.modal-title').text('Add Category');
        }

        $(document).ready(function() {
            let categoryTbl = $('#categoryTable').DataTable({
                dom: 'Blfrtip',
                buttons: [
                    { extend: 'copyHtml5', text: '<i class="fa fa-copy"></i>', titleAttr: 'Copy' },
                    { extend: 'excelHtml5', text: '<i class="fa fa-file-excel-o"></i>', titleAttr: 'Excel' },
                    { extend: 'print', text: '<i class="fa fa-print"></i>', exportOptions: { columns: ':visible' } },
                    // {
                    //     text: '<i class="fa fa-file-code-o"></i>',
                    //     titleAttr: 'JSON Collection',
                    //     action: function(e, dt, button, config) {
                    //         var data = dt.buttons.exportData();
                    //         $.fn.dataTable.fileSave(
                    //             new Blob([JSON.stringify(data)]),
                    //             'Export.json'
                    //         );
                    //     }
                    // },
                    // { extend: 'colvis', text: '<i class="fa fa-eye-slash"></i>', titleAttr: 'Column visibility' }
                ],
                stateSave: true,
                lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
                processing: true,
                serverSide: true,
                ajax: "{{ route('scsCategoryMaterial.index') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'id', name: 'id', visible: false },
                    { data: 'parent_category', name: 'parent_category' },
                    { data: 'name', name: 'name' },
                    { data: 'description', name: 'description' },
                    { data: 'added_by', name: 'added_by' },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'tbl_options', name: 'tbl_options', orderable: false, searchable: false }
                ],
                order: [[1, "desc"]]
            });

            // Edit Category
            $(document).on('click', '.edit_category_btn', function() {
                var categoryId = $(this).data('id');
                $.ajax({
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    url: "{{ route('scsCategoryMaterial.edit', ':id') }}".replace(':id', categoryId),
                    type: 'GET',
                    success: function(data) {
                        $('#categoryId').val(data.id);
                        $('#name').val(data.name);
                        $('#description').val(data.description);
                        $('.modal-title').text('Edit Category');
                        $('#categoryModal').modal('show');
                    },
                    error: function(xhr) {
                        console.error('Error fetching category:', xhr.responseText);
                    }
                });
            });

            // Save Category (Add/Update)
            $('#categoryForm').submit(function(e) {
                e.preventDefault();
                let categoryId = parseInt($('#categoryId').val());
                let token = $('#categoryForm').find('input[name="_token"]').val();
                let method = (categoryId > 0) ? 'PUT' : 'POST';
                let url = (categoryId > 0)
                    ? "{{ route('scsCategoryMaterial.update', ':id') }}".replace(':id', categoryId)
                    : "{{ route('scsCategoryMaterial.store') }}";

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
                            $('#categoryModal').modal('hide');
                            resetForm();
                            categoryTbl.ajax.reload();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.message
                            });
                        }
                    },
                    error: function(xhr) {
                        console.error('Error saving category:', xhr.responseText);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred while saving the category.'
                        });
                    }
                });
            });

            // Delete Category
            $(document).on('click', '.deleteCategory', function(e) {
                e.preventDefault();
                var categoryId = $(this).data('id');

                Swal.fire({
                    title: 'Are you sure you want to delete this category?',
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
                            url: "{{ route('scsCategoryMaterial.destroy', ':id') }}".replace(':id', categoryId),
                            type: 'DELETE',
                            success: function(data) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    text: data.message
                                });
                                categoryTbl.ajax.reload();
                            },
                            error: function(xhr) {
                                let errorMessage = 'An error occurred while deleting the category.';
                                let errorTitle = 'Error';

                                if (xhr.status === 403) {
                                    errorMessage = xhr.responseJSON.message || 'You do not have permission to delete this category.';
                                    errorTitle = 'Unauthorized';
                                } else if (xhr.status === 422) {
                                    errorMessage = xhr.responseJSON.message || 'Cannot delete category because it has associated materials.';
                                    errorTitle = 'Cannot Delete';
                                } else if (xhr.status === 404) {
                                    errorMessage = 'Category not found.';
                                    errorTitle = 'Not Found';
                                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                                    errorMessage = xhr.responseJSON.message;
                                }

                                Swal.fire({
                                    icon: 'error',
                                    title: errorTitle,
                                    text: errorMessage
                                });

                                console.error('Error deleting category:', xhr.responseText);
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
