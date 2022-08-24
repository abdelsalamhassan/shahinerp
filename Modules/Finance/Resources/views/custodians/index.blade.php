@extends('layouts.main')

@section('pageContent')


        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('Add New Custodian')}}</h6>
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
                            <form action="{{route('custodians.index')}}" method="POST">
                                @csrf
                                @method('POST')
                                <div class="form-body">
                                    <div class="row">

                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left" for="employee_number">{{ __('Employee Number')}}</label>
                                            <input type="text" name="employee_number" class="form-control input-sm"
                                                   value="{{ old('employee_number') }}">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left" for="custodian_name_ar">{{ __('einvoice::einvoice.nameAr')}}</label>
                                            <input type="text" name="custodian_name_ar" class="form-control input-sm"
                                                   value="{{ old('custodian_name_ar') }}">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left" for="custodian_name_en">{{ __('einvoice::einvoice.nameEn')}}</label>
                                            <input type="text" name="custodian_name_en" class="form-control input-sm"
                                                   value="{{ old('custodian_name_en') }}">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left" for="phone_number">{{ __('Phone Number')}}</label>
                                            <input type="text" name="phone_number" class="form-control input-sm"
                                                   value="{{ old('phone_number') }}">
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
                    <h6 class="panel-title txt-dark">{{ __('einvoice::einvoice.services')}} </h6>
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
                                    <th>{{ __('Employee Number')}} </th>
                                    <th> {{ __('einvoice::einvoice.nameAr')}}</th>
                                    <th> {{ __('einvoice::einvoice.nameEn')}}</th>
                                    <th> {{ __('Phone Number')}}</th>
                                    <th> {{ __('einvoice::einvoice.options') }}</th>
                                </tr>
                                </thead>

                                <tbody>
                                @forelse($custodians as $custodian)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$custodian->employee_number}}</td>
                                        <td>{{$custodian->custodian_name_ar }}</td>
                                        <td>{{$custodian->custodian_name_en }}</td>
                                        <td>{{$custodian->phone_number}}</td>
                                        <td>
                                            <a href="{{ route('custodians.edit' , $custodian->id) }}">
                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                    <i class="fa fa-pencil"></i>
                                                </button>
                                            </a>
                                            <a href="{{ route('custodians.delete' , $custodian->id) }}">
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
