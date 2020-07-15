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
                            <form action="{{url('/kitcheninventory')}}/Items/{{$storeItem->id}}" method="post">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">إسم الصنف - عربى</label>
                                        <input name="item_description_ar" id="item_description_ar" type="text" class="form-control input-sm" value="{{ $storeItem->item_description_ar }}" required>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">وحدة التخزين الرئيسية</label>
                                        <select name="item_primary_unit_id" id="item_primary_unit_id" class="select2 form-control" >
                                            @forelse($itemUnits as $itemUnit)
                                                <option value="{{$itemUnit->id}}" @if($itemUnit->id == $storeItem->item_primary_unit_id) selected @endif>{{$itemUnit->item_unit_ar }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">الكمية الدنيا للوحدة الفرعية</label>
                                        <input name="minimum_quantity" id="minimum_quantity" type="number" step="1" class="form-control input-sm" value="{{ $storeItem->minimum_quantity }}" >
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">إسم الصنف - إنجليزى</label>
                                        <input name="item_description_en" id="item_description_en" type="text" class="form-control input-sm" value="{{ $storeItem->item_description_en }}" required>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">وحدة التخزين الفرعية</label>
                                        <select name="item_secondary_unit_id" id="item_secondary_unit_id" class="select2 form-control" >
                                            @forelse($itemUnits as $itemUnit)
                                                <option value="{{$itemUnit->id}}" @if($itemUnit->id == $storeItem->item_secondary_unit_id) selected @endif>{{$itemUnit->item_unit_ar }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">الكمية القصوى للوحدة الفرعية</label>
                                        <input name="maximum_quantity" id="maximum_quantity" type="number" step="1" class="form-control input-sm" value="{{ $storeItem->maximum_quantity }}" >
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">الفا كود</label>
                                        <input name="alpha_code" id="alpha_code" type="text" step="1" class="form-control input-sm" value="{{ $storeItem->alpha_code }}" >
                                    </div>
                                    <div class="form-group pt-30 col-md-2">
                                        <button type="submit" class="btn btn-primary btn-icon-anim">إضافة</button>
                                        <a href="{{url('/kitcheninventory')}}/Items" class="btn btn-default ml-10 btn-icon-anim">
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
