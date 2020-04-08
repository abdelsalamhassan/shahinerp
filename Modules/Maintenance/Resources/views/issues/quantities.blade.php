
    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">كميات المواد بالمستودع</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="pills-struct">
                            <ul role="tablist" class="nav nav-pills nav-pills-rounded" id="store_quantities_tab_menu">
                                <li class="active" role="presentation">
                                    <a aria-expanded="true" data-toggle="tab"
                                       role="tab" id="free_quantities_tab_lnk"
                                       href="#free_quantities_table_tab">مواد المستودع </a>
                                </li>
                            </ul>
                            <div class="tab-content" id="store_quantities_tab">
                                <div id="free_quantities_table_tab" class="tab-pane fade active in" role="tabpanel">
                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table class="table table-condensed table-hover table-bordered display txt-center datatables">
                                                <thead class="bg-primary txt-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>إسم الصنف</th>
                                                    <th> الكمية بالوحدة الفرعية</th>
                                                    <th> الوحدة الفرعية</th>
                                                    <th> السعر </th>
                                                    <th> الاخراج</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @forelse($items as $item)
                                                    <tr>
                                                        <td>{{$loop->iteration}}</td>
                                                        <td> {{ $item->item_description_ar }}</td>
                                                        <td>{{ $item->secondary_quantity}}</td>
                                                        <td>{{ $item->itemSecondaryUnit->item_unit_ar}}</td>
                                                        <td>{{ $item->price}}</td>
                                                        <td>
                                                            @if( $item->secondary_quantity)
                                                                <form onsubmit="return false" class="inline-block">
                                                                    <input type="hidden" class="hid_store_item_id"
                                                                           value="{{ $item->id }}">
                                                                    <input type="hidden" class="hid_free_qty"
                                                                           value="{{$item->secondary_quantity}}">
                                                                    <button class="btn btn-danger btn-icon-anim btn-square btn-xsm btn_issue_free_qty">
                                                                        <i class="fa fa-minus"></i>
                                                                    </button>
                                                                </form>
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

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /DataTable Row -->
