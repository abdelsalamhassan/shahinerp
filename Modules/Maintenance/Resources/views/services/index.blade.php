@extends('layouts.main')

@section('pageContent')

     <div class="col-sm-12">
          <div class="panel panel-default border-panel card-view">
               <div class="panel-heading">
                    <div class="pull-left">
                         <h6 class="panel-title txt-dark"> Maintenance Services </h6>
                    </div>
                    <div class="clearfix"></div>
               </div><br>
               <div>
                    <button class="btn btn-primary "><a href="services/create">Add new Service</a></button>
               </div>
               <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                         <div class="table-wrap">
                              <div class="table-responsive">
                                   <table id="datable_1" class="table table-condensed   txt-center" >
                                        <thead class="bg-primary txt-light">
                                        <tr>
                                             <th>#</th>
                                             <th>Service Name</th>
                                             <th>Service Description</th>
                                             <th>Service Notes</th>
                                             <th>{{__('maintenance::maintenance.options')}}</th>
                                        </tr>
                                        </thead>

                                        <tbody>
                                        @forelse($services as $service)
                                             <tr>
                                                  <td>{{$loop->iteration}}</td>
                                                  <td>{{$service->service_name}}</td>
                                                  <td>{{$service->service_description}}</td>
                                                  <td>{{$service->service_notes}}</td>
                                                  <td>
                                                       <a href="{{url('/maintenance')}}/services/{{$service->id}}/edit">
                                                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                                 <i class="fa fa-pencil"></i>
                                                            </button>
                                                       </a>
                                                      {{--<a href="{{url('/maintenance')}}/services/{{$service->id}}">--}}
                                                            {{--<button class="btn btn-info btn-icon-anim btn-square btn-xsm ">--}}
                                                                 {{--<i class="fa fa-folder-open-o"></i>--}}
                                                            {{--</button>--}}
                                                       {{--</a>--}}
                                                       <form class="inline-block frm_del_vClassification" method="post" action="{{url('/maintenance')}}/services/{{$service->id}}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm result">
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

@endsection

@section('addCustomScripts')
     <script>
         $(document).ready(function(){
             $('button.result').click(function(){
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
