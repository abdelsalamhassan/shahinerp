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
                        <form action="{{url('/vms')}}/tripRoutes/{{ $tripRoute->id }}" method="post"">
                            @csrf
                            @method('PUT')
                            <div class="form-group col-md-3">
                                <label class="control-label mb-10 text-left" for="start_location"> موقع بداية الرحلة </label>
                                <select name="start_location" id="start_location" class="select2 form-control optional" >
                                    <option value=""></option>
                                    @forelse($locations as $location)
                                        <option value="{{$location->id}}" @if($location->id == $tripRoute->start_location) selected @endif>{{$location->location_name_ar  }}--{{ $location->city->city_name_ar }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-3">
                                <label class="control-label mb-10 text-left" for="end_location"> موقع نهاية الرحلة </label>
                                <select name="end_location" id="end_location" class="select2 form-control optional" >
                                    <option value=""></option>
                                    @forelse($locations as $location)
                                        <option value="{{$location->id}}" @if($location->id == $tripRoute->end_location) selected @endif>{{$location->location_name_ar}}--{{ $location->city->city_name_ar }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-2">
                                <label class="control-label mb-10 text-left" for="going_distance"> مسافة الذهاب</label>
                                <input name="going_distance" id="going_distance" type="number" class="form-control input-sm" value="{{ $tripRoute->going_distance }}" required>
                            </div>
                            <div class="form-group col-md-2">
                                <label class="control-label mb-10 text-left" for="incoming_distance"> مسافة الإياب</label>
                                <input name="incoming_distance" id="incoming_distance" type="number" class="form-control input-sm" value="{{ $tripRoute->incoming_distance }}" required>
                            </div>
                            <div class="form-group col-md-2">
                                <label class="control-label mb-10 text-left" for="total_distance"> المسافة الكلية </label>
                                <input name="total_distance" id="total_distance"type="number" class="form-control input-sm" value="{{ $tripRoute->total_distance }}" required readonly>
                            </div>
                            <div class="form-group col-md-3">
                                <label class="control-label mb-10 text-left" for="price_for_liter"> سعر اللتر </label>
                                <input name="price_for_liter" id="price_for_liter" type="number" step="0.01" class="form-control input-sm" value="{{ $tripRoute->price_for_liter }}" required >
                            </div>
                            <div class="form-group col-md-3">
                                <label class="control-label mb-10 text-left" for="consumption_rate">معدل الإستهلاك( لتر/كيلو ) </label>
                                <input name="consumption_rate" id="consumption_rate" type="number"step="0.01" class="form-control input-sm" value="{{ $tripRoute->consumption_rate }}" required >
                            </div>
                            <div class="form-group col-md-2">
                                <label class="control-label mb-10 text-left" for="extra_cost_value">نسبة القيمة الإضافية</label>
                                <input name="extra_cost_value" id="extra_cost_value" type="number" class="form-control input-sm" 
                                value="{{ $tripRoute->extra_cost_value }}" required >
                            </div>
                            <div class="form-group col-md-2">
                                <label class="control-label mb-10 text-left" for="total_liter"> إجمالى سعر الليترات</label>
                                <input name="total_liter" id="total_liter" type="number" class="form-control input-sm" value="{{ $tripRoute->total_liter }}" required readonly>
                            </div>
                            <div class="form-group col-md-2">
                                <label class="control-label mb-10 text-left" for="normal_trip_cost"> تكلفة الرحلة العادية (16-20 طن) </label>
                                <input name="normal_trip_cost" id="normal_trip_cost" type="number" class="form-control input-sm" 
                                value="{{ $tripRoute->normal_trip_cost }}" required>
                            </div>
                            <div class="form-group col-md-2">
                                <label class="control-label mb-10 text-left" for="extra_trip_cost"> سعر الطن</label>
                                <input name="extra_trip_cost" id="extra_trip_cost" type="number" class="form-control input-sm" step="0.01" value="{{ $tripRoute->extra_trip_cost }}" required >
                            </div>     
                            <div class="form-group col-md-3">
                                <label class="control-label mb-10 text-left" for="extra_cost"> تكلفة إضافية </label>
                                <input name="extra_cost" id="extra_cost" type="number" class="form-control input-sm" value="{{ $tripRoute->extra_cost }}" required readonly>
                            </div>
                            <div class="form-group col-md-3">
                                <label class="control-label mb-10 text-left" for="rounding_value"> التقريب(أقرب 5 ريال) </label>
                                <input name="rounding_value" id="rounding_value" type="number" class="form-control input-sm" value="{{ $tripRoute->rounding_value }}" required readonly>
                            </div>
                            <div class="form-group col-md-2">
                                <label class="control-label mb-10 text-left" for="total_cost"> إجمالى التكلفة</label>
                                <input name="total_cost" id="total_cost" type="number" class="form-control input-sm" value="{{ $tripRoute->total_cost }}" required readonly>
                            </div>

                            <div class="form-group  pt-30 col-md-2">
                                <button type="submit" class="btn btn-primary btn-icon-anim">تعديل</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /Form Row -->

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
          
            $('#going_distance,#incoming_distance,#price_for_liter,#consumption_rate,#extra_cost_value').change(function(){               
                var going_distance      = ($('#going_distance').val());
                var price_for_liter     = ($('#price_for_liter').val());
                var consumption_rate    = ($('#consumption_rate').val());
                var extra_cost_value    = ($('#extra_cost_value').val());

                calculateTrip(going_distance, price_for_liter, consumption_rate,extra_cost_value)
               
            });   
        });

        function calculateTrip(goingDistance, litrePrice, consumptionRate, extraCost){
            if(goingDistance.length > 0 ){
                let goingDistanceVal    = parseFloat(goingDistance)
                if(!isNaN(goingDistanceVal)){
                    let returnDist          = goingDistanceVal;
                    let totDistance         = parseFloat(returnDist+goingDistanceVal);
                    $('#going_distance').val(goingDistanceVal.toFixed(2));
                    $('#incoming_distance').val(returnDist.toFixed(2));
                    $('#total_distance').val(totDistance.toFixed(2));

                    if(litrePrice.length> 0 && consumptionRate.length> 0 && extraCost.length > 0 ){
                        let litrePriceVal       = parseFloat(litrePrice)
                        let consumptionRateVal  = parseFloat(consumptionRate)
                        let extraCostValue      = parseFloat(extraCost/100)

                        if(!isNaN(litrePriceVal) && !isNaN(consumptionRateVal)&& !isNaN(extraCostValue)){
                            let totDistanceLitersCost   = parseFloat((totDistance/consumptionRateVal)*litrePriceVal);
                            let totCostPlusTenPercent   = (totDistanceLitersCost*( 1 + extraCostValue) );
                            let rounding_value          = ( 5.00-(totCostPlusTenPercent)%5);
                            let costTenPercent          = (totDistanceLitersCost *extraCostValue );
                            let totalCost               = (parseFloat(totCostPlusTenPercent)+parseFloat(rounding_value));
                            // sadasasdasd
                            $('#total_liter').val(totDistanceLitersCost.toFixed(2));
                            $('#extra_cost').val(costTenPercent.toFixed(2));
                            $('#rounding_value').val(rounding_value.toFixed(2));
                            $('#total_cost').val(totalCost.toFixed(2));
                        }
                    }
                }
            }
        }
        
    </script>
@endsection