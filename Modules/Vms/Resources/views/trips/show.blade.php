@extends('layouts.main')

{{-- @section('addStyles')
    <link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>
@endsection --}}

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
                        <h6 class="panel-title txt-dark">  إضافة تفاصيل الرحلة -- وزن الحمولة الكلى {{ $trip->total_weight }}</h6>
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
                            <form action="{{url('/vms')}}/trips/{{$trip->id}}/addTripItems" method="post">
                                @csrf
                                <div class="form-body">
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left"> رقم المشروع </label>
                                            <select name="project_id" id="project_id"style="direction: ltr">
                                                <option value="">-- Select Project --</option>
                                                {{-- @forelse($projects as $project)
                                                    <option value="{{$project->id}}" @if($project->id == old('project_id')) selected @endif>
                                                        {{ $project->project_number }}
                                                        </option>
                                                    @empty
                                                @endforelse --}}
                                            </select>
                                         
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left" for="cargo_weight">وزن الحمولة للمشروع</label>
                                            <input name="cargo_weight" id="cargo_weight" type="text"   class="form-control input-sm" value="{{ old('cargo_weight') }}">
                                        </div>
                                        <div class="form-group pt-30 mb-2">
                                            <button type="submit" class="btn btn-primary btn-icon btn-icon-anim">
                                                <span>إضافة</span>
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </div>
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
                        <h6 class="panel-title txt-dark"></h6>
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
                                        <th>رقم المشروع</th>
                                        <th>وزن الحمولة للمشروع</th>
                                        <th>تكلفة الحمولة للمشروع</th>
                                        <th>{{__('vms::vehicle.added_by')}}</th>
                                        <th>jتاريخ الإنشاء</th>
                                        <th>{{__('vms::vehicle.options')}}</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                        {{-- @if ($trip->tripItems > 0 ) --}}
                                        @forelse($trip->tripItems as $item)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{ @$item->project->project_number }}</td>
                                            <td>{{ $item->cargo_weight }}</td>
                                            <td>{{ $item->cargo_cost}}</td>
                                            <td>{{ $item->user->name }}</td>
                                            <td>{{ $item->created_at }}</td>
                                            <td>
                                              @if (!$trip->saved_by)
                                                    <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/trips/{{ $item->id }}/deleteItem">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                    @else
                                                        {{'--'}}
                                            @endif
                                            </td>
                                        </tr>
                                    @empty
                                    @endforelse
                                        {{-- @endif --}}
                                  
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <hr class="light-grey-hr" />
                        <h6>{{__('إجمالى قيمة الحمولة')}} {{$totalCostProject}} {{__('vms::vehicle.sar')}}</h6>
                        <hr class="light-grey-hr" />
                        <div class="row">
                        
                            @if (!$trip->saved_by)
                                <div class="col-sm-4 text-center">
                                    <form class="inline-block" style="width: 75%;" method="post" 
                                        action="{{url('/vms')}}/trips/{{$trip->id}}/save">
                                        @csrf
                                        <button type="submit" class="btn btn-primary btn-sm btn-icon btn-icon-anim">
                                            <span>حفظ</span>
                                            <i class="fa fa-floppy-o"></i>
                                        </button>
                                    </form>
                                </div>
                            @endif
                           
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /DataTable Row -->
   

   
@endsection

 @section('addCustomScripts')
 
    <script>
        var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
            $(document).ready(function(){

                $("#project_id").select2({
                    ajax: { 
                    url: "{{route('trips.getProject')}}",
                    type: "post",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                        _token: CSRF_TOKEN,
                        search: params.term // search term
                        };
                    },
                    processResults: function (response) {
                        return {
                        results: response
                        };
                    },
                    cache: true
                    }

                });

            });
   
        $(document).ready(function(){
            $('button.frm_del_vClassification_submit').click(function(){
                var clickedButton = $(this);
                swal({
                    title: "{{__('vms::vehicle.delete_query')}}",
                    text: "{{__('vms::vehicle.delete_body')}}",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "{{__('vms::vehicle.delete_element')}}",
                    cancelButtonText: "{{__('vms::vehicle.cancel')}}",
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
