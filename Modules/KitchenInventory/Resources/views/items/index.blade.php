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
                        <h6 class="panel-title txt-dark">إضافة صنف جديد</h6>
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
                            <form action="{{url('/kitcheninventory')}}/Items" method="post">
                                @csrf
                                <div class="row">
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">إسم الصنف - عربى</label>
                                        <input name="item_description_ar" id="item_description_ar" type="text" class="form-control input-sm" value="{{ old('item_description_ar') }}" required>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">وحدة التخزين الرئيسية</label>
                                        <select name="item_primary_unit_id" id="item_primary_unit_id" class="select2 form-control" >
                                            @forelse($itemUnits as $itemUnit)
                                                <option value="{{$itemUnit->id}}" @if($itemUnit->id == old('item_primary_unit_id')) selected @endif>{{$itemUnit->item_unit_ar }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">الكمية الدنيا للوحدة الفرعية</label>
                                        <input name="minimum_quantity" id="minimum_quantity" type="number" step="1" class="form-control input-sm" value="{{ old('maximum_quantity') }}" >
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">إسم الصنف - إنجليزى</label>
                                        <input name="item_description_en" id="item_description_en" type="text" class="form-control input-sm" value="{{ old('item_description_en') }}" required>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">وحدة التخزين الفرعية</label>
                                        <select name="item_secondary_unit_id" id="item_secondary_unit_id" class="select2 form-control" >
                                            @forelse($itemUnits as $itemUnit)
                                                <option value="{{$itemUnit->id}}" @if($itemUnit->id == old('item_secondary_unit_id')) selected @endif>{{$itemUnit->item_unit_ar }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">الكمية القصوى للوحدة الفرعية</label>
                                        <input name="maximum_quantity" id="maximum_quantity" type="number" step="1" class="form-control input-sm" value="{{ old('maximum_quantity') }}" >
                                    </div>
                                     <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">ألفا كود</label>
                                        <input name="alpha_code" id="alpha_code" type="text" step="1" class="form-control input-sm" value="{{ old('alpha_code') }}" >
                                    </div>
                                    <div class="form-group pt-30 col-md-2">
                                        <button type="submit" class="btn btn-primary btn-icon-anim">إضافة</button>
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

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">أصناف المواد</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>وصف المادة عربى</th>
                                            <th>وصف المادة إنجليزى</th>
                                            <th>وحدة التخزين الرئيسية</th>
                                            <th>وحدة التخزين الفرعية</th>
                                            <th>أقصى كمية</th>
                                            <th>أدنى كمية</th>
                                            <th>أضيف بواسطة</th>
                                            <th>أضيف بتاريخ</th>
                                            <th>الخيارات</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($storeItems as $storeItem)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$storeItem->item_description_ar}}</td>
                                            <td>{{$storeItem->item_description_en}}</td>
                                            <td>{{$storeItem->itemPrimaryUnit->item_unit_ar}}</td>
                                            <td>{{$storeItem->itemSecondaryUnit->item_unit_ar}}</td>
                                            <td>{{$storeItem->maximum_quantity}}</td>
                                            <td>{{$storeItem->minimum_quantity}}</td>
                                            <td>{{$storeItem->user->name}}</td>
                                            <td>{{$storeItem->created_at}}</td>
                                            <td>
                                                {{--<a href="{{url('/vms')}}/StoreItemQuantities/{{$storeItem->id}}/newEntry" target="_blank" title="إدخال كمية للمستودع">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                </a>--}}
                                                <a href="{{url('/kitcheninventory')}}/Items/{{$storeItem->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/kitcheninventory')}}/Items/{{$storeItem->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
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
    <!-- /DataTable Row -->
@endsection

@section('addScripts')
    <script>
        $(document).ready(function(){
            $('select#item_primary_unit_id').change(function(){
                $('select#item_secondary_unit_id').val($('select#item_primary_unit_id').val()).trigger('change');
            });
            $('button.frm_del_vClassification_submit').click(function(){
                var clickedButton = $(this);
                swal({
                    title: "هل تريد حقا حذف العنصر ؟",
                    text: "سيتم حذف العنصر نهائيا من النظام",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "حذف العنصر",
                    cancelButtonText: "إلغاء",
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        clickedButton.closest('form').submit();
                    }else{
                        return false;
                    }
                });
            });
            $('select').trigger('change');
        });
    </script>
@endsection
