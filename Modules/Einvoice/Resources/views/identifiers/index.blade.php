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
                            <form action="{{ url('/einvoice') }}/identifiers" method="POST">
                                @csrf
                                @method('POST')
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label>نوع المعرف</label>
                                        <select name="identifier_type_id" id="identifier_type_id" required
                                            class="optional" style="direction: ltr">
                                            <option value=""></option>
                                            @foreach ($idTypes as $idType) {}
                                                <option value="{{ $idType->id }}"
                                                    {{ old('identifier_type_id') == $idType->id ? 'selected' : '' }}>
                                                    {{ $idType->name_ar }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label>{{ __('نوع الجهة المعرفة') }}</label>
                                        <select name="identifirable_type" id="identifirable_type" class="optional"
                                            style="direction: ltr">
                                            <option value=""></option>

                                            @if (Auth::user()->groups()->where('group_name', 'System Administrator')->count())
                                                <option value="Company">{{ __('einvoice::einvoice.Company') }}</option>
                                                <option value="Customer">{{ __('einvoice::einvoice.Customer') }}</option>
                                            @elseif(Auth::user()->invoicedCompanies)
                                                <option value="Customer">{{ __('einvoice::einvoice.Customer') }}</option>
                                            @endif

                                        </select>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label>{{ __('الجهة المعرفة') }}</label>
                                        <select name="identifirable_id" id="identifirable_id" class="optional"
                                            style="direction: ltr">
                                            <option value=""></option>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="value">{{ __('قيمة المعرف') }}</label>
                                        <input type="text" name="value" class="form-control input-sm"
                                            value="{{ old('value') }}">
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
                    <h6 class="panel-title txt-dark">المعرفات الإضافية</h6>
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
                                        <th> نوع الجهة المعرف</th>
                                        <th> {{ __('نوع المعرف') }}</th>
                                        <th>
                                            {{ __('einvoice::einvoice.Company') }}
                                            / {{ __('einvoice::einvoice.Customer') }}
                                        </th>
                                        <th>القيمة</th>
                                        <th> {{ __('أضيف بواسطة') }}</th>
                                        <th> {{ __('توقيت الإضافة')}}</th>
                                        <th>{{ __('einvoice::einvoice.options') }}</th>


                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($identifiers as $identifier)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $identifier->identifierType->name_ar }}</td>
                                            <td>{{ $identifier->identifirable_type }}</td>
                                            <td>{{ $identifier->identifirable->name_ar }}</td>
                                            <td>{{ $identifier->value }}</td>
                                            <td>{{ $identifier->creator->name }}</td>
                                            <td style="direction: ltr;">{{$identifier->created_at}}</td>
                                            <td>
                                                @if(Auth::user()->groups()->where('group_name','System Administrator')->count())
                                                <a href="{{url('/einvoice')}}/identifiers/{{$identifier->id}}/edit">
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
