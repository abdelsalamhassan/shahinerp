
<!-- DataTable Row -->
<div class="row">
    <div class="col-sm-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">تفاصيل مخرجات المستودعات</h6>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table id="datable_1"
                                   class="table table-condensed table-hover table-bordered display txt-center">
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                    <th>رقم امر الاخراج</th>
                                    <th>رقم الكمية</th>
                                    <th>{{__('vms::vehicle.store_item_name')}}</th>
                                    <th>المخرجات بالوحدة الرئيسية</th>
                                    <th>سعر الوحدة الرئيسية</th>
                                    <th>المخرجات بالوحدة الفرعية</th>
                                    <th>سعر الوحدة الفرعية</th>
                                    <th>اجمالي سعر</th>
                                </tr>
                                </thead>

                                <tbody>
                                @forelse($storeIssues->issues as $issues)
                                    @foreach($issues->issueQuantities as $issue)
                                    <tr>
                                        <td>{{$issue->pivot->id}}</td>
                                        <td>{{$issue->pivot->issue_id}}</td>
                                        <td>{{$issue->pivot->quantity_id}}</td>
                                        <td>{{$issues->item->item_description_ar}}</td>
                                        <td>{{$issue->pivot->primary_unit_quantity}} : {{$issues->item->itemPrimaryUnit->item_unit_ar}}</td>
                                        <td>{{$issue->pivot->primary_unit_price}}</td>
                                        <td>{{$issue->pivot->secondary_unit_quantity}} : {{$issues->item->itemSecondaryUnit->item_unit_ar}}</td>
                                        <td>{{$issue->pivot->secondary_unit_price}}</td>
                                        <td>{{$issue->pivot->total_price}}</td>
                                    </tr>
                                @endforeach
                                @empty
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>


        <!-- /Issue Table -->
        </div>
    </div>
</div>
<!-- /DataTable Row -->






