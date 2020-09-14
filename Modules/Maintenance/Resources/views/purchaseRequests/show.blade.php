@extends('layouts.main')

@section('addStyles')
    <link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>
@endsection

@section('pageContent')
    @if(!$maintenancePurchaseRequest->is_saved)
    <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark"> {{__('maintenance::maintenance.add_purchase_item')}}</h6>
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
                        <div  class="pills-struct">
                            <ul role="tablist" class="nav nav-pills nav-pills-rounded">
                                <li @if(!old('service_description')) class="active" @endif role="presentation"><a aria-expanded="true"  data-toggle="tab" role="tab" id="tab_add_request_item_lnk" href="#tab_add_request_item">{{__('maintenance::maintenance.add_items')}} </a></li>
                            </ul>
                            <div class="tab-content">
                                <div id="tab_add_request_item" class="tab-pane fade @if(!old('service_description')) active in @endif" role="tabpanel">
                                    <div class="form-wrap">
                                        <form action="{{url('/maintenance')}}/purchase_requests/{{$maintenancePurchaseRequest->id}}/addItem" method="post">
                                            @csrf
                                            <div class="form-body">
                                                 <div class="row">
                                                    <div class="form-group col-md-6">
                                                        <label class="control-label mb-10 text-left">  {{__('maintenance::maintenance.request_type')}} </label>
                                                        <select name="PRType" id="PRType" class="select2 form-control" required>
                                                        <option value=""> {{__('maintenance::maintenance.ChooseRequestFor')}} </option>
                                                        <option value="stock"> {{__('maintenance::maintenance.stock')}} </option>
                                                        <option value="maintenancejobOrder"> {{__('maintenance::maintenance.JobOrder')}}</option>
                                                        <option value="maintenanceRequest"> {{__('maintenance::maintenance.MaintenanceRequest')}}</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-6" id="TypeSelect"> </div>
                                            </div>
                                                <div class="row">
                                                    <div class="form-group col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.item_name')}}</label>
                                                        <select name="store_item_id" id="store_item_id" required class="select2" style="direction: ltr">
                                                            <option></option>
                                                            @forelse($storeItems as $storeItem)
                                                                <option value="{{$storeItem->id}}" @if($storeItem->id == old('store_item_id')) selected @endif>
                                                                    {{ $storeItem->item_description }} - {{ $storeItem->item_name_ar }}
                                                                </option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left"> {{__('maintenance::maintenance.unit')}}</label>
                                                        <select name="units" id="units" required class="select2" style="direction: ltr" disabled>

                                                        </select>
                                                    </div>

                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.quantity')}} </label>
                                                        <input name="quantity" id="quantity" type="number" min="1" onkeypress="return (event.charCode == 8 || event.charCode == 0 || event.charCode == 13) ? null : event.charCode >= 48 && event.charCode <= 57" max="" class="form-control input-sm" value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif" >
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">  {{__('maintenance::maintenance.stock_quantity')}}</label>
                                                        <input name="stock_quantity" id="stock_quantity" type="text" readonly class="form-control input-sm">
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-md-6">
                                                        <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.notes')}}</label>
                                                        <textarea name="item_notes" id="item_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group mb-0">
                                                <button type="submit" class="btn btn-primary btn-icon btn-icon-anim">
                                                    <span> {{__('maintenance::maintenance.add_purchase_item')}}</span>
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->
    @endif

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.PRItems')}}: {{$maintenancePurchaseRequest->request_number}}</h6>
                    </div>
                    <div class="pull-right">
                            <a href="{{url('/maintenance')}}/purchase_requests/{{$maintenancePurchaseRequest->id}}/print" title="{{__('maintenance::maintenance.print')}}" target="_blank">
                            <i class="fa fa-print fa-2x"></i>
                        </a>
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
                                        <th>{{__('maintenance::maintenance.item')}}</th>
                                        <th>{{__('maintenance::maintenance.photo')}}</th>
                                        <th>{{__('maintenance::maintenance.quantity')}}</th>
                                        <th>{{__('maintenance::maintenance.stock_quantity')}}</th>
                                        <th>{{__('maintenance::maintenance.type')}}</th>
                                        <th>{{__('maintenance::maintenance.added_by')}}</th>
                                        <th>{{__('maintenance::maintenance.added_at')}} </th>
                                        <th>{{__('maintenance::maintenance.notes')}}</th>
                                        <th>{{__('maintenance::maintenance.options')}}</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($maintenancePurchaseRequest->items as $item)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{ $item->maintenanceItem->item_name_en}}</td>
                                            <td>
                                                <div class="col-md-6 offset-md-3 book-desc">
                                                    <div class="card" style="transform: scale(1.2);">
                                                        <img class="card-img-top" src="{{ url(Storage::url($item->MaintenanceItem->item_image)) }}" class="img-thumbnail" style="width: 80px;hight:80px;">
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>{{ $item->stock_quantity }}</td>
                                            <td>{{ $item->type }}</td>
                                            <td>{{ $item->user->name }}</td>
                                            <td>{{ $item->created_at }}</td>
                                            <td>{{ $item->item_notes }}</td>

                                            <td>
                                                @if( !($maintenancePurchaseRequest->is_saved))
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/maintenance')}}/PurchaseRequestItem/{{ @$item->id }}">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                                @else
                                                    {{'--'}}
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                    @endforelse

                                    </tbody>
                                </table>
                            </div>
                        </div>


                    @forelse($itemGrouped as $key=>$items)
                        <div class="table-wrap mt-40">
                            <div class="table-responsive">
                                <table class="table table-condensed table-hover table-bordered display txt-center">
                                    <thead>
                                        <tr>
                                    <th class="second_head_table" colspan="6" style="text-align:center;border-left:2px solid #ccc;" >
                                      <b>{{$key}}</b>

                                    </th>
                                        </tr>
                                </thead>
                                <thead>
                                    <tr>
                                        <th>Supplier</th>
                                        {{--<th>Item</th>--}}
                                        <th>Primary Price</th>
                                        <th>Secondary Price</th>
                                        <th>Total Price</th>
                                        <th>Invoice Date</th>
                                    </tr>
                                    </thead>
                                    @forelse($items as $item)
                                    <tbody>
                                    <tr>
                                        <td>{{$item->supplierName}}</td>
                                        {{--<td>{{$item->itemName}}</td>--}}
                                        <td>{{$item->primaryPrice}}</td>
                                        <td>{{$item->secondaryPrice}}</td>
                                        <td>{{$item->totalPrice}}</td>
                                        <td>{{$item->invoiceDate}}</td>
                                    </tr>
                                    </tbody>
                                    @empty
                                    @endforelse
                                </table>
                            </div>
                        </div>
                    @empty
                    @endforelse


                        <hr class="light-grey-hr" />
                        <div class="row">
                            <div class="col-sm-4">
                            </div>
                            @if($maintenancePurchaseRequest->is_approved && !$maintenancePurchaseRequest->is_closed)
                            <div class="col-sm-4 text-center">
                                <form class="inline-block" style="width: 75%;" method="post" action="{{url('/maintenance')}}/closePR/{{$maintenancePurchaseRequest->id}}">
                                    @csrf
                                    @method('put')
                                        <div class="form-group inline-block">
                                            <button type="button" id="closePR" class="btn btn-primary btn-sm btn-icon btn-icon-anim inline-block">
                                                <span>{{__('maintenance::maintenance.closePR')}}</span>
                                                <i class="fa  fa-lock"></i>
                                            </button>
                                        </div>
                                </form>
                            </div>

                            @else
                            <div class="col-sm-4 text-center">
                                @if((!$maintenancePurchaseRequest->is_saved) || ($maintenancePurchaseRequest->is_saved && $maintenancePurchaseRequest->is_purchases_approved===null))
                                    <form class="inline-block" style="width: 75%;" method="post" action="{{url('/maintenance')}}/purchase_requests/{{$maintenancePurchaseRequest->id}}/@if(!$maintenancePurchaseRequest->is_saved){{'save'}}@elseif($maintenancePurchaseRequest->is_saved && $maintenancePurchaseRequest->is_purchases_approved===null){{'approve'}}@endif">
                                        @csrf
                                @endif
                                        <div class="form-group">
                                            <textarea name="request_notes" class="form-control" rows="5" style="resize: none;" placeholder="الملاحظات..." @if($maintenancePurchaseRequest->is_saved){{'disabled'}}@endif>{{$maintenancePurchaseRequest->request_notes}}</textarea>
                                        </div>

                                        @if(!$maintenancePurchaseRequest->is_saved)
                                            <div class="form-group inline-block">
                                                <button type="submit" class="btn btn-success btn-icon btn-icon-anim">
                                                    <span>{{__('maintenance::maintenance.save')}}</span>
                                                    <i class="fa fa-save"></i>
                                                </button>
                                            </div>
                                        @endif
                                        @if(
                                            $maintenancePurchaseRequest->is_saved
                                            && (
                                               (($maintenancePurchaseRequest->is_stores_approved === null)    && Auth::user()->hasPermission('Stores Approval','Update'))||
                                               (($maintenancePurchaseRequest->is_stores_approved       && $maintenancePurchaseRequest->is_purchases_approved === null)        && Auth::user()->hasPermission('Purchases Approval','Update'))
                                            //    (($maintenancePurchaseRequest->is_purchases_approved    && $maintenancePurchaseRequest->is_finance_approved === null           && Auth::user()->hasPermission('Finance Approval','Update')))||
                                            //    (($maintenancePurchaseRequest->is_finance_approved      && $maintenancePurchaseRequest->is_cfo_approved === null               && Auth::user()->hasPermission('CFO Approval','Update'))) ||
                                            //    (($maintenancePurchaseRequest->is_cfo_approved          && $maintenancePurchaseRequest->is_approved === null)                  && Auth::user()->hasPermission('Management Approval','Update'))
                                            )
                                        )
                                            <div class="form-group inline-block">
                                                <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.request_agree')}}</label>
                                                <div class="radio-list">
                                                    <div class="radio-inline pl-50">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="is_approved" id="rad_req_rej" value="0" checked>
                                                            <label for="rad_req_rej">{{__('maintenance::maintenance.no')}}</label>
                                                        </span>
                                                    </div>
                                                    <div class="radio-inline">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="is_approved" id="rad_req_app" value="1">
                                                            <label for="rad_req_app">{{__('maintenance::maintenance.yes')}}</label>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-primary btn-sm btn-icon btn-icon-anim">
                                                <span>حفظ</span>
                                                <i class="fa fa-bolt"></i>
                                            </button>
                                        @endif

                                        @if(!$maintenancePurchaseRequest->request_attachment)
                                            <div class="form-group inline-block">
                                                <button type="button" id="btn_purchase_attachment" class="btn btn-primary btn-sm btn-icon btn-icon-anim inline-block">
                                                    <span>إضافة المرفق</span>
                                                    <i class="fa fa-paperclip"></i>
                                                </button>
                                            </div>
                                        @endif

                                @if((!$maintenancePurchaseRequest->is_saved) || ($maintenancePurchaseRequest->is_saved && $maintenancePurchaseRequest->is_purchases_approved===null))
                                    </form>
                                @endif

                            </div>
                            @endif
                            <div class="col-sm-4">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /DataTable Row -->


    <!-- Vehicle Attachments Modal -->
    <div id="purchase_attachment_modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog bd-example-modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title"> {{__('maintenance::maintenance.attachment')}}</h5>
                </div>
                <div class="modal-body">
                    <form id="frm_add_vehicle_attachment" method="post" action="{{url('/maintenance')}}/purchase_requests/{{$maintenancePurchaseRequest->id}}/upload" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="attachment_notes" class="control-label mb-10">المرفق:</label>
                            <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('maintenance::maintenance.choose')}}</span> <span class="fileinput-exists btn-text">تغيير</span>
                                <input type="file" name="request_attachment" id="request_attachment" class="upload" required>
                            </span><a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> {{__('maintenance::maintenance.remove')}}</span></a>
                            </div>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-icon-anim">{{__('maintenance::maintenance.add')}}</button>
                        </div>
                    </form>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{__('maintenance::maintenance.close')}}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('addCustomScripts')
    {{----------------------  delete department ------------------------------------}}

    <script>
        $(document).ready(function(){


            $('button#btn_purchase_attachment').click(function () {
                $('div#purchase_attachment_modal').modal();
            })
            $('button.frm_del_vClassification_submit').click(function(){
                var clickedButton = $(this);
                swal({
                    title: "{{__('maintenance::maintenance.delete_element')}} ",
                    text: " {{__('maintenance::maintenance.remove_element')}}",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: " {{__('maintenance::maintenance.remove')}} ",
                    confirmButtonColor: "red",
                    cancelButtonText: "{{__('maintenance::maintenance.close')}}",
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        clickedButton.closest('form').submit();
                    }else{
                        return false;
                    }
                });
            });

            $('#closePR').click(function(){
                var clickedButton = $(this);
                swal({
                    title: "{{__('maintenance::maintenance.closePR')}} ",
                    text: " {{__('maintenance::maintenance.closeQuery')}}",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: " {{__('maintenance::maintenance.close')}} ",
                    confirmButtonColor: "orange",
                    cancelButtonText: "{{__('maintenance::maintenance.cancel')}}",
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        clickedButton.closest('form').submit();
                    }else{
                        return false;
                    }
                });
            });

            // Select PR Item Type
                $('#PRType').on('change',function(){

                    if($(this).val()=="maintenancejobOrder")
                    {
                        $('#TypeSelect').empty();
                        $('#TypeSelect').append(
                                                    '<label class="control-label mb-10 text-left">  {{__('maintenance::maintenance.JobNumber')}} </label>'+
                                                    '<select name="jobNumber" id="jobNumber" class="select2 form-control">'+
                                                    '<option value="">{{__('maintenance::maintenance.ChooseJobOrder')}}</option>'+
                                                    '@forelse($jobOrders as $job)'+
                                                    '<option value="{{$job->id}}">{{$job->job_order_number." ".$job->location->ar_name.' '.$job->location->en_name }}</option>'+
                                                    '@empty'+
                                                    '@endforelse'+
                                                    '</select>'
                                                )
                        $('#jobNumber').select2();
                    }
                    else if($(this).val()=="maintenanceRequest")
                    {
                        $('#TypeSelect').empty();
                        $('#TypeSelect').append(
                                                    '<label class="control-label mb-10 text-left">  {{__('maintenance::maintenance.RequestNumber')}} </label>'+
                                                    '<select name="requestNumber" id="requestNumber" class="select2 form-control">'+
                                                    '<option value="">{{__('maintenance::maintenance.ChooseMaintenanceRequests')}}</option>'+
                                                    '@forelse($maintenanceRequests as $request)'+
                                                    '<option value="{{$request->id}}">{{ $request->request_number }}</option>'+
                                                    '@empty'+
                                                    '@endforelse'+
                                                    '</select>'
                                                )
                        $('#requestNumber').select2();
                    }
                    else
                    {
                        $('#TypeSelect').empty();
                    }
                });
            // END Select  PR Item Type

            $(document).on('change', '#store_item_id', function () {
                var item = $('#store_item_id').val();
                $('#units').attr('disabled');
                $("#units").empty();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: sys_base_url+'/maintenance/item_details',
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        item: item,
                    },
                    success: function (response) {
                        $("#stock_quantity").val(response.secondary_quantity),
                        $("#units").removeAttr('disabled');
                        $('#units').append($("<option />").val(response.item_primary_unit.unit_name_en).text(response.item_primary_unit.unit_name_en)),
                        $('#units').append($("<option />").val(response.item_secondary_unit.unit_name_en).text(response.item_secondary_unit.unit_name_en)),
                        $("#units").select2()

                    },
                    error: function (){

                    }
                });
            });

            // $(document).on('change', '#store_item_id', function () {
            //         var item = $('#store_item_id').val();
            //         $.ajax({
            //             headers: {
            //                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            //             },
            //             url: sys_base_url+'/maintenance/purchase_requests/get_last_entry',
            //             dataType: 'json',
            //             type: 'POST',
            //             data: {
            //                 last_entries: item,
            //             },
            //             success: function (response) {
            //             },
            //             error: function (){
            //
            //             }
            //         });
            // });
        });
    </script>
@endsection

