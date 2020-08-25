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

                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.add_item_type')}}</h6>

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
                            <form action="{{url('/vms')}}/StoreItems" method="post">
                                @csrf
                                <div class="row">
                                    <div class="form-group col-md-2">

                                        <label class="control-label mb-10 text-left">
                                            {{__('vms::vehicle.item_type')}}
                                            <i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;" title="Add Item Type" id="add_item_type_modal_btn"></i>
                                        </label>

                                        <select name="item_type_id" id="item_type_id" class="select2 form-control" >
                                            @forelse($itemTypes as $itemType)
                                                <option value="{{$itemType->id}}" @if($itemType->id == old('item_type_id')) selected @endif>{{$itemType->item_type_name }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    {{--<div class="form-group col-md-2">

                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.trade_mark')}}</label>

                                        <select name="item_trademark_id" id="item_trademark_id" class="select2 form-control" >
                                            @forelse($itemTrademarks as $itemTrademark)
                                                <option value="{{$itemTrademark->id}}" @if($itemTrademark->id == old('item_trademark_id')) selected @endif>{{$itemTrademark->trademark_name }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">

                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_descriptions')}}</label>

                                        <input name="item_specifications" id="item_specifications" type="text" class="form-control input-sm" value="{{ old('item_specifications') }}">
                                    </div>--}}
                                    <div class="form-group col-md-2">

                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_code')}}</label>

                                        <input name="item_code" id="item_code" type="text" class="form-control input-sm" value="{{ old('item_code') }}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-2">

                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_description')}}</label>
                                        <input name="item_desc" id="item_desc" type="text" class="form-control input-sm" value="{{ old('item_desc') }}" readonly required >
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_unit')}}</label>

                                        <select name="item_unit_id" name="item_unit_id" class="select2 form-control" >
                                            @forelse($itemUnits as $itemUnit)
                                                <option value="{{$itemUnit->id}}" @if($itemUnit->id == old('item_unit_id')) selected @endif>{{$itemUnit->item_unit_name }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">

                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.maxQuantity')}}</label>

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

                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.item_unit')}}</h6>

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

                                            <th>{{__('vms::vehicle.item_classification')}}</th>
                                            <th>{{__('vms::vehicle.item_code')}}</th>
                                            <th>{{__('vms::vehicle.item_type')}}</th>
                                            <th>{{__('vms::vehicle.part_number')}}</th>
                                            <th>{{__('vms::vehicle.trade_mark')}}</th>
                                            {{--<th>{{__('vms::vehicle.item_classification')}}</th>--}}
                                            <th>{{__('vms::vehicle.item_unit')}}</th>
                                            <th>{{__('vms::vehicle.maxQuant')}}</th>
                                            <th>{{__('vms::vehicle.allQuantity')}}</th>
                                            <th>{{__('vms::vehicle.freeQuantity')}}</th>
                                            <th>{{__('vms::vehicle.allocatedQuantity')}}</th>
                                            <th>{{__('vms::vehicle.added_by')}}</th>
                                            <th>{{__('vms::vehicle.added_date')}}</th>

                                            <th>{{__('vms::vehicle.options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($storeItems as $storeItem)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$storeItem->itemType->itemClassification->item_class_name}}</td>
                                            <td>{{$storeItem->item_code}}</td>
                                            <td>{{$storeItem->itemType->item_type_name}}</td>
                                            <td>{{$storeItem->item_specifications}}</td>
                                            <td>@if($storeItem->itemTrademark){{$storeItem->itemTrademark->trademark_name}}@endif</td>
                                            {{--<td>{{$storeItem->item_description }}</td>--}}
                                            <td>{{$storeItem->itemUnit->item_unit_name }}</td>
                                            <td>@if(!is_null($storeItem->maximum_quantity)){{$storeItem->maximum_quantity}}@else{{'--'}}@endif</td>
                                            <td>{{$storeItem->itemTotalQuantity()}}</td>
                                            <td>{{$storeItem->itemFreeQuantity()}}</td>
                                            <td>{{$storeItem->itemReservedQuantity()}}</td>
                                            <td>{{$storeItem->user->name}}</td>
                                            <td>{{$storeItem->created_at}}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/StoreItemQuantities/{{$storeItem->id}}/newEntry" target="_blank" title="{{__('vms::vehicle.add_quantity')}}">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                </a>
                                                <a href="{{url('/vms')}}/StoreItems/{{$storeItem->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/StoreItems/{{$storeItem->id}}">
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


    <!-- Issue Free Material Modal -->
    <div id="modal_add_item_type" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">{{__('vms::vehicle.item_classification')}}</h5>
                </div>
                <div class="modal-body">
                    <div class="form-wrap">
                        @include('vms::itemTypes.addForm')
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{__('vms::vehicle.close')}}</button>
                </div>
            </div>
        </div>
    </div>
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

            $('i#add_item_type_modal_btn').click(function () {
                $('div#modal_add_item_type').modal();
            });
        });
    </script>
@endsection
