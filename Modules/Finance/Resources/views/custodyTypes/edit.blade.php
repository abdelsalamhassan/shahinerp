@extends('layouts.main')

@section('pageContent')


    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{__('Edit Custody Type')}}</h6>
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
                        <form action="{{route('custodyTypes.update' , $custodyType->id)}}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="form-body">
                                <div class="row">

                                    <div class="form-group col-md-4">
                                        <label class="control-label mb-10 text-left" for="custody_type_name_ar">{{ __('نوع العهدة بالعربى')}}</label>
                                        <input type="text" name="custody_type_name_ar" class="form-control input-sm"
                                               value="{{ $custodyType->custody_type_name_ar }}">
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label class="control-label mb-10 text-left" for="custody_type_name_en">{{ __('نوع العهدة بالانجليزيه')}}</label>
                                        <input type="text" name="custody_type_name_en" class="form-control input-sm"
                                               value="{{ $custodyType->custody_type_name_en }}">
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


