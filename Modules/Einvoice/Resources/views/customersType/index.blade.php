@extends('layouts.main')

@section('pageContent')

    @if (Auth::user()->hasPermission('Einvoice CustomerType', 'Create'))

        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Add New Customer Type</h6>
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
                            <form action="{{ url('/einvoice') }}/customersType" method="POST">
                                @csrf
                                @method('POST')

                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label> {{ __('einvoice::einvoice.chooseCompany') }}</label>
                                        <select name="company_id" id="company_id" required class="optional"
                                            style="direction: ltr">
                                            <option value=""></option>
                                            @foreach ($companies as $company) {}
                                                <option value="{{ $company->id }}"
                                                    {{ old('company_id') == $company->id ? 'selected' : '' }}>
                                                    {{ $company->name_ar }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-md-3">
                                        <label for="code"> {{ __('einvoice::einvoice.code') }}</label>
                                        <input type="text" name="code" class="form-control input-sm"
                                            value="{{ old('code') }}">
                                    </div>

                                    <div class="form-group col-md-3">
                                        <label for="name_ar"> {{ __('einvoice::einvoice.nameAr') }}</label>
                                        <input type="text" name="name_ar" class="form-control input-sm"
                                            value="{{ old('name_ar') }}">
                                    </div>


                                    <div class="form-group col-md-3">
                                        <label for="name_en"> {{ __('einvoice::einvoice.nameEn') }}</label>
                                        <input type="text" name="name_en" class="form-control input-sm"
                                            value="{{ old('name_en') }}">
                                    </div>

                                </div>


                                <div class="form-group pt-20 col-md-3">
                                    <button type="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button">
                                        {{ __('einvoice::einvoice.add') }}
                                    </button>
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
                    <h6 class="panel-title txt-dark">{{ __('einvoice::einvoice.customersType') }} </h6>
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
                                        <th> {{ __('einvoice::einvoice.company') }}</th>
                                        <th> {{ __('einvoice::einvoice.code') }}</th>
                                        <th> {{ __('einvoice::einvoice.nameAr') }}</th>
                                        <th> {{ __('einvoice::einvoice.nameEn') }}</th>
                                        <th>أضيف بواسطة</th>
{{--                                        <th> {{ __('einvoice::einvoice.options') }}</th>--}}
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($customers as $customer)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $customer->company->name_ar }}</td>
                                            <td>{{ $customer->code }}</td>
                                            <td>{{ $customer->name_ar }}</td>
                                            <td>{{ $customer->name_en }}</td>
                                             <td>{{$customer->creator->name}}</td>

<!--                                            <td>

                                                <a
                                                    href="{{ url('/einvoice') }}/customersType/{{ $customer->id }}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vClassification" method="post"
                                                    action="{{ url('/einvoice') }}/customersType/{{ $customer->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button"
                                                        class="btn btn-danger btn-icon-anim btn-square btn-xsm destroy">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>-->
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

            $('form').submit(function(e){
                $(this).find('button[type="submit"]').attr('disabled',true);
            });
            /*$('body').on('click', 'button.destroy', function() {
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
            });*/
        });
    </script>
@stop
