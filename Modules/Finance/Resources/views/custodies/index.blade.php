@extends('layouts.main')


@section('pageContent')
    <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('إضافة بيان')}}</h6>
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
                            <form action="{{route('custodies.store')}}" method="post"
                                  enctype="multipart/form-data">
                                @csrf
                                <div class="form-body">
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label
                                                class="control-label mb-10 text-left">{{__('أمين العهدة')}}</label>
                                            <input name="custodian" id="custodian" type="text"
                                                   class="form-control input-sm" value="{{ old('custodian') }}"
                                                   required>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label
                                                class="control-label mb-10 text-left">{{__('نوع العهدة')}}</label>
                                            <input name="custody_type" id="custody_type" type="text"
                                                   class="form-control input-sm" value="{{ old('custody_type') }}"
                                                   required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label
                                                class="control-label mb-10 text-left">{{__('القيمة ')}}</label>
                                            <input name="total_price" id="total_price" type="text"
                                                   class="form-control input-sm" value="{{ old('total_price') }}"
                                                   required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label
                                                class="control-label mb-10 text-left">{{__('تاريخ البيان')}}</label>
                                            <input name="custody_date" id="custody_date" type="text"
                                                   class="form-control input-sm txt_date_input"
                                                   value="{{ old('custody_date') }}" required>
                                        </div>



                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('إضافة مرفق')}}</label>
                                            <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                                <div class="form-control" data-trigger="fileinput"><i
                                                        class="glyphicon glyphicon-file fileinput-exists"></i> <span
                                                        class="fileinput-filename"></span></div>
                                                <span
                                                    class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i
                                                        class="fa fa-upload"></i> <span
                                                        class="fileinput-new btn-text">{{__('vms::vehicle.choose_file')}}</span> <span
                                                        class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                                    <input type="file" name="custody_attachment" id="custody_attachment">
                                                </span><a href="#"
                                                          class="input-group-addon btn btn-danger btn-anim fileinput-exists"
                                                          data-dismiss="fileinput"><i class="fa fa-trash"></i><span
                                                        class="btn-text">{{__('vms::vehicle.delete')}}</span></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('الملاحظات')}}</label>
                                            <textarea name="custody_notes" class="form-control" rows="3" style="resize: none;">{{ old('custody_notes') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">
                                        <span>{{__('إضافة')}}</span> <i class="fa fa-plus"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('العهد')}}</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="datable_1"
                                       class="table table-condensed table-hover table-bordered display txt-center">
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>{{__('رقم البيان ')}}</th>
                                        <th>{{__('أمين العهدة')}}</th>
                                        <th>{{__('نوع العهدة')}}</th>
                                        <th>{{__('القيمة ')}}</th>
                                        <th>{{__('تاريخ البيان')}}</th>
                                        <th>{{__('الملاحظات ')}}</th>
                                        <th>{{__('أضيف بواسطة ')}}</th>
                                        <th>{{__('الخيارات')}}</th>

                                    </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($custodies as $custody)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$custody->custody_number}}</td>
                                            <td>{{$custody->custodian}}</td>
                                            <td>{{$custody->custody_type}}</td>
                                            <td>{{$custody->total_price}}</td>
                                            <td>{{$custody->custody_date}}</td>
                                            <td>{{$custody->custody_notes}}</td>
                                            <td>{{$custody->user->name}}</td>
                                            <td>
                                                <a href="{{route('custodies.show' ,$custody->id )}}"
                                                   target="_blank">
                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-folder-open"></i>
                                                    </button>
                                                </a>
                                                @if(! $custody->is_saved)
                                                    <a href="{{url('/finance')}}/custodies/{{$custody->id}}/edit">
                                                        <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-pencil"></i>
                                                        </button>
                                                    </a>
                                                @endif
                                                <a href="{{route('custodies.download',$custody->id)}}"
                                                   target="_blank">
                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-download"></i>
                                                    </button>
                                                </a>
                                                <a href="{{route('custodies.print',$custody->id)}}"
                                                   target="_blank">
                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-print"></i>
                                                    </button>
                                                </a>
                                                @if(! $custody->is_saved)
                                                <form class="inline-block frm_del_vClassification" method="post"
                                                      action="{{route('custodies.destroy',$custody->id)}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button"
                                                            class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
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
    </div>
    <!-- /DataTable Row -->

@endsection


@section('addScripts')
    <script>
        $(document).ready(function () {

            var today = new Date();
            today.setDate(today.getDate());
            $('input.txt_date_input').datetimepicker({
                format: 'YYYY-MM-DD',
                maxDate: today
            });


            $('button.frm_del_vClassification_submit').click(function () {
                var clickedButton = $(this);
                swal({
                    title: '{{__('vms::vehicle.delete_query')}}',
                    text: '{{__('vms::vehicle.delete_body')}}',
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: '{{__('vms::vehicle.delete_element')}}',
                    cancelButtonText: '{{__('vms::vehicle.cancel')}}',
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
@endsection
