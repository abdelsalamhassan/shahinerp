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
                            <label for="categoryFilter" class=" control-label mr-2 {{ $lang == 'ar' ? 'ml-2 mr-0' : 'mr-2 ml-0' }}"></label>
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
                                        <th>Scrap</th>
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
        .tbl_options_wrapper {
            display: flex;
            gap: 5px;
            justify-content: center;
        }

        .btn-xsm {
            width: 30px;
            height: 30px;
            padding: 0;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .btn-square {
            border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.12);
        }

        .btn-xsm:hover {
            transform: translateY(-2px);
            box-shadow: 0 3px 5px rgba(0,0,0,0.2);
        }

        /* Remove unused popover styles */
    </style>
@endsection
