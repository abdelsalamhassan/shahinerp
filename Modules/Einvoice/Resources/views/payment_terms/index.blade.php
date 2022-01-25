@extends('layouts.main')

@section('pageContent')



    @if (Auth::user()->hasPermission('Einvoice Identifiers', 'Create'))
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark"> {{ __('einvoice::einvoice.addNewpayment_terms') }}</h6>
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
                            <form action="{{ url('/einvoice') }}/paymentTerms" method="POST">
                                @csrf
                                @method('POST')
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label> إختر طريقة دفع </label>
                                        <select name="payment_type_id" id="payment_type_id" required
                                            class="optional" style="direction: ltr">
                                            <option value=""></option>
                                            @foreach ($payment_types as $payment_type) {}
                                                <option value="{{ $payment_type->id }}"
                                                    {{ old('payment_type_id') == $payment_type->id ? 'selected' : '' }}>
                                                    {{ $payment_type->name_ar }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="name_ar"> {{ __('einvoice::einvoice.nameAr') }}</label>
                                        <input type="text" name="name_ar" class="form-control input-sm"
                                            value="{{ old('name_ar') }}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="name_en"> {{ __('einvoice::einvoice.nameEn') }}</label>
                                        <input type="text" name="name_en" class="form-control input-sm"
                                            value="{{ old('name_en') }}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="days"> الأيام</label>
                                        <input type="text" name="days" class="form-control input-sm"
                                            value="{{ old('days') }}">
                                    </div>

                                    <div class="form-group pt-20 col-md-4">
                                        <button type="submit"
                                            class="glyphicon glyphicon-plus btn btn-primary submit_button">
                                            {{ __('einvoice::einvoice.add') }}
                                        </button>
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
                    <h6 class="panel-title txt-dark">شروط الدفع </h6>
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
                                       <th>طريقة الدفع</th>
                                       <th> {{ __('einvoice::einvoice.nameAr') }}</th>
                                        <th> {{ __('einvoice::einvoice.nameEn') }}</th>
                                       <th>الأيام</th>
                                        <th> {{ __('أضيف بواسطة') }}</th>
                                        <th> {{ __('توقيت الإضافة')}}</th>
                                        <th> {{ __('einvoice::einvoice.options') }}</th>


                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($payment_terms as $payment_term)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $payment_term->paymentType->name_ar }}</td>
                                            <td>{{ $payment_term->name_ar }}</td>
                                            <td>{{ $payment_term->name_en }}</td>
                                            <td>{{ $payment_term->days }}</td>
                                            <td>{{ $payment_term->creator->name }}</td>
                                            <td style="direction: ltr;">{{$payment_term->created_at}}</td>
                                            <td>
                                                @if(Auth::user()->groups()->where('group_name','System Administrator')->count())
                                                <a href="{{url('/einvoice')}}/paymentTerms/{{$payment_term->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                @else
                                                    <i class="fa fa-pencil"></i>
                                                @endif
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


