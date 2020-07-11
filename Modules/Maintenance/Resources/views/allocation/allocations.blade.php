<!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('maintenance::maintenance. reserve_material_quantity')}}
                        </h6>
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
                                       href="#free_quantities_table_tab"> {{__('maintenance::maintenance.reserved_material')}}
                                    </a>
                                </li>
                            </ul>
                            <div class="tab-content" id="store_quantities_tab">
                                <div id="free_quantities_table_tab" class="tab-pane fade active in" role="tabpanel">
                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table class="table example table-condensed table-hover table-bordered display txt-center">
                                                <thead class="bg-primary txt-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>{{__('maintenance::maintenance.entry_code')}}</th>
                                                    <th>{{__('maintenance::maintenance.item_name')}} </th>
                                                    <th> {{__('maintenance::maintenance.primary_unit')}}</th>
                                                    <th>{{__('maintenance::maintenance.secondary_unit')}}</th>
                                                    <th> {{__('maintenance::maintenance.price')}} </th>
                                                    <th>{{__('maintenance::maintenance.allocate_material')}}</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @forelse($allocations as $allocation)
                                                    <tr>
                                                        <td> {{ $loop->iteration }}</td>
                                                        <td> {{ $allocation->entry->entry_code }}</td>
                                                        <td> {{ $allocation->entry->item->item_name_ar }}</td>
                                                        <td> {{ $allocation->available_primary_quantity ."  ".$allocation->entry->item->itemPrimaryUnit->unit_name_ar.'/'.$allocation->entry->item->itemPrimaryUnit->unit_name_en }}</td>
                                                        <td> {{ $allocation->available_secondary_quantity ."  ".$allocation->entry->item->itemSecondaryUnit->unit_name_ar.'/'.$allocation->entry->item->itemSecondaryUnit->unit_name_en}}</td>
                                                        <td> {{ $allocation->available_primary_quantity * $allocation->entry->primary_unit_price }}</td>
                                                        <td>
                                                            @if( $allocation->available_secondary_quantity > .01)
                                                                <form onsubmit="return false" class="inline-block">
                                                                    <input type="hidden" class="allocation_id"
                                                                           value="{{ $allocation->id }}">
                                                                    <input type="hidden" class="deallocate_qty"
                                                                           value="{{$allocation->available_secondary_quantity}}">
                                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm btn_deallocate">
                                                                        <i class="fa fa-unlock"></i>
                                                                    </button>
                                                                </form>
                                                            @endif
                                                            @if(count($allocation->transactions))
                                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/maintenance')}}/allocation/transactions/{{$allocation->id}}">
                                                                    @csrf
                                                                    @method('post')
                                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                                            <i class="fa fa-info-circle "></i>
                                                                    </button>
                                                                </form>
                                                            @else
                                                            <form class="inline-block frm_del_vClassification" method="post"
                                                                    action="{{url('/maintenance')}}/delete/allocation/{{$allocation->id}}">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="button"
                                                                            class="btn btn-danger btn-icon-anim btn-square btn-xsm IssueDeleteBtn">
                                                                        <i class="fa fa-trash"></i>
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

    <!-- Issue Free Material Modal -->
    <div id="modal_issue_free_qty" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">{{__('maintenance::maintenance.deallocate_material')}}</h5>
                </div>
                <div class="modal-body">
                    <div class="form-wrap" id="deallocation">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{__('maintenance::maintenance.close')}}</button>
                </div>
            </div>
        </div>
    </div>
    <!-- /DataTable Row -->
    
