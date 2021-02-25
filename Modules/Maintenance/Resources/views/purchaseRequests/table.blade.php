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

                    <div class="pills-struct">
                        <ul role="tablist" class="nav nav-pills nav-pills-rounded">
                            <li @if(!old('service_description')) class="active" @endif role="presentation"><a aria-expanded="true" data-toggle="tab" role="tab" id="tab_requerst_items" href="#tab_items">Items</a>
                            </li>
                            <li role="presentation" @if(old('service_description')) class="active" @endif><a data-toggle="tab" id="tab_request_service" role="tab" href="#tab_services" aria-expanded="false">Services</a></li>
                        </ul>

                        <div class="tab-content">

                            <div id="tab_items" class="tab-pane fade @if(!old('service_description')) active in @endif" role="tabpanel">
                                <div class="col-md-12">
                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table id="datable_1"
                                                   class="table table-condensed table-hover table-bordered display txt-center">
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
                                                                    <img class="card-img-top"
                                                                         src="{{ url(Storage::url($item->MaintenanceItem->item_image)) }}"
                                                                         class="img-thumbnail"
                                                                         style="width: 80px;hight:80px;">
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
                                                                <form class="inline-block frm_del_vClassification"
                                                                      method="post"
                                                                      action="{{url('/maintenance')}}/PurchaseRequestItem/{{ @$item->id }}">
                                                                    @csrf
                                                                    @method('delete')
                                                                    <button type="button"
                                                                            class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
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
                            </div>

                            <br><br>

                            <div id="tab_services" class="tab-pane fade @if(old('service_description')) active in @endif" role="tabpanel">
                                <div class="col-md-12">
                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table id="datable_1"
                                                   class="table table-condensed table-hover table-bordered display txt-center">
                                                <thead class="bg-primary txt-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Service Name</th>
                                                    <th>Service For</th>
                                                    <th>{{__('maintenance::maintenance.quantity')}}</th>
                                                    <th>{{__('maintenance::maintenance.type')}}</th>
                                                    <th>{{__('maintenance::maintenance.added_by')}}</th>
                                                    <th>{{__('maintenance::maintenance.added_at')}} </th>
                                                    <th>{{__('maintenance::maintenance.notes')}}</th>
                                                    <th>{{__('maintenance::maintenance.options')}}</th>
                                                </tr>
                                                </thead>

                                                <tbody>
                                                @forelse($maintenancePurchaseRequest->services as $service)
                                                    <tr>
                                                        <td>{{$loop->iteration}}</td>
                                                        <td>{{ $service->services->service_name }}</td>
                                                        <td>{{ @$service->machines->machine_name_en}}</td>
                                                        <td>{{ $service->quantity }}</td>
                                                        <td>{{ $service->type }}</td>
                                                        <td>{{ $service->user->name }}</td>
                                                        <td>{{ $service->created_at }}</td>
                                                        <td>{{ $service->service_notes }}</td>

                                                        <td>
                                                            @if( !($maintenancePurchaseRequest->is_saved))
                                                                <form class="inline-block frm_del_vClassification"
                                                                      method="post"
                                                                      action="{{url('/maintenance')}}/PurchaseRequestService/{{ @$service->id }}">
                                                                    @csrf
                                                                    @method('delete')
                                                                    <button type="button"
                                                                            class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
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
                                </div>
                               {{--@forelse($serviceGrouped as $key=>$services)--}}
                                    {{--<div class="table-wrap mt-40">--}}
                                        {{--<div class="table-responsive">--}}
                                            {{--<table class="table table-condensed table-hover table-bordered display txt-center">--}}
                                                {{--<thead>--}}
                                                {{--<tr>--}}
                                                    {{--<th class="second_head_table" colspan="6" style="text-align:center;border-left:2px solid #ccc;" >--}}
                                                        {{--<b>{{$key}}</b>--}}
                                                    {{--</th>--}}
                                                {{--</tr>--}}
                                                {{--</thead>--}}
                                                {{--<thead>--}}
                                                {{--<tr>--}}
                                                    {{--<th>Supplier</th>--}}
                                                    {{--<th>Primary Price</th>--}}
                                                    {{--<th>Secondary Price</th>--}}
                                                    {{--<th>Total Price</th>--}}
                                                    {{--<th>Invoice Date</th>--}}
                                                {{--</tr>--}}
                                                {{--</thead>--}}
                                                {{--@forelse($services as $service)--}}
                                                    {{--<tbody>--}}
                                                    {{--<tr>--}}
                                                        {{--<td>{{$service->supplierName}}</td>--}}
                                                        {{--<td>{{$service->serviceName}}</td>--}}
                                                        {{--<td>{{$service->primaryPrice}}</td>--}}
                                                        {{--<td>{{$service->secondaryPrice}}</td>--}}
                                                        {{--<td>{{$service->totalPrice}}</td>--}}
                                                        {{--<td>{{$service->invoiceDate}}</td>--}}
                                                    {{--</tr>--}}
                                                    {{--</tbody>--}}
                                                {{--@empty--}}
                                                {{--@endforelse--}}
                                            {{--</table>--}}
                                        {{--</div>--}}
                                    {{--</div>--}}
                                {{--@empty--}}
                                {{--@endforelse--}}
                            </div>
                        </div>
                    </div>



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