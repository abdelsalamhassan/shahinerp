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

    // Function to calculate unit_book_price
    function calculateUnitBookPrice() {
        let rawMaterialPrice = parseFloat($('#raw_material_price').val()) || 0;
        let stdWeldingPrice = parseFloat($('#std_welding_price').val()) || 0;
        let stdMhrPriceForMfg = parseFloat($('#std_mhr_price_for_mfg').val()) || 0;
        let overHead = parseFloat($('#over_head').val()) || 0;
        let machineDepreciation = parseFloat($('#machine_depreciation').val()) || 0;

        let total = rawMaterialPrice + stdWeldingPrice + stdMhrPriceForMfg + overHead + machineDepreciation;
        $('#unit_book_price').val(total.toFixed(2));
    }

    // Function to calculate unit_book_price in update price modal
    function calculateUnitBookPriceUpdate() {
        let rawMaterialPrice = parseFloat($('#raw_material_price_update').val()) || 0;
        let stdWeldingPrice = parseFloat($('#std_welding_price_update').val()) || 0;
        let stdMhrPriceForMfg = parseFloat($('#std_mhr_price_for_mfg_update').val()) || 0;
        let overHead = parseFloat($('#over_head_update').val()) || 0;
        let machineDepreciation = parseFloat($('#machine_depreciation_update').val()) || 0;

        let total = rawMaterialPrice + stdWeldingPrice + stdMhrPriceForMfg + overHead + machineDepreciation;
        $('#newPrice').val(total.toFixed(2));
    }

    $(document).ready(function() {
        // Calculate unit_book_price on input change
        $('.price-component').on('input', calculateUnitBookPrice);
        $('.price-component-update').on('input', calculateUnitBookPriceUpdate);

        // Popover settings
        var vSettingsPopover = {
            html: true,
            selector: 'button.btn_options_popover',
            placement: $('html').css('direction') === 'rtl' ? 'right' : 'left',
            content: function() {
                return $(this).next('div').html();
            },
            animation: true
        };
        // Initialize popovers
        $('body').popover(vSettingsPopover);

        // Handle popover toggle
        $('body').on('click', 'button.btn_options_popover', function() {
            $('button.btn_options_popover').not(this).popover('hide');
            $(this).popover('toggle');
        });

        // Close popover when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.tbl_options_wrapper').length) {
                $('button.btn_options_popover').popover('hide');
            }
        });
        
        // Close popover when clicking on any action button
        $(document).on('click', '.updatePriceBtn, .edit_material_btn, .priceHistoryBtn, .deleteMaterial', function() {
            $('button.btn_options_popover').popover('hide');
        });

        // Add event handler for category filter
        $('#categoryFilter').on('change', function() {
            materialTbl.ajax.reload();
        });

        let materialTbl = $('#materialTable').DataTable({
            dom: 'Blfrtip',
            buttons: ['copyHtml5', 'excelHtml5', 'print'],
            stateSave: true,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ $ajaxUrl ?? route('materials.index') }}",
                data: function(d) {
                    d.category_id = $('#categoryFilter').val();
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'id', name: 'id', visible: false },
                { data: 'parent_category', name: 'parent_category' },
                { data: 'category_name', name: 'category_name' },
                { data: 'name', name: 'name' },
                { data: 'specs', name: 'specs' },
                { data: 'code', name: 'code' },
                { data: 'finance_code', name: 'finance_code' },
                { data: 'grade', name: 'grade' },
                { data: 'unit', name: 'unit' },
                { data: 'unit_weight', name: 'unit_weight' },
                { data: 'scrap', name: 'scrap' },
                { data: 'unit_book_price', name: 'unit_book_price' },
                { data: 'added_by', name: 'added_by' },
                { data: 'created_at', name: 'created_at' },
                { data: 'tbl_options', name: 'tbl_options', orderable: false, searchable: false }
            ],
            order: [[1, "desc"]]
        });

        // Edit Material - Populate new fields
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
                    $('#code').val(data.code);
                    $('#finance_code').val(data.finance_code);
                    $('#grade').val(data.grade);
                    $('#unit').val(data.unit);
                    $('#unit_weight').val(data.unit_weight);
                    $('#scrap').val(data.scrap);
                    $('#raw_material_price').val(data.raw_material_price);
                    $('#std_welding_price').val(data.std_welding_price);
                    $('#std_mhr_price_for_mfg').val(data.std_mhr_price_for_mfg);
                    $('#over_head').val(data.over_head);
                    $('#machine_depreciation').val(data.machine_depreciation);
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
                    Swal.fire('Error', 'Failed to save material.', 'error');
                }
            });
        });

        // Delete Material
        $(document).on('click', '.deleteMaterial', function(e) {
            e.preventDefault();
            var materialId = $(this).data('id');

            Swal.fire({
                title: 'Are you sure?',
                text: "This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                        url: "{{ route('materials.destroy', ':id') }}".replace(':id', materialId),
                        type: 'DELETE',
                        success: function(data) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: data.message
                            });
                            materialTbl.ajax.reload();
                        },
                        error: function(xhr) {
                            let errorMessage = 'An error occurred while deleting the material.';
                            let errorTitle = 'Error';

                            if (xhr.status === 403) {
                                errorMessage = xhr.responseJSON.message || 'You do not have permission to delete this material.';
                                errorTitle = 'Unauthorized';
                            } else if (xhr.status === 422) {
                                errorMessage = xhr.responseJSON.message || 'Cannot delete material because it is associated with one or more jobs.';
                                errorTitle = 'Cannot Delete';
                            } else if (xhr.status === 404) {
                                errorMessage = 'Material not found.';
                                errorTitle = 'Not Found';
                            } else if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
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

        // Update Price Modal - Populate fields
        $(document).on('click', '.updatePriceBtn', function() {
            var materialId = $(this).data('id');
            var currentMaterialName = $(this).data('name');

            $.ajax({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                url: "{{ route('materials.edit', ':id') }}".replace(':id', materialId),
                type: 'GET',
                success: function(data) {
                    $('#updateMaterialId').val(data.id);
                    $('#raw_material_price_update').val(data.raw_material_price);
                    $('#std_welding_price_update').val(data.std_welding_price);
                    $('#std_mhr_price_for_mfg_update').val(data.std_mhr_price_for_mfg);
                    $('#over_head_update').val(data.over_head);
                    $('#machine_depreciation_update').val(data.machine_depreciation);
                    $('#newPrice').val(data.unit_book_price);
                    $('#updatePriceModal').modal('show');
                    $('#updatePriceLabel').text("Update Price For: " + currentMaterialName);
                },
                error: function(xhr) {
                    Swal.fire('Error', 'Failed to fetch material data.', 'error');
                }
            });
        });

        // Update Price Submission
        $('#updatePriceForm').submit(function(e) {
            e.preventDefault();
            var materialId = $('#updateMaterialId').val();
            var formData = $(this).serialize();

            $.ajax({
                type: 'PUT',
                url: "{{ route('materials.update', ':id') }}".replace(':id', materialId),
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                data: formData,
                success: function(data) {
                    Swal.fire('Success', data.message, 'success');
                    $('#updatePriceModal').modal('hide');
                    materialTbl.ajax.reload();
                },
                error: function(xhr) {
                    Swal.fire('Error', 'Failed to update price.', 'error');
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
