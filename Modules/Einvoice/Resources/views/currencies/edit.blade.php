@extends('layouts.main')

@section('pageContent')


    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">تعديل بيانات عملة</h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix"></div>
            </div>
            <div id="collapse_1" class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="form-wrap">
                        <form action="{{ url('/einvoice') }}/currencies/{{ $currency->id }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="form-group col-md-4">
                                    <label for="code_ar">{{ __('einvoice::einvoice.currencyAr') }}</label>
                                    <input type="text" name="code_ar" class="form-control input-sm"
                                        value="{{ $currency->code_ar}}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="name_ar"> {{ __('einvoice::einvoice.nameAr') }}</label>
                                    <input type="text" name="name_ar" class="form-control input-sm"
                                           value="{{ $currency->name_ar }}">
                                </div>
                                <div class="form-group col-md-2 pt-20 ">
                                    <label class="control-label text-right block pull-left">
                                        <ul>
                                            <li class="list-group-item node-permissions_treeview">
                                                <input name="is_default" type="checkbox" value="{{ $currency->is_default }}" @if ($currency->is_default) checked
                                                    
                                                @endif>
                                                {{ __('einvoice::einvoice.currencyDefault') }}
                                            </li>
                                        </ul>
                                    </label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-4">
                                    <label for="code_en"> {{ __('einvoice::einvoice.currencyEn') }}</label>
                                    <input type="text" name="code_en" class="form-control input-sm"
                                           value="{{ $currency->code_en }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="name_en"> {{ __('einvoice::einvoice.nameEn') }}</label>
                                    <input type="text" name="name_en" class="form-control input-sm"
                                        value="{{ $currency->name_en }}">
                                </div>
                                <div class="form-group pt-20  col-md-2">
                                    <button type="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button">
                                        تعديل
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @stop