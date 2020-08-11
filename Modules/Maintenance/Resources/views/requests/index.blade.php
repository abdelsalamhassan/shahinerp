@extends('layouts.main')

@section('pageContent')

    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.add_new_request')}}</h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1"
                       aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix"></div>
            </div>
            <div id="collapse_1" class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="form-wrap">
                        <form action="{{url('/maintenance')}}/requests" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <div class="row">
<<<<<<< HEAD
                                <div class="form-group col-md-6">
                                    <label for="">{{__('maintenance::maintenance.machine_name')}} </label>
                                    <select name="maintenance_machine_id" id="maintenance_machine_id" class="select2"
                                            style="direction: ltr">
                                        <option value="">{{__('maintenance::maintenance.machine_has_problem')}} </option>
                                        @foreach($user_machines as $machine)
                                            <option value="{{$machine->id}}"
                                                    @if($machine->id == old('maintenance_machine_id')) selected @endif > {{$machine->machine->machine_description}}</option>

                                        @endforeach
                                    </select>
                                </div>     


                                <div class="form-group col-md-6">
                                    <label for="problem">{{__('maintenance::maintenance.problem')}}  </label>
                                    <textarea type="text" name="problem" class="form-control input-lg" value="" style="resize: none">{{old('problem')}}</textarea>
=======
                           <div class="form-group col-md-5">
                                <label for="">{{__('maintenance::maintenance.machine_name')}} </label>
                                <select name="maintenance_machine_id" id="maintenance_machine_id" class="select2"
                                        style="direction: ltr">
                                    <option value="">{{__('maintenance::maintenance.machine_has_problem')}} </option>
                                    @foreach($user_machines as $machine)
                                        <option value="{{$machine->id}}"
                                                @if($machine->id == old('maintenance_machine_id')) selected @endif > {{$machine->machine->machine_description}}</option>

                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col-md-3">
                                <label> {{__('maintenance::maintenance.problem_condition')}}</label>
                                <div class="form-group">
                                    <label for="problem_history">{{__('maintenance::maintenance.new')}} </label>
                                    <input name="problem_history" type="checkbox" value="1" class="js-switch js-switch-1"  data-color="#76c880" data-secondary-color="#ed6f56"{{ (old('problem_history')) ? 'checked' : ''}}/>
                                    <label for="problem_history"> {{__('maintenance::maintenance.old')}}  </label>
>>>>>>> alamir
                                </div>
                                
                            </div>
<<<<<<< HEAD
=======

                            <div class="form-group col-md-4">
                                <label for="">{{__('maintenance::maintenance.history_problem')}} </label>
                                <select name="maintenance_machine_id" id="maintenance_machine_id" class="select2"
                                        style="direction: ltr">
                                    <option value="">{{__('maintenance::maintenance.choose_history_problem')}} </option>
                                    @foreach($user_machines as $machine)
                                        <option value="{{$machine->id}}"
                                                @if($machine->id == old('maintenance_machine_id')) selected @endif > {{@$machine->machine->machine_description}}</option>

                                    @endforeach
                                </select>
                            </div>
                            </div>


                            <div class="form-group">
                                <label for="problem">{{__('maintenance::maintenance.problem')}}  </label>
                                <textarea type="text" name="problem" class="form-control input-lg" value="" style="resize: none">{{old('problem')}}</textarea>
                            </div>

>>>>>>> alamir

                            <div class="form-group col-md-6">
                                <label class="control-label mb-10ext-right"> {{__('maintenance::maintenance.attachment')}}  </label>
                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                    <div class="form-control" data-trigger="fileinput"><i
                                                class="glyphicon glyphicon-file fileinput-exists"></i> <span
                                                class="fileinput-filename"></span></div>
                                    <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i
                                                class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('maintenance::maintenance.choose')}} </span>
                                        <input type="file" name="request_attachment"
                                               value="{{old('requet_attachment')}}">
                                    </span> <a href="#"
                                               class="input-group-addon btn btn-danger btn-anim fileinput-exists"
                                               data-dismiss="fileinput"><i class="fa fa-trash"></i><span
                                                class="btn-text"> {{__('maintenance::maintenance.remove')}} </span></a>
                                </div>
                            </div>


                            <div class="form-group pt-60 col-md-6">
                                <button request="submit" class="btn btn-primary btn-anim submit_button"> <i class="glyphicon glyphicon-plus"></i>
                                    <span class="btn-text">{{__('maintenance::maintenance.add_request')}}</span>

                                 </button>

                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{--        End of create request         --}}


    {{--      *******************************************         --}}
    <div class="col-sm-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark"> {{__('maintenance::maintenance.requests')}}  </h6>
                </div>
                <div class="clearfix"></div>
            </div>
            <br>
            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table id="datable_1"
                                   class="table table-condensed table-hover table-bordered display txt-center">
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                    <th>{{__('maintenance::maintenance.request_number')}} </th>
                                    <th>{{__('maintenance::maintenance.machine_name')}} </th>
                                    <th>{{__('maintenance::maintenance.added_by')}} </th>
                                    <th>{{__('maintenance::maintenance.problem_condition')}} </th>
                                    <th>{{__('maintenance::maintenance.notes')}} </th>
                                    <th>{{__('maintenance::maintenance.request_condition')}} </th>
                                    <th>{{__('maintenance::maintenance.machine_photo')}} </th>
                                    <th>{{__('maintenance::maintenance.is_fixed')}} </th>
                                    <th>{{__('maintenance::maintenance.options')}} </th>
                                </tr>
                                </thead>
                                <tbody>

                                @forelse( $orders as $order )
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$order->request_number}}</td>
                                        <td>{{@$order->machine}}</td>
                                        <td>{{$order->users->name}}</td>
                                        <td>
                                            @if($order->problem_history == 1 )
                                                <i>New</i>
                                            @else
                                                <i>Old</i>
                                            @endif
                                        </td>
                                        <td>{{$order->request_note}}</td>
                                        <td class="">
                                            @if($order->status == 0 && $order->is_accept == 0)
                                                <span class="label label-default font-15 bold status">  {{__('maintenance::maintenance.under_review')}} </span>
                                            @elseif($order->status == 1 && $order->is_accept == 0)
                                                <span class="label label-success font-15 bold status">{{__('maintenance::maintenance.accepted')}} </span>
                                            @elseif($order->status == 1 && $order->is_accept == 1)
                                                <span class="label label-info font-15 bold status"> {{__('maintenance::maintenance.finished')}} </span>
                                            @elseif ($order->status == 0 && $order->is_accept == 1)
                                                <span class="label label-danger font-15 bold status"> {{__('maintenance::maintenance.rejected')}} </span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="col-md-6 offset-md-3 book-desc">
                                                <div class="card">
                                                    <img class="card-img-top"
                                                         src="{{ url(Storage::url($order->request_attachment)) }}"
                                                         class="img-thumbnail" style="width: 80px;">
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <form class="btn-group" method="post" action="{{url('/maintenance')}}/requests/reopen/{{$order->id}}">
                                                {{ method_field('PUT') }}
                                                {{ csrf_field() }}
                                                <div class="btn-group-sm">
                                                    <button type="submit"
                                                            @if(( ($order->status == 0) && ($order->is_accept == 0) ) || ($order->status == 1)&& ($order->is_accept == 0))
                                                               class="btn btn-danger hide"
                                                            @else
                                                            class="btn btn-danger"
                                                            @endif >{{__('maintenance::maintenance.reopen')}}
                                                    </button>
                                                </div>
                                            </form>
                                        </td>
                                        <td>
                                            <a href="{{url('/maintenance')}}/requests/{{$order->id}}/edit">
                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                    <i class="fa fa-pencil"></i>
                                                </button>
                                            </a>
                                            <form class="inline-block frm_del_vClassification" method="post"
                                                  action="{{url('/maintenance')}}/requests/{{$order->id}}/">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                        class="btn btn-danger btn-icon-anim btn-square btn-xsm result">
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
        $(document).ready(function () {
            $('button.result').click(function () {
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
                }, function (isConfirmed) {
                    if (isConfirmed) {
                        clickedButton.closest('form').submit();
                    } else {
                        return false;
                    }
                });//end of swal notification
            });

            $('.js-switch-1').each(function() {
                new Switchery($(this)[0], $(this).data());
            });

        });


    </script>

@endsection
