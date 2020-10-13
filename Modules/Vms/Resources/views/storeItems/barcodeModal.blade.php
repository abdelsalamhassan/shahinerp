
<!-- Print Material Modal -->
<div id="modal_barcode" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
     aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">{{__('maintenance::maintenance.print_barcode')}}</h5>
            </div>
            <div class="modal-body">
                <div class="form-wrap">
                    <div class="row" align="center" id="div_item_barcode_print">
                        <div  align="center" id="co_title" style="font-family:fantasy;font-option:italic;font-size:17px;color:#000">AL SHAHIN METAL INDUSTRIES</div>
                        <div  align="center" id="store_title" style="font-family:fantasy;font-option:italic;font-size:15px;color:#000">Vehicles Wrokshop Store</div>
                        <div  align="center">
                            <svg id="item_barcode"></svg>
                        </div>
                        <div  align="center" id="item_code" style="font-family:fantasy;font-option:italic;font-size:17px;color:#000"></div>
                        <br>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label mb-10">{{__('vms::vehicle.bar_printer_type')}}</label>
                                <div class="radio-list">
                                    <div class="radio-inline pl-0">
                                            <span class="radio radio-primary">
                                                <input type="radio" name="barcode_printer_type" id="prntr_type_barcode" value="barcode" checked>
                                                <label for="prntr_type_barcode">{{__('vms::vehicle.bar_printer')}}</label>
                                            </span>
                                    </div>
                                    <div class="radio-inline">
                                            <span class="radio radio-primary">
                                                <input type="radio" name="barcode_printer_type" id="prntr_type_normal" value="normal">
                                                <label for="prntr_type_normal">{{__('vms::vehicle.norm_printer')}}</label>
                                            </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group pt-30 col-md-2">
                        <button type="button" class="btn btn-primary btn-icon-anim" id="item_barcode_print">  {{__('maintenance::maintenance.print')}}</button>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-icon-anim" data-dismiss="modal" style="margin-right: 35px;">{{__('maintenance::maintenance.close')}}</button>
            </div>
        </div>
    </div>
</div>
<!-- /Print Material Modal-->
