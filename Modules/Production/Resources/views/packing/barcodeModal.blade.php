
<!-- Print Material Modal -->
<div id="modal_barcode" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
     aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">{{__('Print Barcode')}}</h5>
            </div>
            <div class="modal-body">
                <div class="form-wrap">
                    <div class="row" align="center" id="div_item_barcode_print" style="direction: ltr;">
                        <div  align="center" id="co_title" style="font-family:fantasy;font-option:italic;font-size:17px;color:#000;background: #FFF;">AL SHAHIN METAL INDUSTRIES</div>
                        <div  align="center">
                            <svg id="item_barcode"></svg>
                        </div>
                        <br>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label mb-10">{{__('Print Using')}}</label>
                                <div class="radio-list">
                                    <div class="radio-inline pl-0">
                                            <span class="radio radio-primary">
                                                <input type="radio" name="barcode_printer_type" id="prntr_type_barcode" value="barcode" checked>
                                                <label for="prntr_type_barcode">{{__('Barcode Printer')}}</label>
                                            </span>
                                    </div>
                                    <div class="radio-inline">
                                            <span class="radio radio-primary">
                                                <input type="radio" name="barcode_printer_type" id="prntr_type_normal" value="normal">
                                                <label for="prntr_type_normal">{{__('Normal Printer')}}</label>
                                            </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group pt-30 col-md-2">
                        <button type="button" class="btn btn-primary btn-icon-anim" id="item_barcode_print"> {{__('Print')}}</button>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-icon-anim" data-dismiss="modal" style="margin-right: 35px;">{{__('Close')}}</button>
            </div>
        </div>
    </div>
</div>
<!-- /Print Material Modal-->
