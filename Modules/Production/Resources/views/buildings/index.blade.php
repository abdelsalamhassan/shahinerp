@extends('layouts.main')

@section('pageContent')
    <!-- Form Row -->
    {{-- <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Insert New Building</h6>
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
                            @include('production::buildings.addForm')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- /Form Row -->

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark"> {{__('production::production.All Buildings')}}</h6>
                    </div>
                    <div style="text-align:center;">
                        <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#jobModal" >
                            {{__('production::production.Add Building')}}
                        </button>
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
                                        <th>Building</th>
                                        <th>Zone</th>
                                        <th>Job</th>
                                        <th>Created By</th>
                                        <th>Created At</th>
                                        <th>Options</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                        @foreach($buildings as $item)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td style="direction: ltr;">{{$item->name}}</td>
                                            <td>{{$item->zone->name}}</td>
                                            <td>{{$item->zone->job->contract->Name}}</td>
                                            <td>{{$item->user->name}}</td>
                                            <td>{{$item->created_at}}</td>
                                            <td>
                                                <a href="{{route('building.edit',['id'=>$item->id])}}">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vtype" method="post" action="{{route('building.destroy',$item->id)}}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
                                   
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
    <div class="modal fade" id="jobModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel"> {{__('production::production.Insert New Building')}}</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div  class="modal-body">
              <form id="jobForm" method="POST" role="form">
                  @csrf
                  <div class="row">
                    <div style="width: 500px !important;"  class="form-group col-sm-4">
                        <label class="control-label mb-10 text-left">{{__('Select Job')}}</label>
                        <select  class="select2" required name="job_id" id="job_id" required style="width: 100% !important;">
                        @foreach ($jobs as $item)
                            <option value="{{$item->id}}">{{$item->contract->Name}}</option>
                        @endforeach
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div style="width: 500px !important;"  class="form-group col-md-4">
                        <label class="control-label mb-10 text-left">{{__('production::production.Select Zone')}}</label>
                        <select  class="select2" required name="zone_id" id="zone_id" required style="width: 100% !important;">
                        @foreach ($zones as $item)
                            <option value="{{$item->id}}">{{$item->name}}</option>
                        @endforeach
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div style="width: 500px !important;"  class="form-group col-md-4">
                        <label class="control-label mb-10 text-left">{{__('production::production.Building Name')}}</label>
                        <input type="text" name="name" class="form-control" style="width: 100% !important;" />
                    </div>
                </div>
            
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('production::production.Close')}}</button>
              <button id="saveJob" class="btn btn-primary btn-icon-anim ">{{__('production::production.Save')}}</button>
            </div>
          </div>
        </div>
      </div>
@endsection

@section('addScripts')
    <script>
        $(document).ready(function(){
            $('button.frm_del_vtype_submit').click(function(){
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
