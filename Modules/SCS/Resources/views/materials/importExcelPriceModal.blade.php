
<!-- Import Price Modal -->
<div class="modal fade" id="importPriceModal" role="dialog" {{--aria-labelledby="importPriceLabel"--}} aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" >Import Material Prices</h5>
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
