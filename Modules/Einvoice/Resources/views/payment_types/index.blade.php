@extends('layouts.main')

@section('pageContent')

    @if (Auth::user()->hasPermission('Einvoice IdentifierTypes', 'Create'))

        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark"> {{ __('einvoice::einvoice.addNewpaymentType') }}  </h6>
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
                            <form action="{{ url('/einvoice') }}/paymentTypes" method="POST">
                                @csrf
                                @method('POST')

                                <div class="row">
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

                                <div class="form-group pt-20 col-md-3">
                                    <button type="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button">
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
                    <h6 class="panel-title txt-dark">{{ __('einvoice::einvoice.paymentType') }} </h6>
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
                                        <th> {{ __('einvoice::einvoice.nameAr') }}</th>
                                        <th> {{ __('einvoice::einvoice.nameEn') }}</th>
                                        <th> {{ __('أضيف بواسطة') }}</th>
                                         <th> {{ __('توقيت الإضافة')}}</th>
                                         <th> {{ __('einvoice::einvoice.options') }}</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($paymentTypes as $paymentType)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $paymentType->name_ar }}</td>
                                            <td>{{ $paymentType->name_en }}</td>
                                            <td>{{$paymentType-> creator->name}}</td>
                                            <td style="direction: ltr;">{{$paymentType->created_at}}</td>
                                            <td>
                                                @if(Auth::user()->groups()->where('group_name','System Administrator')->count())
                                                <a href="{{url('/einvoice')}}/paymentTypes/{{$paymentType->id}}/edit">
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
