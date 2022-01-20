@extends('layouts.main')

@section('pageContent')

        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">تعديل بيانات مندوب</h6>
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
                            <form action="{{ url('/einvoice') }}/salesmen/{{ $salesman->id }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row">

                                    <div class="form-group col-md-3">
                                        <label>{{ __('einvoice::einvoice.chooseCompany') }}</label>
                                        <select name="company_id" id="company_id" required class="select2"
                                            style="direction: ltr">
                                            @foreach ($companies as $company) {}
                                                <option value="{{ $company->id }}"
                                                    {{ $salesman->company_id == $company->id ? 'selected' : '' }}>
                                                    {{ $company->name_ar }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-md-3">
                                        <label for="code">{{ __('einvoice::einvoice.salesCode') }} </label>
                                        <input type="text" name="code" class="form-control input-sm"
                                            value="{{ $salesman->code }}">
                                    </div>



                                    <div class="form-group col-md-3">
                                        <label for="name_ar">{{ __('einvoice::einvoice.nameAr') }}</label>
                                        <input type="text" name="name_ar" class="form-control input-sm"
                                            value="{{ $salesman->name_ar }}">
                                    </div>

                                    <div class="form-group col-md-3">
                                        <label for="name_en">{{ __('einvoice::einvoice.nameEn') }}</label>
                                        <input type="text" name="name_en" class="form-control input-sm"
                                            value="{{ $salesman->name_en }}">
                                    </div>

                                </div>
                                <div class="form-group pt-20 col-md-2">
                                    <button type="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button">
                                        تعديل
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

@stop
