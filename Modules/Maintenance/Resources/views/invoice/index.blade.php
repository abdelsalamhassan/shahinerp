@extends('layouts.main')

@section('addStyles')
    <link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>
@endsection

@section('pageContent')
    <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.add_invoice_elements')}}</h6>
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
                        <div class="form-wrap">
                            <form action="{{url('/maintenance')}}/Invoices" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-body">
                                    <div class="row">
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.invoice_number')}}</label>
                                            <input name="invoice_number" id="invoice_number" type="text" class="form-control input-sm" value="{{ old('invoice_number') }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.invoice_date')}}</label>
                                            <input name="invoice_date" id="invoice_date" type="text" class="form-control input-sm txt_date_input" value="{{ old('invoice_date') }}" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.supplier')}}</label>
                                            <select name="supplier_id" id="supplier_id" required class="select2" style="direction: ltr">
                                                    <option value="">Choose Supplier</option>
                                                @forelse($suppliers as $supplier)
                                                    <option value="{{$supplier->id}}" @if($supplier->id == old('supplier_id')) selected @endif>{{$supplier->supplier_name_en}}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.invoice_attachment')}}</label>
                                            <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                                <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                                <span class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_file')}}</span> <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                                    <input type="file" name="invoice_attachment" id="invoice_attachment" required>
                                                </span><a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text">{{__('vms::vehicle.delete')}}</span></a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="form-group col-md-6 pull-left">
                                            <label class="form-group  mb-20 pull-left col-sm-3 control-label" > {{__('maintenance::maintenance.discounted')}}</label>
                                            <div class="form-group  pull-left" style="direction:rtl !important; ">
                                                <label for="discounted"> {{__('maintenance::maintenance.hasDiscount')}}  </label>
                                                <input name="discounted" id="discounted" type="checkbox"  value ="1" class="js-switch js-switch-1" @if(old('discounted')) checked @endif data-color="#76c880"/>
                                                <label for="discounted">{{__('maintenance::maintenance.noDiscount')}} </label>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-3 discount hide">
                                            <label class="control-label mb-6">{{__('maintenance::maintenance.discount')}}</label>
                                            <input name="discount" id="discount" type="text" step="0.0001"  class="form-control input-sm" value="@if(old('discount')){{ old('discount') }}@else{{'0'}}@endif" >
                                        </div>

                                    </div>

                                    <div class="row">
                                        <div class="form-group col-md-6 pull-left">
                                            <label class="form-group  mb-20 pull-left col-sm-3 control-label" > {{__('maintenance::maintenance.taxed')}}</label>
                                            <div class="form-group  pull-left" style="direction:rtl !important; ">
                                                <label for="taxed"> {{__('maintenance::maintenance.hasTaxes')}}  </label>
                                                <input name="taxed" id="taxed" type="checkbox"  value ="1" class="js-switch js-switch-1" @if(old('taxed')) checked @endif data-color="#76c880"/>
                                                <label for="taxed">{{__('maintenance::maintenance.noTaxes')}} </label>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-6 tax hide">
                                            <label class="control-label mb-6">{{__('maintenance::maintenance.taxes')}}</label>
                                            <select name="tax[]" id="tax" class="select2 select2-multiple hide" multiple="multiple" data-placeholder="Choose"   data-color="#76c880"">
                                                @forelse($taxes as $key=>$value)

                                                <optgroup label="{{$key}}">
                                                    @forelse($value as $tax)
                                                <option value="{{$tax->id}}" tax="{{$tax->tax}}" type="{{$tax->tax_type}}" {{ (collect(old('tax'))->contains($tax->id)) ? 'selected':'' }}>{{$tax->tax}}{{$key == "Percentage" ? "%" : "SAR"}}-{{$tax->ar_name}}-{{$tax->en_name}}</option>
                                                    @empty
                                                    @endforelse
                                                </optgroup>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                    </div>


                                    <div class="row">
                                        <div class="form-group col-md-12">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.notes')}}</label>

                                            <textarea name="invoice_notes" id="invoice_notes" class="form-control" rows="3" style="resize: none;">{{ old('invoice_notes') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim"><span>{{__('vms::vehicle.add')}}</span> <i class="fa fa-plus"></i> </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.invoices')}}</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="invoice_table" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>{{__('id')}}</th>
                                            <th>{{__('vms::vehicle.invoice_number')}}</th>
                                            <th>{{__('vms::vehicle.supplier')}}</th>
                                            <th>{{__('vms::vehicle.invoice_date')}}</th>
                                            <th>{{__('vms::vehicle.invoice_cost')}}</th>
                                            <th>{{__('vms::vehicle.invoice_status')}}</th>
                                            <th>{{__('vms::vehicle.notes')}}</th>
                                            <th>{{__('vms::vehicle.added_by')}}</th>
                                            <th>{{__('vms::vehicle.added_date')}}</th>
                                            <th>{{__('vms::vehicle.options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
{{--                                    @forelse($purchaseInvoices as $invoice)--}}
{{--                                        <tr>--}}
{{--                                            <td>{{$loop->iteration}}</td>--}}
{{--                                            <td>{{$invoice->invoice_number}} </td>--}}
{{--                                            <td>{{$invoice->supplier->supplier_name_ar}}</td>--}}
{{--                                            <td>{{$invoice->invoice_date}}</td>--}}
{{--                                            <td>{{$invoice->price_with_vat}}</td>--}}
{{--                                            <td>--}}
{{--                                                @if(!$invoice->is_saved)--}}
{{--                                                    <span class="label label-default font-15 bold">{{__('vms::vehicle.under_construction')}}</span>--}}
{{--                                                @elseif($invoice->is_finance_approved === null)--}}
{{--                                                    <span class="label label-primary font-15 bold">{{__('vms::vehicle.inv_wait_fin_mng')}}</span>--}}
{{--                                                @elseif(!$invoice->is_finance_approved)--}}
{{--                                                    <span class="label label-danger font-15 bold">{{__('vms::vehicle.inv_fin_mng_rej')}}</span>--}}
{{--                                                @elseif($invoice->is_finance_approved)--}}
{{--                                                    <span class="label label-success font-15 bold">{{__('vms::vehicle.inv_fin_mng_aprv')}}</span>--}}
{{--                                                @endif--}}
{{--                                            </td>--}}
{{--                                            <td>{{$invoice->invoice_notes}}</td>--}}
{{--                                            <td>{{$invoice->user->name}}</td>--}}
{{--                                            <td>{{$invoice->created_at}}</td>--}}
{{--                                            <td>--}}
{{--                                                <a href="{{url('/maintenance')}}/Invoices/{{$invoice->id}}" target="_blank">--}}
{{--                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm">--}}
{{--                                                        <i class="fa fa-folder-open"></i>--}}
{{--                                                    </button>--}}
{{--                                                </a>--}}
{{--                                                @if(!$invoice->is_saved && count($invoice->entryItems) == 0  && count($invoice->services) == 0 )--}}
{{--                                                <a href="{{url('/maintenance')}}/Invoices/{{$invoice->id}}/edit">--}}
{{--                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">--}}
{{--                                                        <i class="fa fa-pencil"></i>--}}
{{--                                                    </button>--}}
{{--                                                </a>--}}
{{--                                                @endif--}}
{{--                                                <a href="{{url('/maintenance')}}/Invoices/{{$invoice->id}}/download" target="_blank">--}}
{{--                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm">--}}
{{--                                                        <i class="fa fa-download"></i>--}}
{{--                                                    </button>--}}
{{--                                                </a>--}}
{{--                                                @if(!$invoice->is_finance_approved && !$invoice->is_accounting_approved)--}}
{{--                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/maintenance')}}/Invoices/{{$invoice->id}}">--}}
{{--                                                    @csrf--}}
{{--                                                    @method('DELETE')--}}
{{--                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">--}}
{{--                                                        <i class="fa fa-trash"></i>--}}
{{--                                                    </button>--}}
{{--                                                </form>--}}
{{--                                                @endif--}}
{{--                                            </td>--}}
{{--                                        </tr>--}}
{{--                                        @empty--}}
{{--                                    @endforelse--}}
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

@endsection


@section('addCustomScripts')
    <script>
        $(document).ready(function(){


            let invoiceTbl =  $('table#invoice_table').DataTable({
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
                    {data:'price_with_vat',name:'price_with_vat'},

                    {data:'is_saved',name:'is_saved'},

                    {data:'invoice_notes',name:'invoice_notes'},
                    {data:'user.name',name:'user.name'},
                    {data:'created_at',name:'created_at'},
                    {data:'options',name:'options'},
                ],
                order: [[ 1, "desc" ]]
            });



            var today = new Date();
            today.setDate(today.getDate());
            $('input.txt_date_input').datetimepicker({
                format: 'YYYY-MM-DD',
                maxDate: today
            });

            $('.js-switch-1').each(function() {
                new Switchery($(this)[0], {
                    color: '#7c8bc7', jackColor: '#9decff' ,disabled:false
                });
            });

            if($('#taxed').is(':checked'))
            {
                $('.tax').removeClass('hide');
            }

            $('#taxed').change(function(){
                if($('#taxed').is(':checked'))
                {
                    $('.tax').removeClass('hide');


                }
                else{
                    $('.tax').addClass('hide');
                    $('#tax').val('');
                    $(".select2-selection__choice").remove();
                }
            });

            if($('#discounted').is(':checked'))
            {
                $('.discount').removeClass('hide');
            }

            $('#discounted').change(function(){
                if($('#discounted').is(':checked'))
                {
                    $('.discount').removeClass('hide');


                }
                else{
                    $('.discount').addClass('hide');
                    $('#discount').val(0);
                }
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

            $('body').on('click','button.frm_del_vClassification_submit',function () {
                var clickedButton = $(this);
                swal({
                    title: '{{__('vms::vehicle.delete_query')}}',
                    text: '{{__('vms::vehicle.delete_body')}}',
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: '{{__('vms::vehicle.delete_element')}}',
                    cancelButtonText: '{{__('vms::vehicle.cancel')}}',
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        clickedButton.closest('form').submit();
                    }else{
                        return false;
                    }
                });
            });
        });
    </script>
@endsection
