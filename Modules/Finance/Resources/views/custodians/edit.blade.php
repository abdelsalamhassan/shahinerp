@extends('layouts.main')

@section('pageContent')


    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{__('Add New Custodian')}}</h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1"
                       aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix"></div>
            </div>
            <div id="collapse_1" class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="form-wrap">
                        <form action="{{route('custodians.update',$custodian->id)}}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="form-body">
                                <div class="row">

                                    <div class="form-group col-md-4">
                                        <label class="control-label mb-10 text-left" for="employee_number">{{ __('Employee Number')}}</label>
                                        <input type="text" name="employee_number" class="form-control input-sm"
                                               value="{{ $custodian->employee_number }}">
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label class="control-label mb-10 text-left" for="custodian_name_ar">{{ __('einvoice::einvoice.nameAr')}}</label>
                                        <input type="text" name="custodian_name_ar" class="form-control input-sm"
                                               value="{{ $custodian->custodian_name_ar }}">
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label class="control-label mb-10 text-left" for="custodian_name_en">{{ __('einvoice::einvoice.nameEn')}}</label>
                                        <input type="text" name="custodian_name_en" class="form-control input-sm"
                                               value="{{ $custodian->custodian_name_en }}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="control-label mb-10 text-left" for="phone_number">{{ __('Phone Number')}}</label>
                                        <input type="text" name="phone_number" class="form-control input-sm"
                                               value="{{ $custodian->phone_number }}">
                                    </div>
                                    <div class="form-group pt-30 col-md-2">
                                        <button type="submit"
                                                class="glyphicon glyphicon-plus btn btn-primary submit_button">{{ __('Edit')}}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@stop

