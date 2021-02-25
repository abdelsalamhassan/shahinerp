@extends('layouts.main')
@section('pageContent')

    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">Add Service Invoice Item</h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1"
                       aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix"></div>
            </div>
            <div id="collapse_1" class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="form-wrap">

                        <form action="{{url('/maintenance')}}/services/addServiceInvoice/{{$invoice->id}}" method="POST"
                              enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <div class="form-group ">
                                <label for="service_invoice_number">Service Invoice Number</label>
                                <input type="text" name="service_invoice_number" class="form-control input-sm"
                                       value="{{$invoice->service_invoice_number}}" disabled>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="item_name_ar">Item name Arabic</label>
                                    <input type="text" name="item_name_ar" class="form-control input-sm"
                                           value="{{old('item_name_ar')}}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="item_name_en">Item Name English</label>
                                    <input type="text" name="item_name_en" class="form-control input-sm"
                                           value="{{old('item_name_en')}}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="item_quantity">Item Quantity</label>
                                    <input type="text" name="item_quantity" class="form-control input-sm"
                                           value="{{old('item_quantity')}}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="item_price">Item Price</label>
                                    <input type="number" name="item_price" class="form-control input-sm"
                                           value="{{old('item_price')}}">
                                </div>

                                {{--<div class="row">--}}
                                {{--<div class="form-group col-md-6">--}}
                                {{--<label class="control-label mb-10 text-left">{{__('maintenance::maintenance.primary_unit')}}</label>--}}
                                {{--<select name="" id="" class="select2"--}}
                                {{--style="direction: ltr">--}}
                                {{--<option value=""></option>--}}
                                {{--@forelse($units as $unit)--}}
                                {{--<option value="{{$unit->id}}"--}}
                                {{--@if($unit->id == old('unit_id')) selected @endif>{{$unit->itemPrimaryUnit->item_unit_en}}</option>--}}
                                {{--@empty--}}
                                {{--@endforelse--}}
                                {{--</select>--}}
                                {{--</div>--}}
                                {{--<div class="form-group col-md-6">--}}
                                {{--<label class="control-label mb-10 text-left">{{__('maintenance::maintenance.secondary_unit')}}</label>--}}
                                {{--<select name="" id="" class="select2"--}}
                                {{--style="direction: ltr">--}}
                                {{--<option value=""></option>--}}
                                {{--@forelse($units as $unit)--}}
                                {{--<option value="{{$unit->id}}"--}}
                                {{--@if($unit->id == old('unit_id')) selected @endif>{{$unit->itemSecondaryUnit->item_unit_en}}</option>--}}
                                {{--@empty--}}
                                {{--@endforelse--}}
                                {{--</select>--}}
                                {{--</div>--}}
                                {{--</div>--}}


                                <div class="form-group pt-30 col-md-2">
                                    <button type="submit"
                                            class="glyphicon glyphicon-plus btn btn-primary submit_button"> {{__('maintenance::maintenance.add')}}</button>
                                </div>
                            </div>
                        </form>

                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark"> Maintenance Services Invoice Item</h6>
                </div>
                <div class="clearfix"></div>
            </div><br>
            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table id="datable_1" class="table table-condensed   txt-center" >
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                    <th>Invoice Number</th>
                                    <th> Service Invoice Date</th>
                                    <th> Item name Arabic </th>
                                    <th> Item name English </th>

                                    <th>Item Quantity </th>
                                    <th> Item Price </th>
                                    <th>{{__('maintenance::maintenance.options')}}</th>
                                </tr>
                                </thead>

                                <tbody>
                                @forelse($invoice_items as $item)
                                    {{--<tr>--}}
                                        {{--<td>{{$loop->iteration}}</td>--}}
                                        {{--<td>{{$item->}}</td>--}}
                                        {{--<td>{{$item->}}</td>--}}
                                        {{--<td>{{$item->}}</td>--}}
                                        {{--<td>--}}
                                            {{--<a href="{{url('/maintenance')}}/services/{{$invoice->id}}/editServiceInvoice">--}}
                                                {{--<button class="btn btn-success btn-icon-anim btn-square btn-xsm">--}}
                                                    {{--<i class="fa fa-pencil"></i>--}}
                                                {{--</button>--}}
                                            {{--</a>--}}
                                            {{--<a href="{{url('/maintenance')}}/services/addServiceInvoiceItem/{{$invoice->id}}">--}}
                                                {{--<button class="btn btn-info btn-icon-anim btn-square btn-xsm ">--}}
                                                    {{--<i class="fa fa-folder-open-o"></i>--}}
                                                {{--</button>--}}
                                            {{--</a>--}}

                                            {{--<form class="inline-block frm_del_vClassification"--}}
                                                  {{--action="{{url('/maintenance')}}/services/{{$service->id}}/{{$invoice->id}}"--}}
                                                  {{--method="POST">--}}
                                                {{--@csrf--}}
                                                {{--@method('DELETE')--}}
                                                {{--<button type="button"--}}
                                                        {{--class="btn btn-danger btn-icon-anim btn-square btn-xsm result">--}}
                                                    {{--<i class="fa fa-trash"></i>--}}
                                                {{--</button>--}}
                                            {{--</form>--}}
                                        {{--</td>--}}
                                    {{--</tr>--}}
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

@endsection

@section('addCustomScripts')
    <script>
        $(document).ready(function(){
            $('button.result').click(function(){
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
        });
    </script>
@endsection

