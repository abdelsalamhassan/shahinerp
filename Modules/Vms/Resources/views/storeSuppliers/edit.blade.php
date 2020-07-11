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
                        <h6 class="panel-title txt-dark"> {{__('vms::vehicle.edit_material_supplier')}} </h6>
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
                            <form action="{{url('/vms')}}/StoreSuppliers/{{$storeSupplier->id}}" method="post">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.arabic_supplier_name')}}</label>
                                    <input name="supplier_name_ar" type="text" class="form-control input-sm" value="{{ $storeSupplier->supplier_name_ar }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.english_supplier_name')}}</label>
                                    <input name="supplier_name_en" type="text" class="form-control input-sm" value="{{ $storeSupplier->supplier_name_en }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.supplier_address')}}</label>
                                    <input name="supplier_address" type="text" class="form-control input-sm" value="{{ $storeSupplier->supplier_address }}" >
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.supplier_phone_number')}}</label>
                                    <input name="supplier_phone" type="text" class="form-control input-sm" value="{{ $storeSupplier->supplier_phone }}" >
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.save')}}</button>
                                    <a href="{{url('/vms')}}/StoreSuppliers" class="btn btn-default ml-10 btn-icon-anim">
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
