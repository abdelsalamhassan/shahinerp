
<!-- DataTable Row -->
<div class="row">

    <div class="col-sm-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.warehouse_outputs')}}</h6>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="panel-wrapper collapse in">

                <div id="collapse_1" class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="pills-struct " id="Tab">
                            <ul role="tablist" class="nav nav-pills nav-pills-rounded">
                                <li @if(!old('service_description')) class="active" @endif role="presentation"><a
                                            aria-expanded="true" data-toggle="tab" role="tab" id="materials_issue"
                                            href="#tab_materials_issues">مواد المستودع</a></li>
                                <li role="presentation" @if(old('service_description')) class="active" @endif><a
                                            data-toggle="tab" id="services_issue" role="tab"
                                            href="#tab_services_issues"
                                            aria-expanded="false">الخدمات</a></li>
                            </ul>
                            <div class="tab-content">
                                <div id="tab_materials_issues" class="tab-pane fade @if(!old('service_description')) active in @endif" role="tabpanel">
                                    <div class="panel-body">
                                        <div class="table-wrap">
                                            <div class="table-responsive">
                                                <table id="datable_1"
                                                       class="table table-condensed table-hover table-bordered display txt-center">
                                                    <thead class="bg-primary txt-light">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>{{__('maintenance::maintenance.alpha_code')}}</th>
                                                        <th>{{__('vms::vehicle.store_item_name')}}</th>
                                                        <th>{{__('vms::vehicle.quantity')}}</th>
                                                        @if($storeIssues->type == 'maintenanceDaily')
                                                            <th>{{__('maintenance::maintenance.received_by')}}</th>
                                                        @endif
                                                        <th>{{__('maintenance::maintenance.total_price')}} </th>
                                                        <th>{{__('maintenance::maintenance.order_paper_serial')}} </th>
                                                        @if(!$storeIssues->is_saved)
                                                            <th>{{__('vms::vehicle.options')}}</th>
                                                        @endif

                                                    </tr>
                                                    </thead>

                                                    <tbody>
                                                    @forelse($storeIssues->issues as $issue)
                                                        <tr>
                                                            <td>{{$loop->iteration}}</td>
                                                            <td>{{$issue->item->alpha_code }}</td>
                                                            <td>{{$issue->item->item_description }}</td>
                                                            <td>{{$issue->secondary_quantity }}--{{$issue->item->itemSecondaryUnit->unit_name_ar}}</td>
                                                            @if($storeIssues->type == 'maintenanceDaily')
                                                                <td>{{@$issue->receivedBy->employee_name}}</td>
                                                            @endif
                                                            <td>{{$issue->total_price}}</td>
                                                            <td>{{$issue->order_paper_serial }}</td>

                                                            @if(!$storeIssues->is_saved)
                                                                <td>
                                                                    <form class="inline-block frm_del_vClassification" method="post"
                                                                          action="{{url('/maintenance')}}/issueFreeMaterial/{{$issue->id}}">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="button"
                                                                                class="btn btn-danger btn-icon-anim btn-square btn-xsm IssueDeleteBtn">
                                                                            <i class="fa fa-trash"></i>
                                                                        </button>
                                                                    </form>
                                                                </td>
                                                            @endif
                                                        </tr>
                                                    @empty
                                                    @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="tab_services_issues" class="tab-pane fade @if(old('service_description')) active in @endif" role="tabpanel">
                                    <div class="panel-body">
                                        <div class="table-wrap">
                                            <div class="table-responsive">
                                                <table id="datable_1"
                                                       class="table table-condensed table-hover table-bordered display txt-center">
                                                    <thead class="bg-primary txt-light">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Service Name</th>
                                                        <th>Quantity</th>
                                                        {{--<th>{{__('vms::vehicle.quantity')}}</th>--}}
                                                        {{--@if($storeIssues->type == 'maintenanceDaily')--}}
                                                            {{--<th>{{__('maintenance::maintenance.received_by')}}</th>--}}
                                                        {{--@endif--}}
                                                        <th>{{__('maintenance::maintenance.total_price')}} </th>
                                                        <th>{{__('maintenance::maintenance.order_paper_serial')}} </th>
                                                        @if(!$storeIssues->is_saved)
                                                            <th>{{__('vms::vehicle.options')}}</th>
                                                        @endif

                                                    </tr>
                                                    </thead>

                                                    <tbody>
                                                    @forelse($storeIssues->serviceIssues as $issue)
                                                        <tr>
                                                            <td>{{$loop->iteration}}</td>
                                                            <td>{{$issue->service->service_name }}</td>
                                                            <td>{{$issue->service_quantity }}</td>
                                                            {{--@if($storeIssues->type == 'maintenanceDaily')--}}
                                                                {{--<td>{{@$issue->receivedBy->employee_name}}</td>--}}
                                                            {{--@endif--}}
                                                            <td>{{$issue->s_total_price}}</td>
                                                            <td>{{$issue->order_paper_serial }}</td>

                                                            @if(!$storeIssues->is_saved)
                                                                <td>
                                                                    <form class="inline-block frm_del_vClassification" method="post"
                                                                          action="{{url('/maintenance')}}/issueFreeService/{{$issue->id}}">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="button"
                                                                                class="btn btn-danger btn-icon-anim btn-square btn-xsm IssueDeleteBtn">
                                                                            <i class="fa fa-trash"></i>
                                                                        </button>
                                                                    </form>
                                                                </td>
                                                            @endif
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

            </div>


            <hr class="light-grey-hr" />
            <h6>{{__('maintenance::maintenance.totalIssues')}}  <strong style="color:red">{{$storeIssues->price}}  {{__('vms::vehicle.sar')}}</strong></h6>
            <hr class="light-grey-hr" />
        <!-- Issue Table -->

        @include('maintenance::issues.save')

        <!-- /Issue Table -->
        </div>
    </div>
</div>
<!-- /DataTable Row -->






