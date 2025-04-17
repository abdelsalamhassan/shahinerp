<!-- Update Price Modal -->
<div class="modal fade" id="updatePriceModal" role="dialog" aria-labelledby="updatePriceLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updatePriceLabel">Update Price For: </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="updatePriceForm">
                    @csrf
                    <input type="hidden" name="materialId" id="updateMaterialId">

                    <div class="row">
{{--                        @if (Auth::user()->hasPermission('Materials', 'Update Raw Material Price'))--}}
                            <div class="col-md-6 form-group">
                                <label class="control-label mb-10" for="raw_material_price_update">Raw Material Price</label>
                                <input type="number" step="0.01" class="form-control price-component-update" id="raw_material_price_update" name="raw_material_price" required>
                            </div>
{{--                        @endif--}}
{{--                        @if (Auth::user()->hasPermission('Materials', 'Update STD Welding Price'))--}}
                            <div class="col-md-6 form-group">
                                <label class="control-label mb-10" for="std_welding_price_update">STD Welding Price</label>
                                <input type="number" step="0.01" class="form-control price-component-update" id="std_welding_price_update" name="std_welding_price" required>
                            </div>
{{--                        @endif--}}
{{--                        @if (Auth::user()->hasPermission('Materials', 'Update STD MHR Price'))--}}
                            <div class="col-md-6 form-group">
                                <label class="control-label mb-10" for="std_mhr_price_for_mfg_update">STD MHR Price for MFG</label>
                                <input type="number" step="0.01" class="form-control price-component-update" id="std_mhr_price_for_mfg_update" name="std_mhr_price_for_mfg" required>
                            </div>
{{--                        @endif--}}
{{--                        @if (Auth::user()->hasPermission('Materials', 'Update Overhead'))--}}
                            <div class="col-md-6 form-group">
                                <label class="control-label mb-10" for="over_head_update">Overhead</label>
                                <input type="number" step="0.01" class="form-control price-component-update" id="over_head_update" name="over_head" required>
                            </div>
{{--                        @endif--}}
{{--                        @if (Auth::user()->hasPermission('Materials', 'Update Machine Depreciation'))--}}
                            <div class="col-md-6 form-group">
                                <label class="control-label mb-10" for="machine_depreciation_update">Machine Depreciation</label>
                                <input type="number" step="0.01" class="form-control price-component-update" id="machine_depreciation_update" name="machine_depreciation" required>
                            </div>
{{--                        @endif--}}
{{--                        @if (Auth::user()->hasPermission('Materials', 'View Unit Book Price'))--}}
                            <div class="col-md-6 form-group">
                                <label class="control-label mb-10" for="newPrice">Unit Book Price (Total)</label>
                                <input type="number" step="0.01" class="form-control" id="newPrice" name="unit_book_price" readonly>
                            </div>
{{--                        @endif--}}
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
