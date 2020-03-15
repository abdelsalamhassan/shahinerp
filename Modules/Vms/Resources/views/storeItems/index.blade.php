@extends('layouts.main')

@section('pageContent')
    <!-- Form Row  -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{__('vms::vehicle.add_material_type')}}</h6>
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
                            <form action="/vms/StoreItems" method="post">
                                @csrf
                                <div class="row">
                                    <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left"> {{__('vms::vehicle.material_type')}}</label>
                                        <select name="item_type_id" id="item_type_id" class="select2 form-control" >
                                            @forelse($itemTypes as $itemType)
                                                <option value="{{$itemType->id}}" @if($itemType->id == old('item_type_id')) selected @endif>{{$itemType->item_type_ar }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left"> {{__('vms::vehicle.trade_mark')}}</label>
                                        <select name="item_trademark_id" id="item_trademark_id" class="select2 form-control" >
                                            @forelse($itemTrademarks as $itemTrademark)
                                                <option value="{{$itemTrademark->id}}" @if($itemTrademark->id == old('item_trademark_id')) selected @endif>{{$itemTrademark->item_trademark_ar }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.material_specifications')}} </label>
                                        <input name="item_specifications" id="item_specifications" type="text" class="form-control input-sm" value="{{ old('item_specifications') }}" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.material_description')}}</label>
                                        <input name="item_desc" id="item_desc" type="text" class="form-control input-sm" value="{{ old('item_desc') }}" readonly required >
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.material_storage_unit')}}</label>
                                        <select name="item_unit_id" name="item_unit_id" class="select2 form-control" >
                                            @forelse($itemUnits as $itemUnit)
                                                <option value="{{$itemUnit->id}}" @if($itemUnit->id == old('item_unit_id')) selected @endif>{{$itemUnit->item_unit_ar }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.maximum_quantity')}}</label>
                                        <input name="maximum_quantity" type="number" step="1" class="form-control input-sm" value="{{ old('maximum_quantity') }}" >
                                    </div>
                                    <div class="form-group pt-30 col-md-2">
                                        <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add')}}</button>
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
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.material_units')}}</h6>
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
                                            <th>{{__('vms::vehicle.material_classification')}} </th>
                                            {{--<th>نوع المادة</th>
                                            <th>العلامة التجارية</th>
                                            <th>مواصفات المادة</th>--}}
                                            <th>{{__('vms::vehicle.material_description')}}</th>
                                            <th>{{__('vms::vehicle.material_storage_unit')}}</th>
                                            <th>{{__('vms::vehicle.maximum_quantity')}} </th>
                                            <th>{{__('vms::vehicle.total_amount')}} </th>
                                            <th>{{__('vms::vehicle.free_amount')}} </th>
                                            <th>{{__('vms::vehicle.assigned_amount')}} </th>
                                            <th>{{__('vms::vehicle.added_by')}} </th>
                                            <th>{{__('vms::vehicle.added_date')}} </th>
                                            <th>{{__('vms::vehicle.options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($storeItems as $storeItem)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$storeItem->itemType->itemClassification->item_classification_ar}}</td>
                                            {{--<td>{{$storeItem->itemType->item_type_ar}}</td>
                                            <td>{{$storeItem->itemTrademark->item_trademark_ar}}</td>
                                            <td>{{$storeItem->item_specifications}}</td>--}}
                                            <td>{{$storeItem->item_description_ar}}</td>
                                            <td>{{$storeItem->itemUnit->item_unit_ar}}</td>
                                            <td>@if(!is_null($storeItem->maximum_quantity)){{$storeItem->maximum_quantity}}@else{{'--'}}@endif</td>
                                            <td>{{$storeItem->itemTotalQuantity()}}</td>
                                            <td>{{$storeItem->itemFreeQuantity()}}</td>
                                            <td>{{$storeItem->itemReservedQuantity()}}</td>
                                            <td>{{$storeItem->user->name}}</td>
                                            <td>{{$storeItem->created_at}}</td>
                                            <td>
                                                <a href="/vms/StoreItemQuantities/{{$storeItem->id}}/newEntry" target="_blank" title="إدخال كمية للمستودع">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                </a>
                                                <a href="/vms/StoreItems/{{$storeItem->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vClassification" method="post" action="/vms/StoreItems/{{$storeItem->id}}">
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
            $('select#item_type_id,select#item_trademark_id,input#item_specifications').change(function(){
                var type        = $('select#item_type_id option:selected').text();
                var trademark   = $('select#item_trademark_id option:selected').text();
                var specs       = $.trim($('input#item_specifications').val());

                var desc = [type,trademark,specs].join(' ');
                $('input#item_desc').val(desc);
            });
            $('button.frm_del_vClassification_submit').click(function(){
                var clickedButton = $(this);
                swal({
                    title: '{{__('vms::vehicle.delete_query')}}',
                    text: '{{__('vms::vehicle.delete_body')}}',
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: '{{__('vms::vehicle.delete_element')}}',
                    cancelButtonText: '{{__('vms::vehicle.cancel')}}',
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
