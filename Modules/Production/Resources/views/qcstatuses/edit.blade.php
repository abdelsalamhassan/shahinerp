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
                        <h6 class="panel-title txt-dark">Edit Qc Status</h6>
                    </div>
                    <div class="pull-right">
                        <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix"></div>
                </div>

    <!-- Form Row -->
   
    <!-- /Form Row -->
    <div  id="collapse_1" class="panel-wrapper collapse in">
        <div  class="panel-body">
            <div class="form-wrap"> 

              <form action="{{route('qcstatuses.update' , ['id' =>$qcstatuse->id])}}" method="post" enctype="multipart/form-data">
               @csrf
               @method('PUT')
                  <div class="row">
                     <div class="form-group col-md-4">
                       <label class="control-label mb-10 text-left">{{__('Status Name Ar')}}</label>
                       <input type="text" name="status_name_ar" class="form-control" value="{{$qcstatuse->status_name_ar}}" />
               
                    </div>
                    <div class="form-group col-md-4">
                       <label class="control-label mb-10 text-left">{{__('Status Name En')}}</label>
                       <input type="text" name="status_name_en" class="form-control" value="{{$qcstatuse->status_name_en}}" />
                    </div>
                </div>
            
        

    {{-- </div> --}}
                 <div class="form-group">
                   <button type="submit" class="btn btn-primary btn-icon-anim mt-30">Update</button>
                 </div>
               </form>
           </div>
       </div>

    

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

