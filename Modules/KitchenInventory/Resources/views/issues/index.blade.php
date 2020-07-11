@extends('layouts.main')
@section('pageContent')

    @if(!$storeIssues->is_saved)
        @include('kitcheninventory::issues.quantities')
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
                        <form action="{{url('/kitcheninventory')}}/StoreItemIssues/IssueFreeMaterial/{{$storeIssues->id}}" method="post"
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
                                    <input name="quantity" id="quantity" type="number" min="0.0001" step="0.0001"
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
