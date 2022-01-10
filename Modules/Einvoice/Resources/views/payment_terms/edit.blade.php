@extends('layouts.main')

@section('pageContent')

        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark"> تعديل شرط دفع جديد</h6>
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
                            <form action="{{ url('/einvoice') }}/paymentTerms/{{ $term->id }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label> إختر طريقة دفع </label>
                                        <select name="payment_type_id" id="payment_type_id" required
                                            class="optional" style="direction: ltr">
                                            <option value=""></option>
                                            @foreach ($payment_types as $payment_type) {}
                                                <option value="{{ $payment_type->id }}"
                                                    {{ $term->payment_type_id == $payment_type->id ? 'selected' : '' }}>
                                                    {{ $payment_type->name_ar }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="name_ar"> {{ __('einvoice::einvoice.nameAr') }}</label>
                                        <input type="text" name="name_ar" class="form-control input-sm"
                                            value="{{ $term->name_ar}}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="name_en"> {{ __('einvoice::einvoice.nameEn') }}</label>
                                        <input type="text" name="name_en" class="form-control input-sm"
                                            value="{{ $term->name_en }}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="days"> الأيام</label>
                                        <input type="text" name="days" class="form-control input-sm"
                                            value="{{ $term->days }}">
                                    </div>

                                    <div class="form-group pt-20 col-md-4">
                                        <button type="submit"
                                            class="glyphicon glyphicon-plus btn btn-primary submit_button">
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


