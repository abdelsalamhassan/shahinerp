@extends('layouts.main')

@section('addStyles')
    <link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>
@endsection

@section('pageContent')
    <div class="modal fade" id="invoiceModel" aria-hidden="true" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title" id="modalHeading"></h5>
                </div>
                <!--  <div class="modal-body" > --!>
                      <!-- Form Row -->
                <div class="row" style="margin: auto;">
                    <div class="col-md-12">
                        <div class="panel panel-default card-view border-panel">
                            <div class="refresh-container">
                                <div class="la-anim-1"></div>
                            </div>

                            <div   >
                                <div  class="panel-body">
                                    <div class="form-wrap">
                                        <div class="form-body">
                                            {{--<form id="invoiceForm" action="{{url('/vms')}}/PurchaseInvoices" method="post" role="form" enctype="multipart/form-data">--}}
                                            <form name="invoiceForm" id="invoiceForm" method="post" role="form" enctype="multipart/form-data">
                                                {{--@csrf--}}
                                                <input type="hidden" name="invoice_id" id="invoice_id" class="form-control">
                                                <div class="form-body">
                                                    <div class="row" >
                                                        <div class="form-group col-md-2" style="width: 200px;">
                                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.invoice_number')}}</label>
                                                            <input name="invoice_number" id="invoice_number" style="width: 200px;" type="text" class="form-control input-sm" value="{{ old('invoice_number') }}" required>
                                                        </div>
                                                        <div class="form-group col-md-2" style="width: 200px;margin-right: 70px;">
                                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.invoice_date')}}</label>
                                                            <input name="invoice_date" id="invoice_date" style="width: 200px;" type="text" class="form-control input-sm txt_date_input" value="{{ old('invoice_date') }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="form-group col-md-2" style="width: 500px;">
                                                            <label class="control-label mb-10 text-left">
                                                                {{__('vms::vehicle.supplier')}}
                                                                <i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;" title="Add Supplier" id="add_store_supplier_btn"></i>
                                                            </label>
                                                            <select style="width: 500px;" name="supplier_id" id="supplier_id"  required class="select2 form-control optional" style="direction: ltr">
                                                                <option value=""></option>
                                                                @forelse($suppliers as $supplier)
                                                                    <option value="{{$supplier->id}}"  @if($supplier->id == old('supplier_id')) selected @endif>{{$supplier->supplier_name}}</option>
                                                                @empty
                                                                @endforelse
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="form-group col-md-3" style="width: 600px;">
                                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.attachment')}}</label>
                                                            <div class="fileinput fileinput-new input-group"  data-provides="fileinput">
                                                                <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                                                <span class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_file')}}</span> <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                                    <input style="width: 600px;" type="file" name="invoice_attachment" id="invoice_attachment" required>
                                                </span><a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text">{{__('vms::vehicle.delete')}}</span></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="form-group col-md-4" style="width: 500px;">
                                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.notes')}}</label>

                                                            <textarea name="invoice_notes" id="invoice_notes" class="form-control" rows="3" style="resize: none;">{{ old('invoice_notes') }}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{--<div class="form-group mb-0">--}}
                                                    {{--<button type="submit" class="btn btn-primary btn-icon-anim"><span>{{__('vms::vehicle.add')}}</span> <i class="fa fa-plus"></i> </button>--}}
                                                {{--</div>--}}
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Form Row -->
                <div class="modal-footer">
                    <button type="submit" id="saveBtn1" form="invoiceForm" class="btn btn-primary fa fa-plus" style="height: 40px;width: 150px;"></button>
                    <button type="button" class="btn btn-default" data-dismiss="modal" style="width: 150px;">{{__('vms::vehicle.close')}}</button>
                </div>
            </div>
        </div>
    </div>

    {{--<!-- Form Row -->--}}
    {{--<div class="row">--}}
        {{--<div class="col-md-12">--}}
            {{--<div class="panel panel-default card-view border-panel">--}}
                {{--<div class="refresh-container">--}}
                    {{--<div class="la-anim-1"></div>--}}
                {{--</div>--}}
                {{--<div class="panel-heading">--}}
                    {{--<div class="pull-left">--}}
                        {{--<h6 class="panel-title txt-dark">{{__('vms::vehicle.add_invoice_elements')}}</h6>--}}
                    {{--</div>--}}
                    {{--<div class="pull-right">--}}
                        {{--<a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">--}}
                            {{--<i class="zmdi zmdi-chevron-down"></i>--}}
                            {{--<i class="zmdi zmdi-chevron-up"></i>--}}
                        {{--</a>--}}
                    {{--</div>--}}
                    {{--<div class="clearfix"></div>--}}
                {{--</div>--}}
                {{--<div  id="collapse_1" class="panel-wrapper collapse in">--}}
                    {{--<div  class="panel-body">--}}
                        {{--<div class="form-wrap">--}}
                            {{--<form action="{{url('/vms')}}/PurchaseInvoices" method="post" enctype="multipart/form-data">--}}
                                {{--@csrf--}}
                                {{--<div class="form-body">--}}
                                    {{--<div class="row">--}}
                                        {{--<div class="form-group col-md-2">--}}
                                            {{--<label class="control-label mb-10 text-left">{{__('vms::vehicle.invoice_number')}}</label>--}}
                                            {{--<input name="invoice_number" id="invoice_number" type="text" class="form-control input-sm" value="{{ old('invoice_number') }}" required>--}}
                                        {{--</div>--}}
                                        {{--<div class="form-group col-md-2">--}}
                                            {{--<label class="control-label mb-10 text-left">{{__('vms::vehicle.invoice_date')}}</label>--}}
                                            {{--<input name="invoice_date" id="invoice_date" type="text" class="form-control input-sm txt_date_input" value="{{ old('invoice_date') }}" required>--}}
                                        {{--</div>--}}
                                        {{--<div class="form-group col-md-2">--}}
                                            {{--<label class="control-label mb-10 text-left">--}}
                                                {{--{{__('vms::vehicle.supplier')}}--}}
                                                {{--<i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;" title="Add Supplier" id="add_store_supplier_btn"></i>--}}
                                            {{--</label>--}}
                                            {{--<select name="supplier_id" id="supplier_id" required class="select2" style="direction: ltr">--}}
                                                {{--@forelse($suppliers as $supplier)--}}
                                                    {{--<option value="{{$supplier->id}}" @if($supplier->id == old('supplier_id')) selected @endif>{{$supplier->supplier_name}}</option>--}}
                                                {{--@empty--}}
                                                {{--@endforelse--}}
                                            {{--</select>--}}
                                        {{--</div>--}}
                                        {{--<div class="form-group col-md-3">--}}
                                            {{--<label class="control-label mb-10 text-left">{{__('vms::vehicle.attachment')}}</label>--}}
                                            {{--<div class="fileinput fileinput-new input-group" data-provides="fileinput">--}}
                                                {{--<div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>--}}
                                                {{--<span class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_file')}}</span> <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>--}}
                                                    {{--<input type="file" name="invoice_attachment" id="invoice_attachment" required>--}}
                                                {{--</span><a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text">{{__('vms::vehicle.delete')}}</span></a>--}}
                                            {{--</div>--}}
                                        {{--</div>--}}
                                    {{--</div>--}}
                                    {{--<div class="row">--}}
                                        {{--<div class="form-group col-md-4">--}}
                                            {{--<label class="control-label mb-10 text-left">{{__('vms::vehicle.notes')}}</label>--}}

                                            {{--<textarea name="invoice_notes" id="invoice_notes" class="form-control" rows="3" style="resize: none;">{{ old('invoice_notes') }}</textarea>--}}
                                        {{--</div>--}}
                                    {{--</div>--}}
                                {{--</div>--}}
                                {{--<div class="form-group mb-0">--}}
                                    {{--<button type="submit" class="btn btn-primary btn-icon-anim"><span>{{__('vms::vehicle.add')}}</span> <i class="fa fa-plus"></i> </button>--}}
                                {{--</div>--}}
                            {{--</form>--}}
                        {{--</div>--}}
                    {{--</div>--}}
                {{--</div>--}}
            {{--</div>--}}
        {{--</div>--}}
    {{--</div>--}}
    {{--<!-- /Form Row -->--}}

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-right">
                        <a href="#collapse_1" class="btn btn-primary fa fa-plus" id="addInvoice" data-toggle="collapse"  aria-expanded="true">
                            {{__('vms::vehicle.adding_invoice')}}
                        </a>
                    </div>

                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.invoices')}}</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="tbl_invoice" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>{{__('vms::vehicle.id')}}</th>
                                            <th>{{__('vms::vehicle.invoice_number')}}</th>
                                            <th>{{__('vms::vehicle.supplier')}}</th>
                                            <th>{{__('vms::vehicle.invoice_date')}}</th>
                                            <th>{{__('vms::vehicle.total_no_vat')}}</th>
                                            <th>{{__('vms::vehicle.vat_percentage')}}</th>
                                            <th>{{__('vms::vehicle.vat_amount')}}</th>
                                            <th>{{__('vms::vehicle.total_with_vat')}}</th>
                                            <th>{{__('vms::vehicle.invoice_status')}}</th>
                                            <th>{{__('vms::vehicle.notes')}}</th>
                                            <th>{{__('vms::vehicle.added_by')}}</th>
                                            <th>{{__('vms::vehicle.added_date')}}</th>
                                            <th>{{__('vms::vehicle.options')}}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    {{--@forelse($purchaseInvoices as $invoice)--}}
                                        {{--<tr>--}}
                                            {{--<td>{{$loop->iteration}}</td>--}}
                                            {{--<td>{{$invoice->invoice_number}} </td>--}}
                                            {{--<td>{{$invoice->supplier->supplier_name}}</td>--}}
                                            {{--<td>{{$invoice->invoice_date}}</td>--}}
                                            {{--<td>{{$invoice->total_amount_without_vat}}</td>--}}
                                            {{--<td>{{$invoice->vat_percentage}}</td>--}}
                                            {{--<td>{{$invoice->vat_amount}}</td>--}}
                                            {{--<td>{{$invoice->total_amount}}</td>--}}
                                            {{--<td>--}}
                                                {{--@if(!$invoice->is_saved)--}}
                                                    {{--<span class="label label-default font-15 bold">{{__('vms::vehicle.under_construction')}}</span>--}}
                                                {{--@elseif($invoice->is_finance_approved === null)--}}
                                                    {{--<span class="label label-primary font-15 bold">{{__('vms::vehicle.inv_wait_fin_mng')}}</span>--}}
                                                {{--@elseif(!$invoice->is_finance_approved)--}}
                                                    {{--<span class="label label-danger font-15 bold">{{__('vms::vehicle.inv_fin_mng_rej')}}</span>--}}
                                                {{--@elseif($invoice->is_finance_approved)--}}
                                                    {{--<span class="label label-success font-15 bold">{{__('vms::vehicle.inv_fin_mng_aprv')}}</span>--}}
                                                {{--@endif--}}
                                            {{--</td>--}}
                                            {{--<td>{{$invoice->invoice_notes}}</td>--}}
                                            {{--<td>{{$invoice->user->name}}</td>--}}
                                            {{--<td>{{$invoice->created_at}}</td>--}}
                                            {{--<td>--}}
                                                {{--<a href="{{url('/vms')}}/PurchaseInvoices/{{$invoice->id}}" target="_blank">--}}
                                                    {{--<button class="btn btn-default btn-icon-anim btn-square btn-xsm">--}}
                                                        {{--<i class="fa fa-folder-open"></i>--}}
                                                    {{--</button>--}}
                                                {{--</a>--}}
                                                {{--<a href="{{url('/vms')}}/PurchaseInvoices/{{$invoice->id}}/edit">--}}
                                                    {{--<button class="btn btn-success btn-icon-anim btn-square btn-xsm">--}}
                                                        {{--<i class="fa fa-pencil"></i>--}}
                                                    {{--</button>--}}
                                                {{--</a>--}}
                                                {{--<a href="{{url('/vms')}}/PurchaseInvoices/{{$invoice->id}}/download" target="_blank">--}}
                                                    {{--<button class="btn btn-default btn-icon-anim btn-square btn-xsm">--}}
                                                        {{--<i class="fa fa-download"></i>--}}
                                                    {{--</button>--}}
                                                {{--</a>--}}
                                                {{--<form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/PurchaseInvoices/{{$invoice->id}}">--}}
                                                    {{--@csrf--}}
                                                    {{--@method('DELETE')--}}
                                                    {{--<button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">--}}
                                                        {{--<i class="fa fa-trash"></i>--}}
                                                    {{--</button>--}}
                                                {{--</form>--}}
                                            {{--</td>--}}
                                        {{--</tr>--}}
                                        {{--@empty--}}
                                    {{--@endforelse--}}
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


    <!-- Issue Free Material Modal -->
    <div id="modal_add_store_supplier" class="modal fade"  role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">{{__('vms::vehicle.add_resource_supplier')}}</h5>
                </div>
                <div class="modal-body">
                    <div class="form-wrap">
                        @include('vms::storeSuppliers.addForm')
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{__('vms::vehicle.close')}}</button>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('addCustomScripts')
    <script>
        $(document).ready(function(){
            $('#addInvoice').click(function (e) {
                e.preventDefault();

                $("#invoiceForm")[0].reset();
                //$('input#invoice_id').val('');
                $('input[type=hidden]').val('');
                $('select#supplier_id').trigger('change');
                $('input#invoice_number').val('');
                $('input#invoice_date').val('');

                $("#modalHeading").html("{{__('vms::vehicle.adding_invoice')}}");
                $("#saveBtn1").html(" {{__('vms::vehicle.add_data')}}");
                $('#invoiceModel').modal('show');
            });

            $('#invoiceForm').submit(function (e) {
                e.preventDefault();

                var formData = new FormData($('#invoiceForm')[0]);
                let invoice_id = parseInt($('input#invoice_id').val());
                // check if had value assign to method PUT ( update route )
                if (!isNaN(invoice_id) && invoice_id > 0) {
                    formData.append('_method', 'PUT');
                }
               // console.log(invoice_id);

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data:formData, //get all values from Form and then pass this Form to URL.
                    url: (!isNaN(invoice_id)) && invoice_id > 0 ? '{{ url('vms/PurchaseInvoices')}}/'+invoice_id : "{{ route('PurchaseInvoice.store') }}",
                    {{--url: (!isNaN(invoice_id)) && invoice_id > 0 ? '{{ route('PurchaseInvoice.update')}}' : "{{ route('PurchaseInvoice.store') }}",--}}
                    type:"POST",
                    dataType:'json',
                    processData: false,
                    contentType: false,
                    cache: false,
                    success: function (data) {
                        if (data.success) {
                            $('#invoiceForm')[0].reset();
                            //this.reset();
                            $('input#invoice_id').val('');
                            $('select#supplier_id').trigger('change');
                            $('input#invoice_number').val('');
                            $('input#invoice_date').val('');

                            //this condition for hidding vacationForm after Updating data.
                            if(!isNaN(invoice_id) && invoice_id >0)
                            {
                                $('#invoiceModel').modal('hide');
                            }
                            invoiceTbl.draw();

                            showSuccess("Success", data.message);
                        }
                    },
                    error: function (error) {
                        var err = JSON.parse(error.responseText);
                        if (typeof err.errors[0] !== "undefined")
                            showError('error', err.errors[0]);
                        else
                            showError('error', err.message);
                    },
                });
            });

            let invoiceTbl =  $('table#tbl_invoice').DataTable({
                dom: 'Blfrtip',
                buttons: [
                    //Copy Table
                    {
                        extend:    'copyHtml5',
                        text:      '<i class="fa fa-copy"></i>',
                        titleAttr: 'Copy'
                    },
                    //EXCEl Sheet
                    {
                        extend:    'excelHtml5',
                        text:      '<i class="fa fa-file-excel-o"></i>',
                        titleAttr: 'Excel'
                    },
                    {
                        extend: 'print',
                        text: '<i class="fa fa-print"></i>',
                        exportOptions: {
                            columns: ':visible'
                        },
                        customize: function ( win ) {
                            $(win.document.body)
                                .css( 'font-size', '10pt' )
                        }
                    },
                    //JSON Collection
                    {
                        text: '<i class="fa fa-file-code-o"></i>',
                        titleAttr: 'JSON Collection',
                        action: function ( e, dt, button, config ) {
                            var data = dt.buttons.exportData();

                            $.fn.dataTable.fileSave(
                                new Blob( [ JSON.stringify( data ) ] ),
                                'Export.json'
                            );
                        }
                    },
                    //HIDE Colmuns
                    {
                        extend:    'colvis',
                        colvis: 'Change columns',
                        columnText: function ( dt, idx, title ) {
                            return (idx+1)+': '+title;
                        },
                        text:      '<i class="fa fa-spin fa-eye-slash"></i>',
                        titleAttr: 'Column visibility'
                    },

                ],
                stateSave: true,
                lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
                serverSide:true,
                processing:true,

                ajax:window.location.href,
                columns:[
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
                    {data:'id',name:'id',visible:false},
                    {data:'invoice_number',name:'invoice_number'},
                    {data:'supplier.supplier_name',name:'supplier.supplier_name'},
                    {data:'invoice_date',name:'invoice_date'},
                    {data:'total_amount_without_vat',name:'total_amount_without_vat'},
                    {data:'vat_percentage',name:'vat_percentage'},
                    {data:'vat_amount',name:'vat_amount'},
                    {data:'total_amount',name:'total_amount'},
                    {data:'is_saved',name:'is_saved'},
                    {data:'invoice_notes',name:'invoice_notes'},
                    {data:'user.name',name:'user.name'},
                    {data:'created_at',name:'created_at'},
                    {data:'options',name:'options'},
                ],
                order: [[ 1, "desc" ]]
            });

            // Get Data For One Record To Update It
            $('table#tbl_invoice').on('click', ".edit_invoice_btn", function (e) {
                e.preventDefault();
                var currentID = invoiceTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    {{--url: "{{route('PurchaseInvoice.edit')}}",--}}
                    url: '{{url('vms/PurchaseInvoices')}}/'+currentID+'/edit',
                    dataType: 'json',
                    type: 'GET',
                    data: {
                        id: currentID,
                    },
                    beforeSend: function () {
                        $("#modalHeading").html("{{__('vms::vehicle.edit_invoice')}}");
                        blockElement($('body'));
                        $("#saveBtn1").html(" {{__('vms::vehicle.update')}}");
                    },
                    success: function (data) {
                        $('input#invoice_id').val(data.id);
                        // $('select#supplier_id').val(data.supplier_id).trigger('change',{supplier_id:data.supplier_id});
                        $('select#supplier_id').val(data.supplier_id).trigger('change');
                        $('input#invoice_number').val(data.invoice_number);
                        $('input#invoice_date').val(data.invoice_date);
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('body').unblock();
                    }
                });

                $('div#invoiceModel').modal();
            });

            $('body').on('click', 'button.frm_del_vClassification_submit', function () {
                var clickedButton = $(this);
                swal({
                    title: "{{__('vms::vehicle.delete_query')}}",
                    text: "{{__('vms::vehicle.delete_body')}}",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "{{__('vms::vehicle.delete_element')}}",
                    cancelButtonText: "{{__('vms::vehicle.cancel')}}",
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        let actionUrl = clickedButton.closest('form').attr('action');
                        $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            url: actionUrl,
                            dataType: 'json',
                            type: 'delete',
                            success: function (data) {
                                showSuccess('Success',data.message);
                                invoiceTbl.draw(); //Make automatic refresh for yajra table in index page after
                                // deleting record to show remaining values.
                            },
                            error: function (error) {
                                if(typeof error.responseJSON.message !== "undefined"){
                                    showError('error', error.responseJSON.message);
                                }else{
                                    showError('error', 'Unexpected error occurred');
                                }
                            },
                            complete: function () {
                                $('body').unblock();
                            }
                        });
                    }else{
                        return false;
                    }
                });
            });




            var today = new Date();
            today.setDate(today.getDate());
            $('input.txt_date_input').datetimepicker({
                format: 'YYYY-MM-DD',
                maxDate: today
            });

            $('a.btn_canthel_auth').click(function(e){
                e.preventDefault();
                var href = $(this).attr('href');
                swal({
                    title: "{{__('vms::vehicle.delete_permission')}}",
                    text: "{{__('vms::vehicle.delete_permission_query')}}",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: '{{__('vms::vehicle.agree')}}',
                    confirmButtonColor: "red",
                    cancelButtonText: '{{__('vms::vehicle.cancel')}}',
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        window.location.href=href;
                    }else{
                        return false;
                    }
                });
            });

            $('i#add_store_supplier_btn').click(function () {
                $('div#modal_add_store_supplier').modal();
            });
        });
    </script>
@endsection
