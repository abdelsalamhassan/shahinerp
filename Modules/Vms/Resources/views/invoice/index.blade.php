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
                            <form action="{{url('/vms')}}/PurchaseInvoices" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-body">
                                    <div class="row">
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.invoice_number')}}</label>
                                            <input name="invoice_number" id="invoice_number" type="text" class="form-control input-sm" value="{{ old('invoice_number') }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.invoice_date')}}</label>
                                            <input name="invoice_date" id="invoice_date" type="text" class="form-control input-sm txt_date_input" value="{{ old('invoice_date') }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">
                                                {{__('vms::vehicle.supplier')}}
                                                <i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;" title="Add Supplier" id="add_store_supplier_btn"></i>
                                            </label>
                                            <select name="supplier_id" id="supplier_id" required class="select2" style="direction: ltr">
                                                @forelse($suppliers as $supplier)
                                                    <option value="{{$supplier->id}}" @if($supplier->id == old('supplier_id')) selected @endif>{{$supplier->supplier_name}}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.attachment')}}</label>
                                            <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                                <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                                <span class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_file')}}</span> <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                                    <input type="file" name="invoice_attachment" id="invoice_attachment" required>
                                                </span><a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text">{{__('vms::vehicle.delete')}}</span></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-4">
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
                                <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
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
                                    @forelse($purchaseInvoices as $invoice)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$invoice->invoice_number}} </td>
                                            <td>{{$invoice->supplier->supplier_name}}</td>
                                            <td>{{$invoice->invoice_date}}</td>
                                            <td>{{$invoice->total_amount_without_vat}}</td>
                                            <td>{{$invoice->vat_percentage}}</td>
                                            <td>{{$invoice->vat_amount}}</td>
                                            <td>{{$invoice->total_amount}}</td>
                                            <td>
                                                @if(!$invoice->is_saved)
                                                    <span class="label label-default font-15 bold">{{__('vms::vehicle.under_construction')}}</span>
                                                @elseif($invoice->is_saved && $invoice->is_accounting_approved === null)
                                                    <span class="label label-primary font-15 bold">{{__('vms::vehicle.inv_wait_acc')}}</span>
                                                @elseif(!$invoice->is_accounting_approved)
                                                    <span class="label label-danger font-15 bold">{{__('vms::vehicle.inv_acc_rej')}}</span>
                                                @elseif($invoice->is_accounting_approved && $invoice->is_finance_approved === null)
                                                    <span class="label label-primary font-15 bold">{{__('vms::vehicle.inv_wait_fin_mng')}}</span>
                                                @elseif(!$invoice->is_finance_approved)
                                                    <span class="label label-danger font-15 bold">{{__('vms::vehicle.inv_fin_mng_rej')}}</span>
                                                @elseif($invoice->is_finance_approved)
                                                    <span class="label label-success font-15 bold">{{__('vms::vehicle.inv_fin_mng_aprv')}}</span>
                                                @endif
                                            </td>
                                            {{--<td>
                                                @if($invoice->is_saved)
                                                    <span class="label label-success font-15 bold">{{__('vms::vehicle.saved')}}</span>
                                                    @else
                                                    <span class="label label-default font-15 bold">{{__('vms::vehicle.under_construction')}}</span>
                                                @endif
                                            </td>--}}
                                            <td>{{$invoice->invoice_notes}}</td>
                                            <td>{{$invoice->user->name}}</td>
                                            <td>{{$invoice->created_at}}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/PurchaseInvoices/{{$invoice->id}}" target="_blank">
                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-folder-open"></i>
                                                    </button>
                                                </a>
                                                <a href="{{url('/vms')}}/PurchaseInvoices/{{$invoice->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <a href="{{url('/vms')}}/PurchaseInvoices/{{$invoice->id}}/download" target="_blank">
                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-download"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/PurchaseInvoices/{{$invoice->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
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
    <!-- /DataTable Row -->


    <!-- Issue Free Material Modal -->
    <div id="modal_add_store_supplier" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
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


@section('addScripts')
    <script>
        $(document).ready(function(){

            $('input.txt_date_input').datetimepicker({
                format: 'YYYY-MM-DD'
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

            $('button.frm_del_vClassification_submit').click(function(){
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

            $('i#add_store_supplier_btn').click(function () {
                $('div#modal_add_store_supplier').modal();
            });
        });
    </script>
@endsection
