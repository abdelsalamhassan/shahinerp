@extends('layouts.main')

@section('pageContent')

    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{__('Add New Custody Type')}}</h6>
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
                        <form action="{{route('custodyTypes.index')}}" method="POST">
                            @csrf
                            @method('POST')
                            <div class="form-body">
                                <div class="row">

                                    <div class="form-group col-md-4">
                                        <label class="control-label mb-10 text-left" for="custody_type_name_ar">{{ __('نوع العهدة بالعربى')}}</label>
                                        <input type="text" name="custody_type_name_ar" class="form-control input-sm"
                                               value="{{ old('employee_number') }}">
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label class="control-label mb-10 text-left" for="custody_type_name_en">{{ __('نوع العهدة بالانجليزيه')}}</label>
                                        <input type="text" name="custody_type_name_en" class="form-control input-sm"
                                               value="{{ old('custody_type_name_en') }}">
                                    </div>

                                    <div class="form-group pt-30 col-md-2">
                                        <button type="submit"
                                                class="glyphicon glyphicon-plus btn btn-primary submit_button">{{ __('einvoice::einvoice.add')}}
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

    <div class="col-sm-12">

        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{ __('Custody Types')}} </h6>
                </div>
                <div class="clearfix"></div>
            </div>
            <br>
            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table id="datable_1"
                                   class="table table-condensed table-hover table-bordered display txt-center">
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                    <th> {{ __('einvoice::einvoice.nameAr')}}</th>
                                    <th> {{ __('einvoice::einvoice.nameEn')}}</th>
                                    <th> {{ __('einvoice::einvoice.options') }}</th>
                                </tr>
                                </thead>

                                <tbody>
                                @forelse($custodyTypes as $custodyType)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$custodyType->custody_type_name_ar}}</td>
                                        <td>{{$custodyType->custody_type_name_en }}</td>
                                        <td>
                                            <a href="{{ route('custodyTypes.edit' , $custodyType->id) }}">
                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                    <i class="fa fa-pencil"></i>
                                                </button>
                                            </a>
                                            <a href="{{ route('custodyTypes.delete' , $custodyType->id) }}">
                                                <button class="btn btn-danger btn-icon-anim btn-square btn-xsm">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </a>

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
        $(document).ready(function () {

            $('body').on('click', 'button.destroy', function () {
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
                }, function (isConfirmed) {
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
