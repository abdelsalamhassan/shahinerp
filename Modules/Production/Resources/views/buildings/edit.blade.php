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
                      <h6 class="panel-title txt-dark">Edit Building</h6>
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
                        {{-- <form action="{{route('building.update' , ['id'=>$building->id])}}" method="POST" enctype="multipart/form-data">
                          @csrf
                            <div class="form-group col-md-3">
                              <label for="exampleFormControlInput1">Building Name</label>
                              <input type="text" name = "title" value="{{$building->name}}" class="form-control" >
                            </div>
                            <div class="form-group col-md-3">
                              <label for="exampleFormControlInput1">Zone Name</label>
                              <input type="text" name = "title" value="{{$building->zone->name}}" class="form-control" >
                            </div>
                            <div class="form-group">
                              <label for="exampleFormControlTextarea1">Content</label>
                              <textarea name="content"  class="form-control"  rows="3">{{$post->content}}</textarea>
                            </div>
                            <div class="form-group col-md-2 mt-20">
                              <button class="btn btn-primary" type="submit">Save</button> 
                            </div>
                          </form> --}}

                          <form action="{{route('building.update' , ['id' =>$building->id])}}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('put')
                            <div class="row">
                              <div class="form-group col-sm-4">
                                  <label class="control-label mb-10 text-left">{{__('Select Job')}}</label>
                                  <select  class="select2" required name="job_id" id="job_id">
                                  @foreach ($jobs as $item)
                                      <option value="{{$item->id}}" @if($building->zone->job->id==$item->id) selected @endif>{{$item->contract->Name}}</option>
                                  @endforeach
                                  </select>
                              </div>
                          </div>
                          <div class="row">
                              <div class="form-group col-md-4">
                                  <label class="control-label mb-10 text-left">{{__('Select Zone')}}</label>
                                  <select  class="select2" required name="zone_id" id="zone_id">
                                  @foreach ($zones as $item)
                                      <option value="{{$item->id}}" @if($building->zone->id==$item->id) selected @endif>{{$item->name}}</option>
                                  @endforeach
                                  </select>
                              </div>
                          </div>
                          <div class="row">
                              <div class="form-group col-md-4">
                                  <label class="control-label mb-10 text-left">{{__('Building Name')}}</label>
                                  <input type="text" name="name" class="form-control" value="{{$building->name}}" />
                              </div>
                          </div>
                        
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary btn-icon-anim mt-30">Save</button>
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
    $(document).ready(function(){
        $('#job_id').change(function() {
            var job_id = $(this).val();
            $("#zone_id").empty();
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('zones.byJob')}}",
                dataType: 'json',
                type: 'POST',
                data: {
                    id: job_id,
                },
                beforeSend: function() {
                    blockElement($('body'));
                },
                success: function(res) {
                    $.each(res, function(key, value) {
                        $('#zone_id').append($("<option/>", {
                            value: value.id,
                            text: value.name,
                        }));
                    });
                },
                error: function() {
                    showError('error','Unexpected error occurred');
                },
                complete:function(){
                    $('body').unblock();
                }
            });
        });
    });
</script>
@endsection
