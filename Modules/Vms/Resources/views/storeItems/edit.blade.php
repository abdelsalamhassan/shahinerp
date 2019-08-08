@extends('layouts.main')

@section('pageContent')
    <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">تعديل نوع مواد</h6>
                    </div>
                    <div class="pull-right">
                        <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div  id="collapse_1" class="panel-wrapper collapse in">
                    <div  class="panel-body">
                        <div class="form-wrap">
                            <form action="/vms/StoreItems/{{$storeItem->id}}" method="post">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">نوع المادة</label>
                                        <select name="item_type_id" id="item_type_id" class="select2 form-control" >
                                            @forelse($itemTypes as $itemType)
                                                <option value="{{$itemType->id}}" @if($itemType->id == $storeItem->item_type_id)) selected @endif>{{$itemType->item_type_ar }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">العلامة التجارية</label>
                                        <select name="item_trademark_id" id="item_trademark_id" class="select2 form-control" >
                                            @forelse($itemTrademarks as $itemTrademark)
                                                <option value="{{$itemTrademark->id}}" @if($itemTrademark->id == $storeItem->item_trademark_id) selected @endif>{{$itemTrademark->item_trademark_ar }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">مواصفات المادة</label>
                                        <input name="item_specifications" id="item_specifications" type="text" class="form-control input-sm" value="{{ $storeItem->item_specifications }}" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">وصف المادة</label>
                                        <input name="item_desc" id="item_desc" type="text" class="form-control input-sm" value="@if(app()->getLocale() == 'en') {{ $storeItem->item_description_en }} @else {{ $storeItem->item_description_ar }} @endif" readonly required >
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">وحدة تخزين المادة</label>
                                        <select name="item_unit_id" name="item_unit_id" class="select2 form-control" >
                                            @forelse($itemUnits as $itemUnit)
                                                <option value="{{$itemUnit->id}}" @if($itemUnit->id == $storeItem->item_unit_id) selected @endif>{{$itemUnit->item_unit_ar }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">أكبر كمية</label>
                                        <input name="maximum_quantity" type="number" step="1" class="form-control input-sm" value="{{ $storeItem->maximum_quantity }}" >
                                    </div>
                                    <div class="form-group pt-30 col-md-2">
                                        <button type="submit" class="btn btn-primary btn-icon-anim">حفظ</button>
                                        <a href="/vms/StoreItems" class="btn btn-default ml-10 btn-icon-anim">
                                            إلغاء
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->
@endsection

@section('addScripts')
    <script>
        $(document).ready(function(){
            $('select#item_type_id,select#item_trademark_id,input#item_specifications').change(function(){
                var type        = $('select#item_type_id option:selected').text();
                var trademark   = $('select#item_trademark_id option:selected').text();
                var specs       = $.trim($('input#item_specifications').val());

                var desc = [type,trademark,specs].join(' ');
                $('input#item_desc').val(desc);
            });
            $('select').trigger('change');
        });
    </script>
@endsection
