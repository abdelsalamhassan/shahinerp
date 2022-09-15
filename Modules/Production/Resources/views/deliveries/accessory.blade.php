{{-- Start Add Accessory --}}
<div id="tab_add_accessory" class="tab-pane fade @if(old('service_description')) active in @endif" role="tabpanel"  id="free_quantities_table_tab">
    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div id="collapse_1" class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="form-wrap" >

                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="panel panel-default border-panel card-view">

                                        <div class="panel-wrapper collapse in">
                                            <div class="panel-body">
                                                <div class="table-responsive">
                                                    <table
                                                        class="table table-condensed table-hover table-bordered display txt-center">
                                                        <thead class="bg-primary txt-light">
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Alpha Code</th>
                                                            <th> Item Description</th>
                                                            <th>Count OF Product</th>
                                                            <th>Issue</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($metal_content_accessories as $accessory)
                                                            <tr>
                                                                <td>{{$loop->iteration}}</td>
                                                                <td>{{$accessory->alpha_code}}</td>
                                                                <td>{{$accessory->description}}</td>
                                                                <td>{{$accessory->count_of_pro}}</td>
                                                                <td>
                                                                    @if( $accessory->count_of_pro)
                                                                        <form onsubmit="return false" class="inline-block">
                                                                            <input type="hidden" class="hid_store_item_id"
                                                                                   value="{{ $accessory->id }}">
                                                                            <input type="hidden" class="hid_free_qty"
                                                                                   value="{{$accessory->count_of_pro}}">
                                                                            <button class="btn btn-danger btn-icon-anim btn-square btn-xsm btn_issue_free_qty">
                                                                                <i class="fa fa-minus"></i>
                                                                            </button>
                                                                        </form>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
{{--                                                <button type="submit" class="btn btn-primary btn-icon-anim mt-30">Add--}}
{{--                                                </button>--}}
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
</div>
{{--End Add Accessory--}}

<!-- Issue Free Material Modal -->
<div id="modal_issue_free_qty" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
     aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <div class="form-wrap">
                    <form action="{{route('deliveryAccessories.store' , $delivery->id)}}" method="post"
                          enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">إسم الصنف</label>
                                <select name="store_item_id" id="store_item_id" class="select2 form-control">
                                    @forelse($metal_content_accessories as $accessory)
                                        <option value="{{$accessory->id}}" @if($accessory->id == old('id')) selected @endif>
                                            {{ $accessory->description }}
                                            - {{ $accessory->alpha_code }}
                                        </option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>

                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">الكمية المطلوبة</label>
                                <input name="quantity" id="quantity" type="number" min="0.0001" step="0.0001"
                                       class="form-control input-sm"
                                       value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif">
                            </div>

                        </div>

                        <div class="form-group pt-30 col-md-2">
                            <button type="submit" class="btn btn-primary btn-icon-anim">إضافة</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
