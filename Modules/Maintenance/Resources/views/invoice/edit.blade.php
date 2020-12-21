@extends('layouts.main')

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
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.edit_invoice_elements')}}</h6>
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
                            <form action="{{url('/maintenance')}}/Invoices/{{$purchaseInvoice->id}}" method="post" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="form-body">
                                    <div class="row">
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.invoice_number')}}</label>
                                            <input name="invoice_number" id="invoice_number" type="text" class="form-control input-sm" value="{{ $purchaseInvoice->invoice_number }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.invoice_date')}}</label>
                                            <input name="invoice_date" id="invoice_date" type="text" class="form-control input-sm txt_date_input" value="{{ $purchaseInvoice->invoice_date }}" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.supplier')}}</label>
                                            <select name="supplier_id" id="supplier_id" required class="select2" style="direction: ltr">
                                                <option value="">Choose Supplier</option>

                                                @forelse($suppliers as $supplier)
                                                    <option value="{{$supplier->id}}" @if($supplier->id == $purchaseInvoice->supplier_id) selected @endif>{{$supplier->supplier_name_en}}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.attachment')}}</label>
                                            <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                                <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                                <span class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_file')}}</span> <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                                    <input type="file" name="invoice_attachment" id="invoice_attachment">
                                                </span><a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> {{__('vms::vehicle.delete')}}</span></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6 pull-left">
                                            <label class="form-group  mb-20 pull-left col-sm-3 control-label" > {{__('maintenance::maintenance.discounted')}}</label>
                                            <div class="form-group  pull-left" style="direction:rtl !important; ">
                                                <label for="discounted"> {{__('maintenance::maintenance.hasDiscount')}}  </label>
                                                <input name="discounted" id="discounted" type="checkbox"  value ="1" class="js-switch js-switch-1"  data-color="#76c880" {{ $purchaseInvoice->is_discounted ? 'checked' : ''}} />
                                                <label for="discounted">{{__('maintenance::maintenance.noDiscount')}} </label>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-3 discount hide">
                                            <label class="control-label mb-6">{{__('maintenance::maintenance.discount')}}</label>
                                            <input name="discount" id="discount" type="text" step="0.0001"  class="form-control input-sm" value="{{ old('discount',$purchaseInvoice->discount) ? old('discount',$purchaseInvoice->discount) : 0  }}" >
                                        </div>

                                    </div>

                                    <div class="row">
                                        <div class="form-group col-md-6 pull-left">
                                            <label class="form-group  mb-20 pull-left col-sm-3 control-label" > {{__('maintenance::maintenance.taxed')}}</label>
                                            <div class="form-group  pull-left" style="direction:rtl !important; ">
                                                <label for="taxed"> {{__('maintenance::maintenance.hasTaxes')}}  </label>
                                                <input name="taxed" id="taxed" type="checkbox"  value ="1" class="js-switch js-switch-1"  data-color="#76c880" {{ $purchaseInvoice->is_vated ? 'checked' : ''}} />
                                                <label for="taxed">{{__('maintenance::maintenance.noTaxes')}} </label>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-6 tax hide">
                                            <label class="control-label mb-6">{{__('maintenance::maintenance.taxes')}}</label>
                                            <select name="tax[]" id="tax" class="select2 select2-multiple hide" multiple="multiple" data-placeholder="Choose">
                                                @forelse($taxes as $key=>$value)
                                                
                                                <optgroup label="{{$key}}">
                                                    @forelse($value as $tax)
                                                <option value="{{$tax->id}}" tax="{{$tax->tax}}" type="{{$tax->tax_type}}" {{ collect(old('tax'))->contains($tax->id) ? 'selected':'' }} {{ $purchaseInvoice->invoiceTaxes->contains($tax->id) ? 'selected':'' }}>{{$tax->tax}}{{$key == "Percentage" ? "%" : "SAR"}}-{{$tax->ar_name}}-{{$tax->en_name}}</option>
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

                                            <textarea name="invoice_notes" id="invoice_notes" class="form-control" rows="3" style="resize: none;">{{ $purchaseInvoice->invoice_notes }}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.save')}}</button>
                                    <a href="{{url('/maintenance')}}/Invoices" class="btn btn-default ml-10 btn-icon-anim">
                                        {{__('vms::vehicle.cancel')}}
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->
@endsection

@section('addCustomScripts')
    <script>
        $(document).ready(function(){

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

        });
    </script>
@endsection
