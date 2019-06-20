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
                        <h6 class="panel-title txt-dark">إدخال كمية مواد للمستودع</h6>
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
                            <form action="/vms/StoreItemEntries" method="post">
                                @csrf
                                <div class="row">
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">إسم الصنف</label>
                                        <select name="store_item_id" name="store_item_id" class="select2 form-control" >
                                            @forelse($storeItems as $storeItem)
                                                <option value="{{$storeItem->id}}" @if($storeItem->id == old('store_item_id')) selected @endif>
                                                    {{ $storeItem->itemType->item_type_ar }} -
                                                    {{ $storeItem->itemTrademark->item_trademark_ar }} -
                                                    {{ $storeItem->item_specifications }}
                                                    ({{ $storeItem->itemUnit->item_unit_ar }})
                                                </option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">جهة الشراء</label>
                                        <select name="purchase_requester_id" name="purchase_requester_id" class="select2optional form-control" >
                                            @forelse($requesters as $requester)
                                                <option value="{{$requester->id}}" @if($requester->id == old('purchase_requester_id')) selected @endif>{{$requester->requester_name_ar }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">رقم طلب الشراء</label>
                                        <select name="purchase_request_id" name="purchase_request_id" class="select2optional form-control" >
                                            @forelse($requests as $request)
                                                <option value="{{$request->id}}" @if($request->id == old('purchase_request_id')) selected @endif>{{$request->purchase_request_code }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">رقم فاتورة الشراء</label>
                                        <select name="purchase_invoice_id" name="purchase_invoice_id" class="select2optional form-control" >
                                            @forelse($invoices as $invoice)
                                                <option value="{{$invoice->id}}" @if($invoice->id == old('purchase_invoice_id')) selected @endif>{{$invoice->purchase_invoice_number }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">إسم المورد</label>
                                        <select name="supplier_id" name="supplier_id" class="select2optional form-control" >
                                            @forelse($suppliers as $supplier)
                                                <option value="{{$supplier->id}}" @if($supplier->id == old('supplier_id')) selected @endif>{{$supplier->supplier_name_ar }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    {{--
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">مواصفات المادة</label>
                                        <input name="item_specifications" type="text" class="form-control input-sm" value="{{ old('item_specifications') }}" required>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">الكمية القصوى</label>
                                        <input name="maximum_quantity" type="number" step="1" class="form-control input-sm" value="{{ old('maximum_quantity') }}" >
                                    </div>--}}
                                </div>
                                <div class="form-group pt-30 col-md-2">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">إضافة</button>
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
                        <h6 class="panel-title txt-dark">وحدات المواد</h6>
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
                                            <th>تصنيف المادة</th>
                                            <th>نوع المادة</th>
                                            <th>العلامة التجارية</th>
                                            <th>مواصفات المادة</th>
                                            <th>وحدة التخزين</th>
                                            <th>الكمية القصوى</th>
                                            <th>الكمية الحرة</th>
                                            <th>الكمية المخصصة</th>
                                            <th>أضيف بواسطة</th>
                                            <th>أضيف بتاريخ</th>
                                            <th>الخيارات</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    {{--@forelse($storeItems as $storeItem)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$storeItem->itemType->itemClassification->item_classification_ar}}</td>
                                            <td>{{$storeItem->itemType->item_type_ar}}</td>
                                            <td>{{$storeItem->itemTrademark->item_trademark_ar}}</td>
                                            <td>{{$storeItem->item_specifications}}</td>
                                            <td>{{$storeItem->itemUnit->item_unit_ar}}</td>
                                            <td>{{$storeItem->maximum_quantity}}</td>
                                            <td>{{$storeItem->itemFreeQuantity()}}</td>
                                            <td>{{$storeItem->itemReservedQuantity()}}</td>
                                            <td>{{$storeItem->user->name}}</td>
                                            <td>{{$storeItem->created_at}}</td>
                                            <td>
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
                                    @endforelse--}}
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


@section('addCustomScripts')
    <script src="{{Module::asset('Vms:js/vehicle.js')}}"></script>
@endsection
@section('addScripts')
    <script>
        $(document).ready(function(){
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
        });
    </script>
@endsection
