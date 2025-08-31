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
                                <option value="">Select Category</option>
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

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="control-label mb-10">Finance Code</label>
                            <input name="finance_code" id="finance_code" type="text" class="form-control">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="control-label mb-10">Name</label>
                            <input name="name" id="name" type="text" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="control-label mb-10">Specs</label>
                            <input name="specs" id="specs" type="text" class="form-control" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="control-label mb-10">Grade</label>
                            <input name="grade" id="grade" type="text" class="form-control" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="control-label mb-10">Unit</label>
                            <input name="unit" id="unit" type="text" class="form-control" required>
                        </div>

                        <div class="col-md-6 form-group">
                            <label class="control-label mb-10">Scrap</label>
                            <input name="scrap" id="scrap" type="number" step="0.1" class="form-control" >
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="control-label mb-10">Unit Weight</label>
                            <input name="unit_weight" id="unit_weight" type="number" step="0.01" class="form-control" required>
                        </div>
{{--                        @if (Auth::user()->hasPermission('Materials', 'Update Raw Material Price'))--}}
                        <div class="col-md-6 form-group">
                            <label class="control-label mb-10">Raw Material Price</label>
                            <input name="raw_material_price" id="raw_material_price" type="number" step="0.01" class="form-control price-component" required>
                        </div>
{{--                        @endif--}}
                    </div>

                    <div class="row">
{{--                        @if (Auth::user()->hasPermission('Materials', 'Update STD Welding Price'))--}}
                        <div class="col-md-6 form-group">
                            <label class="control-label mb-10">STD Welding Price</label>
                            <input name="std_welding_price" id="std_welding_price" type="number" step="0.01" class="form-control price-component" required>
                        </div>
{{--                        @endif--}}
{{--                            @if (Auth::user()->hasPermission('Materials', 'Update STD MHR Price'))--}}
                        <div class="col-md-6 form-group">
                            <label class="control-label mb-10">STD MHR Price for MFG</label>
                            <input name="std_mhr_price_for_mfg" id="std_mhr_price_for_mfg" type="number" step="0.01" class="form-control price-component" required>
                        </div>
{{--                         @endif--}}
                    </div>

                    <div class="row">
{{--                        @if (Auth::user()->hasPermission('Materials', 'Update Overhead'))--}}
                        <div class="col-md-6 form-group">
                            <label class="control-label mb-10">Overhead</label>
                            <input name="over_head" id="over_head" type="number" step="0.01" class="form-control price-component" required>
                        </div>
{{--                        @endif--}}
{{--                            @if (Auth::user()->hasPermission('Materials', 'Update Machine Depreciation'))--}}
                        <div class="col-md-6 form-group">
                            <label class="control-label mb-10">Machine Depreciation</label>
                            <input name="machine_depreciation" id="machine_depreciation" type="number" step="0.01" class="form-control price-component" required>
                        </div>
{{--                            @endif--}}
                    </div>

{{--                       @if (Auth::user()->hasPermission('Materials', 'View Unit Book Price'))--}}
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="control-label mb-10">Unit Book Price ( Total )</label>
                            <input name="unit_book_price" id="unit_book_price" type="number" step="0.01" class="form-control" readonly>
                        </div>
                    </div>
{{--                    @endif--}}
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
