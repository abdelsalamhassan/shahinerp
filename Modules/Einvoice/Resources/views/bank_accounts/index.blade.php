@extends('layouts.main')

@section('pageContent')


@if (Auth::user()->hasPermission('Einvoice BankAccounts', 'Create'))
    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">Add New Bank Account</h6>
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
                        <form action="{{ url('/einvoice') }}/bank-accounts" method="POST">

                            @csrf
                            @method('POST')

                            <div class="row">
                                <div class="form-group col-md-4">
                                    <label>{{__('einvoice::einvoice.chooseBank')}}</label>
                                    <select name="bank_id" id="bank_id" required class="optional select2" required
                                        style="direction: ltr">
                                        <option value=""></option>
                                        @foreach ($banks as $bank) {}
                                            <option value="{{ $bank->id }}"
                                                {{ old('bank_id') == $bank->id ? 'selected' : '' }}>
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
                                                {{ old('company_id') == $company->id ? 'selected' : '' }}>
                                                {{ $company->name_ar }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="account_number">{{ __('einvoice::einvoice.account_number')}}</label>
                                    <input type="text" name="account_number" class="form-control input-sm"
                                        value="{{ old('account_number') }}">
                                </div>

                              <div class="form-group col-md-4">
                                <label for="account_iban">{{ __('einvoice::einvoice.account_iban')}}</label>
                                <input type="text" name="account_iban" class="form-control input-sm" value="{{ old('account_iban') }}">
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

@endif
    <div class="col-sm-12">

        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{ __('einvoice::einvoice.banks')}} </h6>
                </div>
                <div class="clearfix"></div>
            </div><br>

            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table id="datable_1"
                                class="table table-condensed table-hover table-bordered display txt-center">
                                <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('einvoice::einvoice.bank')}} </th>
                                        <th>{{ __('einvoice::einvoice.company')}} </th>
                                        <th>{{ __('einvoice::einvoice.account_number')}} </th>
                                        <th>{{ __('einvoice::einvoice.account_iban')}} </th>
                                        <th>{{ __('maintenance::maintenance.added_by')}} </th>
                                        <th>{{ __('einvoice::einvoice.options')}}</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($bankAccounts as $bank)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$bank->bank->name_ar}}</td>
                                            <td>{{$bank->company->name_ar}}</td>
                                            <td>{{$bank->account_number}}</td>
                                            <td>{{$bank->account_iban}}</td>
                                            <td>{{$bank->creator->name}}</td>


                                            <td>

                                               <a href="{{ url('/einvoice') }}/banck-accounts/{{ $bank->id }}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vClassification" method="post"
                                                    action="{{ url('/einvoice') }}/banck-accounts/{{ $bank->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button"
                                                        class="btn btn-danger btn-icon-anim btn-square btn-xsm destroy">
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


@stop

@section('addCustomScripts')
    <script>
        $(document).ready(function() {

            $('body').on('click', 'button.destroy', function() {
                var clickedButton = $(this);
                swal({
                    title: "هل تريد حقا حذف العنصر ؟",
                    text: "سيتم حذف العنصر نهائيا من النظام",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "حذف العنصر",
                    cancelButtonText: "إلغاء",
                    closeOnConfirm: false
                }, function(isConfirmed) {
                    if (isConfirmed) {
                        clickedButton.closest('form').submit();
                    } else {
                        return false;
                    }
                });
            });
        });
    </script>
@stop
