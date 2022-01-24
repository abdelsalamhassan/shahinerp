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
                        <h6 class="panel-title txt-dark">مسار الرحلة</h6>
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
                            <form action="{{url('/vms')}}/tripRoutes" method="post">
                                @csrf
                                <div class="form-group col-md-3">
                                    <label class="control-label mb-10 text-left" for="start_location"> موقع بداية الرحلة </label>
                                    <select name="start_location" id="start_location" class="select2 form-control optional" >
                                        <option value=""></option>
                                        @forelse($locations as $location)
                                            <option value="{{$location->id}}" @if($location->id == old('start_location')) selected @endif>{{$location->location_name_ar}}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label class="control-label mb-10 text-left" for="end_location"> موقع نهاية الرحلة </label>
                                    <select name="end_location" id="end_location" class="select2 form-control optional" >
                                        <option value=""></option>
                                        @forelse($locations as $location)
                                            <option value="{{$location->id}}" @if($location->id == old('start_location')) selected @endif>{{$location->location_name_ar}}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left" for="going_distance"> مسافة الذهاب</label>
                                    <input name="going_distance" id="going_distance" type="number" class="form-control input-sm" value="{{ old('going_distance') }}" required>
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left" for="incoming_distance"> مسافة الإياب</label>
                                    <input name="incoming_distance" id="incoming_distance" type="number" class="form-control input-sm" value="{{ old('incoming_distance') }}" required>
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left" for="total_distance"> المسافة الكلية </label>
                                    <input name="total_distance" id="total_distance"type="number" class="form-control input-sm" value="{{ old('total_distance') }}" required disabled>
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left" for="price_for_liter"> سعر اللتر </label>
                                    <input name="price_for_liter" id="price_for_liter" type="number" class="form-control input-sm" value="{{ old('price_for_liter') }}" required >
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left" for="consumption_rate">معدل الإستهلاك( لتر/كيلو ) </label>
                                    <input name="consumption_rate" id="consumption_rate" type="number" class="form-control input-sm" value="{{ old('consumption_rate') }}" required >
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left" for="total_liter"> إجمالى الليترات</label>
                                    <input name="total_liter" id="total_liter" type="number" class="form-control input-sm" value="{{ old('total_liter') }}" required disabled>
                                </div>
                                <div class="form-group col-md-3">
                                    <label class="control-label mb-10 text-left" for="normal_trip_cost"> تكلفة الرحلة العادية (16-20 طن) </label>
                                    <input name="normal_trip_cost" id="normal_trip_cost" type="number" class="form-control input-sm" 
                                    value="{{ old('normal_trip_cost') }}" required>
                                </div>
                                <div class="form-group col-md-3">
                                    <label class="control-label mb-10 text-left" for="extra_cost"> سعر الطن</label>
                                    <input name="extra_cost" id="extra_cost" type="number" class="form-control input-sm" value="{{ old('extra_cost') }}" required >
                                </div>  
                               
                                
                                <div class="form-group col-md-3">
                                    <label class="control-label mb-10 text-left" for="consumption_rate"> تكلفة إضافية (10%)</label>
                                    <input name="consumption_rate" id="consumption_rate" type="number" class="form-control input-sm" value="{{ old('consumption_rate') }}" required disabled>
                                </div>
                                <div class="form-group col-md-3">
                                    <label class="control-label mb-10 text-left" for="rounding"> التقريب(أقرب 5 ريال) </label>
                                    <input name="rounding" id="rounding" type="number" class="form-control input-sm" value="{{ old('rounding') }}" required disabled>
                                </div>
                                <div class="form-group col-md-3">
                                    <label class="control-label mb-10 text-left" for="total_cost"> إجمالى التكلفة</label>
                                    <input name="total_cost" id="total_cost" type="number" class="form-control input-sm" value="{{ old('total_cost') }}" required disabled>
                                </div>
    
                                <div class="form-group  pt-30 col-md-2">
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
                        <h6 class="panel-title txt-dark">مسار الرحلة</h6>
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
                                            <th>موقع بداية الرحلة</th>
                                            <th>موقع نهاية الرحلة</th>
                                            <th>مسافة الذهاب</th>
                                            <th>مسافة الإياب</th>
                                            <th>المسافة الكلية</th>
                                            <th>سعر اللتر</th>
                                            <th>إجمالى الليترات</th>
                                            <th>معدل الاستهلاك</th>
                                            <th> (10%)تكلفة إضافية</th>
                                            <th>التقريب(أقرب 5 ريال)</th>
                                            <th>إجمالى التكلفة</th>
                                            <th>تكلفة الرحلة العادية (16-20 طن)</th>
                                            <th>{{__('vms::vehicle.added_by')}}</th>
                                            <th>{{__('vms::vehicle.options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($tripRoutes as $tripRoute)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>{{$tripRoute->user->name}}</td>
                                         
                                            <td>
                                                <a href="{{url('/vms')}}/tripRoutes/{{$tripRoute->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/tripRoutes/{{$tripRoute->id}}">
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
  
        $('#going_distance,#incoming_distance,#price_for_liter,#consumption_rate').change(function(){
                var going_distance        = parseFloat($('#going_distance').val());
                var incoming_distance     = parseFloat($('#incoming_distance').val());

                var price_for_liter       = parseFloat($('#price_for_liter').val());
                var consumption_rate       = parseFloat($('#consumption_rate').val());
                var total_distance        = parseFloat($('#total_distance').val());

                if(!isNaN(going_distance) && !isNaN(incoming_distance)){
                    $('#going_distance').val(going_distance.toFixed(2));
                    $('#incoming_distance').val(incoming_distance.toFixed(2));
                    $('#total_distance').val(parseFloat (going_distance + incoming_distance));
                  
                }
                // else{
                //     showError('{{__('vms::vehicle.error')}}','{{__('vms::vehicle.data_error')}}')
                // }
                if(!isNaN(price_for_liter) && !isNaN(consumption_rate) && !isNaN(total_distance)){
                    $('#price_for_liter').val(price_for_liter.toFixed(4));
                    var total_liter = $('#total_liter').val(parseFloat ((total_distance/consumption_rate)*price_for_liter).toFixed(2) );
                    var total_cost = $('#total_cost').val(  ( total_liter*1.1 ) );
                    //   var rounding = total_cost % 5 ;


                }
                // else{
                //     showError('{{__('vms::vehicle.error')}}','{{__('vms::vehicle.data_error')}}')
                // }
                // $('#consumption_rate').val(parseFloat ($(('#total_liter').val()*1.1) - $(('#total_liter').val())));
            });
        });
    </script>
@endsection