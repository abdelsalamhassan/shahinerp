@extends('layouts.main')

@section('pageContent')

    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">تعديل بيانات حساب بنكى</h6>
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
                        <form action="{{ url('/einvoice') }}/bank-accounts/{{ $bankAccount->id }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="form-group col-md-4">
                                    <label>{{__('einvoice::einvoice.chooseBank')}}</label>
                                    <select name="bank_id" id="bank_id" required class="optional select2" required
                                        style="direction: ltr">
                                        <option value=""></option>
                                        @foreach ($banks as $bank) {}
                                            <option value="{{ $bank->id }}"
                                                {{ $bankAccount->bank_id == $bank->id ? 'selected' : '' }}>
                                                {{ $bank->name_ar }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label>{{__('einvoice::einvoice.chooseCompany')}}</label>
                                    <select name="company_id" id="company_id" required class="optional select2" required
                                        style="direction: ltr">
                                        <option value=""></option>
                                        @foreach ($companies as $company) {}
                                            <option value="{{ $company->id }}"
                                                {{ $bankAccount->company_id == $company->id ? 'selected' : '' }}>
                                                {{ $company->name_ar }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="account_number">{{ __('einvoice::einvoice.account_number')}}</label>
                                    <input type="text" name="account_number" class="form-control input-sm"
                                        value="{{ $bankAccount->account_number }}">
                                </div>

                              <div class="form-group col-md-4">
                                <label for="account_iban">{{ __('einvoice::einvoice.account_iban')}}</label>
                                <input type="text" name="account_iban" class="form-control input-sm" value="{{ $bankAccount->account_iban }}">
                              </div>
                              <div class="form-group pt-20 col-md-2">
                                    <button type="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button">{{ __('einvoice::einvoice.add')}}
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