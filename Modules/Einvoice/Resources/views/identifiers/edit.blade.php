@extends('layouts.main')

@section('pageContent')


        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">إضافة معرف آخر</h6>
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
                            <form action="{{ url('/einvoice') }}/identifiers/{{ $identifier->id }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label>نوع الجهة المعرف</label>
                                        <select name="identifier_type_id" id="identifier_type_id" required
                                            class="optional" style="direction: ltr">
                                            <option value=""></option>
                                            @foreach ($idTypes as $idType) {}
                                                <option value="{{ $idType->id }}"
                                                    {{ $identifier->identifier_type_id == $idType->id ? 'selected' : '' }}>
                                                    {{ $idType->name_ar }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label>{{ __('einvoice::einvoice.addressable_type') }}</label>
                                        <select name="identifirable_type" id="identifirable_type" class="optional"
                                            style="direction: ltr">
                                            <option value=""></option>

                                            @if (Auth::user()->groups()->where('group_name', 'System Administrator')->count())
                                            <option value="Company" {{ $identifier->identifirable_type == 'Company' ? ' selected':''}}>{{ __('einvoice::einvoice.Company') }}</option>
                                                <option value="Customer" {{ $identifier->identifirable_type == 'Customer' ? ' selected':''}}>{{ __('einvoice::einvoice.Customer') }}</option>
                                            @elseif(Auth::user()->invoicedCompanies)
                                            <option value="Customer" {{ $identifier->identifirable_type == 'Customer' ? ' selected':''}}>{{ __('einvoice::einvoice.Customer') }}</option>
                                            @endif

                                        </select>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label>{{ __('الجهة المعنونة') }}</label>
                                        <select name="identifirable_id" id="identifirable_id" class="optional"
                                            style="direction: ltr">
                                            <option value="{{$identifier->identifirable_id}}">{{ $identifier->identifirable->name_ar }}</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="value">القيمة</label>
                                        <input type="text" name="value" class="form-control input-sm"
                                            value="{{ $identifier->value }}">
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

@section('addCustomScripts')
    <script>
        $(document).ready(function() {
            $(document).on('change', '#identifirable_type', function() {
                var identifirable_type = $("#identifirable_type").val();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ url('/einvoice') }}/identifiers/type",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        identifirable_type: identifirable_type,
                    },
                    success: function(res) {
                        $("#identifirable_id").empty();
                        $.each(res, function(key, value) {
                            $('#identifirable_id').append($("<option/>", {
                                value: value.id,
                                text: value.name_ar,
                            }));
                        });
                    },
                    error: function() {

                    }
                });
            });

        });
    </script>
@stop
