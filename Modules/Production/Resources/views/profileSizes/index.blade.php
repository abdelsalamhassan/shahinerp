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
                        <h6 class="panel-title txt-dark">Adding New ProfileNames</h6>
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

                            @include('production::profileSizes.add')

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
                        <h6 class="panel-title txt-dark">All Jobs</h6>
                    </div>
                    <div style="text-align:center;">
                        <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#profileSizeModal" >
                            {{__('production::production.Add Profile Size')}}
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
                                        <th>Profile Size</th>
                                        <th>{{__('production::production.Created By')}}</th>
                                        <th>{{__('production::production.Created At')}}</th>
                                        <th>{{__('production::production.Options')}}</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($profileSizes as $profileSize)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$profileSize->name}}</td>
                                            <td>{{$profileSize->user->name}}</td>
                                            <td>{{$profileSize->created_at}}</td>
                                            <td>
                                                <a href="{{route('profileSizes.edit',$profileSize->id)}}">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>

                                                <form class="inline-block frm_del_vtype" method="post" action="{{route('profileSizes.delete',$profileSize->id)}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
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
    <div class="modal fade" id="profileSizeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel"> Add Profile Size</h5>
            </div>
            <div  class="modal-body">
              <form id="jobForm" method="POST" role="form">
                  @csrf
                  <input type="hidden" name="jobId" id="jobId" class="form-control"
                  value="0">
                  <div class="form-group col-md-4" style="width: 500px !important;">
                    <label class="control-label mb-10 text-left">{{__('Profile Size')}}</label>
                    <input type="text" name="name" class="form-control"  placeholder="Enter your ProfileSize Here!" required style="width: 100% !important;">
                </div>
        
              </form>
            </div>
            <div class="modal-footer">
                <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('production::production.Close')}}</button>
                <button id="saveProfileSize" class="btn btn-primary btn-icon-anim ">{{__('production::production.Save')}}</button>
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
        });
    </script>
@endsection
