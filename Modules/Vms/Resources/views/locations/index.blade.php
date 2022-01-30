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
                        <h6 class="panel-title txt-dark">المواقع</h6>
                    </div>
                    <div class="pull-right">
                        <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div  id="collapse_1" class="panel-wrapper collapse in">
                    <div  class="panel-body">
                        <div class="form-wrap">
                            <form action="{{url('/vms')}}/locations" method="post">
                                @csrf
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left" for="location_name_ar">الإسم بالعربى</label>
                                    <input name="location_name_ar" type="text" class="form-control input-sm" value="{{ old('location_name_ar') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left" for="location_name_en">الإسم بالإنجليزية</label>
                                    <input name="location_name_en" type="text" class="form-control input-sm" value="{{ old('location_name_en') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left" for="location_name_en"> إختر مدينة  </label>
                                    <select name="city_id" id="city_id" class="select2 form-control optional" >
                                        <option value=""></option>
                                        @forelse($cities as $city)
                                            <option value="{{$city->id}}" @if($city->id == old('city')) selected @endif>{{$city->city_name_ar}}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add')}}</button>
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
                        <h6 class="panel-title txt-dark">المواقع</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>الإسم بالعربى</th>
                                            <th>الإسم بالإنجليزية</th>
                                            <th>المدينة</th>
                                            <th>{{__('vms::vehicle.added_by')}}</th>
                                            <th>{{__('vms::vehicle.options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($locations as $location)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$location->location_name_ar}}</td>
                                            <td>{{$location->location_name_en}}</td>
                                            <td>{{$location->city->city_name_ar}}</td>
                                            <td>{{$location->user->name}}</td>
                                         
                                            <td>
                                                <a href="{{url('/vms')}}/locations/{{$location->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/locations/{{$location->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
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
@stop
@section('addScripts')
    <script>
        $(document).ready(function(){
            $('button.frm_del_vClassification_submit').click(function(){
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
                }, function(isConfirmed){
                    if(isConfirmed){
                        clickedButton.closest('form').submit();
                    }else{
                        return false;
                    }
                });
            });
        });
    </script>
@endsection