@extends('layouts.main')

@section('pageContent')

    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">Add New Piece </h6>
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
                        <form action="{{url('/production')}}/singlePiece" method="POST" >
                            @csrf
                            @method('POST')
                            <div class="form-body">
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{__('Job Number')}}</label>
                                        <select name="job_id" id="job_id" class="optional" required>
                                            <option value=""></option>
                                            @forelse($jobs as $job)
                                                <option value="{{$job->id}}" @if($job->id == old('job_id')) selected @endif>{{ $job->contract->Name }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{__('Zone Name')}}
                                            <i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;" title="Add Zone" id="add_zone_btn"></i>
                                        </label>
                                            <select name="zone_id" id="zone_id" class="optional" required>
                                                <option value=""></option>
                                                @forelse($zones as $zone)
                                                    <option value="{{$zone->id}}" @if($zone->id == old('zone_id')) selected @endif>{{ $zone->name }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                    </div>
                                    <div class="form-group  col-md-3">
                                        <label class="control-label mb-10 text-left">{{__('Building Name')}}
                                            <i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;" title="Add Profile Name" id="add_building_btn"></i>
                                        </label>
                                        <select name="building_id" id="building_id" class="optional" required>
                                            <option value=""></option>
                                            @forelse($buildings as $building) {}
                                                <option value="{{$building->id}}" @if($building->id == old('building_id')) selected @endif>{{ $building->name }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>

                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">{{__('Mark Name')}}</label>
                                            {{-- <input id="name" name="mark_name" type="text" class="form-control input-sm" value="{{ old('mark_name') }}" required>       --}}
                                            <select name="piece_mark_id" id="piece_mark_id" class="optional" required>
                                                <option value=""></option>
                                                @forelse($pieceMarks as $pieceMark)
                                                    <option value="{{$pieceMark->id}}" @if($pieceMark->id == old('piece_mark_id')) selected @endif>{{ $pieceMark->name }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        {{-- <div class="form-group col-md-6">
                                            <label class="control-label mb-10 text-left">{{__('Mark Name')}}</label>
                                            <select name="mark_id" id="mark_id" class="optional" required>
                                                <option value=""></option>
                                                @forelse($pieceMarks as $pieceMark)
                                                    <option value="{{$pieceMark->id}}" @if($pieceMark->id == old('mark_id')) selected @endif>
                                                        Name : {{ $pieceMark->name }} -- 
                                                        Length : {{ $pieceMark->length }} -- 
                                                        Area : {{ $pieceMark->area }} -
                                                        Weight : {{ $pieceMark->weight }} 
                                                    </option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div> --}}
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">{{__('Quantity (Piece)')}}</label>
                                            <input id="quantity" name="quantity" type="number" min="1" step="1" class="form-control input-sm" value="{{ old('quantity')}}" required>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">{{__('Profile Name')}}
                                                <i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;" title="Add Profile Name" id="add_profile_name_btn"></i>
                                            </label>
                                            <select name="profile_name_id" id="profile_name_id" class="optional" required>
                                                <option value=""></option>
                                                @forelse($profileNames as $profile)
                                                    <option value="{{$profile->id}}" @if($profile->id == old('profile_name_id')) selected @endif>{{ $profile->name }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">{{__('Profile Size')}}
                                                <i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;" title="Add Profile Size" id="add_profile_size_btn"></i>
                                            </label>
                                            <select name="profile_size_id" id="profile_size_id" class="optional" required>
                                                <option value=""></option>
                                                @forelse($profileSizes as $size)
                                                    <option value="{{$size->id}}" @if($size->id == old('profile_size_id')) selected @endif>{{ $size->name }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">{{__('Lenght (mm/Piece)')}}</label>
                                            <input id="length" name="length" type="number" min="1" step="1" class="form-control input-sm" value="{{ old('length')}}" required>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">{{__('Area (M2/Piece)')}}</label>
                                            <input id="area" name="area" type="number" min="0.01" step="0.01" class="form-control input-sm" value="{{ old('area')}}" required>
                                        </div>
                                    
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">{{__('Weight (KG/Piece)')}}</label>
                                            <input id="weight" name="weight" type="number" min="0.01" step="0.01" class="form-control input-sm" value="{{ old('weight') }}" required>
                                        </div>
                                       
                                    </div>
                                
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label class="control-label mb-10 text-left">Notes</label>
                                        <textarea name="tekla_file_notes" id="tekla_file_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-2">
                                        <div class="form-actions">
                                            <div class="form-group mt-30 mr-30">
                                                <button type="submit" class="btn btn-primary btn-icon btn-icon-anim"><span> Add Piece </span> </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
                                 {{--Start  Index --}}
    <div class="col-sm-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark"> Pieces </h6>
                </div>
                <div class="clearfix"></div>
            </div><br>
            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                   
                                </tr>
                                </thead>

                                <tbody>
                                {{-- @forelse()
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        
                                @empty
                                @endforelse --}}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

  {{-----------   Zone Modal  ---------------}}
 <div id="modal_add_zone" class="modal fade"  role="dialog" aria-labelledby="myModalLabel"
    aria-hidden="true" style="display: none;">
   <div class="modal-dialog modal-lg">
       <div class="modal-content">
           <div class="modal-header">
               <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
               <h5 class="modal-title">Add New Zone</h5>
           </div>
           <div class="modal-body">
               <div class="form-wrap">
                   @include('production::zones.add')
               </div>
           </div>
           <div class="modal-footer">
               <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           </div>
       </div>
   </div>
</div>
  {{-----------   Building Modal  ---------------}}
 <div id="modal_add_building" class="modal fade"  role="dialog" aria-labelledby="myModalLabel"
    aria-hidden="true" style="display: none;">
   <div class="modal-dialog modal-lg">
       <div class="modal-content">
           <div class="modal-header">
               <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
               <h5 class="modal-title">Add New Building</h5>
           </div>
           <div class="modal-body">
               <div class="form-wrap">
                   @include('production::buildings.addForm')
               </div>
           </div>
           <div class="modal-footer">
               <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           </div>
       </div>
   </div>
</div>
  {{-----------   Profile Name Modal  ---------------}}
 <div id="modal_add_profile_name" class="modal fade"  role="dialog" aria-labelledby="myModalLabel"
    aria-hidden="true" style="display: none;">
   <div class="modal-dialog modal-lg">
       <div class="modal-content">
           <div class="modal-header">
               <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
               <h5 class="modal-title">Add New Profile Name</h5>
           </div>
           <div class="modal-body">
               <div class="form-wrap">
                   @include('production::profileNames.add')
               </div>
           </div>
           <div class="modal-footer">
               <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           </div>
       </div>
   </div>
</div>
   {{-----------   Profile Size Modal  ---------------}}
 <div id="modal_add_profile_size" class="modal fade"  role="dialog" aria-labelledby="myModalLabel"
    aria-hidden="true" style="display: none;">
   <div class="modal-dialog modal-lg">
       <div class="modal-content">
           <div class="modal-header">
               <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
               <h5 class="modal-title">Add New Profile Size</h5>
           </div>
           <div class="modal-body">
               <div class="form-wrap">
                   @include('production::profileSizes.add')
               </div>
           </div>
           <div class="modal-footer">
               <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           </div>
       </div>
   </div>
</div>
@endsection

@section('addScripts')
    <script>
        $(document).ready(function(){
            $('body').on('click','button.destroy',function () {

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

            $('i#add_profile_name_btn').click(function () {
                $('div#modal_add_profile_name').modal();
            });
            $('i#add_profile_size_btn').click(function () {
                $('div#modal_add_profile_size').modal();
            });
            $('i#add_zone_btn').click(function () {
                $('div#modal_add_zone').modal();
            });
            $('i#add_building_btn').click(function () {
                $('div#modal_add_building').modal();
            });
        });
    </script>
@endsection
