<!-- scs/materials/index.blade.php -->
@extends('layouts.main')

@section('pageContent')
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
{{--                    <div class="pull-left">--}}
{{--                        <h6 class="panel-title txt-dark">{{ $pageTitle }}</h6>--}}
{{--                    </div>--}}
                    <div style="text-align:{{ $lang == 'ar' ? 'left' : 'right' }};">
                        <div class="form-group col-md-4 mb-0 d-flex align-items-center">
                            <label for="categoryFilter" class=" control-label mr-2 {{ $lang == 'ar' ? 'ml-2 mr-0' : 'mr-2 ml-0' }}">{{ __('Filter by Category') }}</label>
                            <select id="categoryFilter" class="form-control select2" style="width: auto; min-width: 150px;">
                                <option value="">{{ __('All Categories') }}</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="button" class="btn btn-primary btn-icon-anim" data-toggle="modal"
                                data-target="#materialModal" onclick="resetForm()">
                            <span>Add Material</span> <i class="fa fa-plus"></i>
                        </button>
                        @if($showImportButton ?? false)
                            <button type="button" class="btn btn-success btn-icon-anim" data-toggle="modal"
                                    data-target="#importPriceModal">
                                <span>Import Prices</span> <i class="fa fa-upload"></i>
                            </button>
                        @endif
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="materialTable"
                                       class="table table-condensed table-hover table-bordered display txt-center">
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>ID</th>
                                        <th>Parent</th>
                                        <th>Category</th>
                                        <th>Name</th>
                                        <th>Specs</th>
                                        <th>Code</th>
                                        <th>Finance Code</th>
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

        @include('scs::materials.materialModalForm')
        @include('scs::materials.updatePriceModal')
        @include('scs::materials.importExcelPriceModal')
        @include('scs::materials.priceHistoryModal')
    </div>
@endsection

@section('addCustomScripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @include('scs::materials.script')
@endsection

@section('addCustomStyles')
<style>
    .dropdown-menu > li > a {
        padding: 8px 20px;
        display: flex;
        align-items: center;
    }

    .dropdown-menu > li > a i {
        margin-right: 10px;
        font-size: 14px;
    }

    .dropdown-menu > li > a:hover {
        background-color: #f5f5f5;
    }

    .dropdown-menu .divider {
        margin: 5px 0;
    }

    .dropdown .btn-primary {
        background-color: #2196F3;
        border-color: #1E88E5;
    }

    .dropdown .btn-primary:hover, .dropdown .btn-primary:focus {
        background-color: #1E88E5;
        border-color: #1976D2;
    }

    .dropdown-menu {
        min-width: 180px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        border-radius: 3px;
        border: none;
    }

    .tbl_options_div.hidden {
        display: none;
    }
    .tbl_options_wrapper {
        position: relative;
        display: inline-block;
    }
    .tbl_options_div {
        position: absolute;
        z-index: 1000;
        background: #fff;
        border: 1px solid #ddd;
        padding: 5px;
        border-radius: 4px;
    }
    .btn-xsm {
        width: 30px;
        height: 30px;
        padding: 0;
        font-size: 14px;
    }
    .btn-square {
        border-radius: 0;
    }
</style>
@endsection
