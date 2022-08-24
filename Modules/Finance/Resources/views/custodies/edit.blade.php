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
                            <form action="{{route('custodies.update' , $custody->id)}}" method="post"
                                  enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="form-body">
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label
                                                class="control-label mb-10 text-left">{{__('أمين العهدة')}}</label>
                                            <input name="custodian" id="custodian" type="text"
                                                   class="form-control input-sm" value="{{ $custody->custodian }}"
                                                   required>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label
                                                class="control-label mb-10 text-left">{{__('نوع العهدة')}}</label>
                                            <input name="custody_type" id="custody_type" type="text"
                                                   class="form-control input-sm" value="{{ $custody->custody_type }}"
                                                   required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label
                                                class="control-label mb-10 text-left">{{__('القيمة ')}}</label>
                                            <input name="total_price" id="total_price" type="text"
                                                   class="form-control input-sm" value="{{ $custody->total_price }}"
                                                   required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label
                                                class="control-label mb-10 text-left">{{__('تاريخ البيان')}}</label>
                                            <input name="custody_date" id="custody_date" type="text"
                                                   class="form-control input-sm txt_date_input"
                                                   value="{{ $custody->custody_date }}" required>
                                        </div>


                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left"> {{__('إضافة مرفق')}}</label>
                                            <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                                <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists">
                                                    </i> <span class="fileinput-filename"></span></div>
                                                <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i>
                                                    <span class="fileinput-new btn-text">{{__('maintenance::maintenance.choose')}}  </span>
                                                      <input type="file" name="item_image" value="{{old('item_image')}}" >
                                                        </span> <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput">
                                                    <i class="fa fa-trash"></i><span class="btn-text"> {{__('maintenance::maintenance.remove')}} </span></a>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('الملاحظات')}}</label>
                                            <textarea name="custody_notes" class="form-control" rows="3" style="resize: none;">{{ $custody->custody_notes }}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">
                                        <span>{{__('تعديل')}}</span> <i class="fa fa-plus"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->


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
        });
    </script>
@endsection
