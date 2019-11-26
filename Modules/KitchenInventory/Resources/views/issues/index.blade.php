@extends('layouts.main')
@section('pageContent')

    <!-- DataTable Row -->
    @if(!$storeIssues->is_saved)
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">كميات المواد بالمطبخ</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="pills-struct">
                            <ul role="tablist" class="nav nav-pills nav-pills-rounded" id="store_quantities_tab_menu">
                                <li class="active" role="presentation">
                                    <a aria-expanded="true" data-toggle="tab"
                                       role="tab" id="free_quantities_tab_lnk"
                                       href="#free_quantities_table_tab">مواد المطبخ </a>
                                </li>
                            </ul>
                            <div class="tab-content" id="store_quantities_tab">
                                <div id="free_quantities_table_tab" class="tab-pane fade active in" role="tabpanel">
                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table class="table table-condensed table-hover table-bordered display txt-center datatables">
                                                <thead class="bg-primary txt-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>إسم الصنف</th>
                                                    <th> الكمية بالوحدة الفرعية</th>
                                                    <th> الوحدة الفرعية</th>
                                                    <th> السعر </th>
                                                    <th> الاخراج</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @forelse($items as $item)
                                                    <tr>
                                                        <td>{{$loop->iteration}}</td>
                                                        <td> {{ $item->item_description_ar }}</td>
                                                        <td>{{ $item->secondary_quantity}}</td>
                                                        <td>{{ $item->itemSecondaryUnit->item_unit_ar}}</td>
                                                        <td>{{ $item->price}}</td>
                                                        <td>
                                                            @if( $item->secondary_quantity)
                                                                <form onsubmit="return false" class="inline-block">
                                                                    <input type="hidden" class="hid_store_item_id"
                                                                           value="{{ $item->id }}">
                                                                    <input type="hidden" class="hid_free_qty"
                                                                           value="{{$item->secondary_quantity}}">
                                                                    <button class="btn btn-danger btn-icon-anim btn-square btn-xsm btn_issue_free_qty">
                                                                        <i class="fa fa-minus"></i>
                                                                    </button>
                                                                </form>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @empty
                                                @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /DataTable Row -->
    @endif


    <!-- Issue Table -->

    @include('kitcheninventory::issues.issues_table')

    <!-- /Issue Table -->


    <!-- Issue Free Material Modal -->
    <div id="modal_issue_free_qty" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">صرف مواد من المطبخ</h5>
                </div>
                <div class="modal-body">
                    <div class="form-wrap">
                        <form action="/kitcheninventory/StoreItemIssues/IssueFreeMaterial/{{$storeIssues->id}}" method="post"
                              enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">إسم الصنف</label>
                                    <select name="store_item_id" id="store_item_id" class="select2 form-control">
                                        @forelse($items as $item)
                                            <option value="{{$item->id}}" @if($item->id == old('id')) selected @endif>
                                                {{ $item->item_description_ar }}
                                                - {{ $item->itemSecondaryUnit->item_unit_ar }}
                                            </option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">الكمية المطلوبة</label>
                                    <input name="quantity" id="quantity" type="number" min="1"
                                           class="form-control input-sm"
                                           value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif">
                                </div>

                            </div>

                            <div class="form-group pt-30 col-md-2">
                                <button type="submit" class="btn btn-primary btn-icon-anim">إضافة</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>




@endsection

@section('addCustomScripts')

    @include('kitcheninventory::issues.script')
@endsection
