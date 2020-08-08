@extends('layouts.main')
@section('pageContent')

    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark"> {{__('maintenance::maintenance.edit_request')}}  </h6>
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
                        <form action="{{url('/maintenance')}}/requests/{{$order->id}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.request_number')}}   </label>
                                <input type="number" name="request_number" class="form-control input-sm " value="{{$order->request_number}}" disabled>
                            </div>
                            <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.machine_name')}}  </label>
                                <select name="maintenance_machine_id" id="maintenance_machine_id" class="select2" style="direction: ltr">
                                    <option value="">{{__('maintenance::maintenance.choose')}} </option>
                                    @foreach($user_machines as $machine)
                                        <option value="{{$machine->id}}" {{$machine->id == $order->maintenance_machine_id ? 'selected' :'' }}> {{$machine->machine->machine_description}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-3">
                                <label> {{__('maintenance::maintenance.problem_condition')}}</label>
                                <div class="form-group">
                                    <label for="problem_history">{{__('maintenance::maintenance.new')}} </label>
                                    <input name="problem_history" type="checkbox" value="1" class="js-switch js-switch-1"  data-color="#76c880" data-secondary-color="#ed6f56"{{ (old('problem_history')) ? 'checked' : ''}}/>
                                    <label for="problem_history"> {{__('maintenance::maintenance.old')}}  </label>
                                </div>
                            </div>
                            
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

                            <div class="mt-25 form-group">
                                <label for="problem_history">{{__('maintenance::maintenance.new')}} </label>
                                <input name="problem_history" type="checkbox" value="{{$order->problem_history}}" class="js-switch js-switch-1"  data-color="#76c880" data-secondary-color="#ed6f56" {{$order->problem_history != 0 ? 'checked' :''}} />
                                <label for="problem_history">{{__('maintenance::maintenance.old')}} </label>
                            </div>

                            <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.problem_description')}}   </label>
                                <textarea type="text" name="machine_request_description"  class="form-control input-lg" value="" style="resize: none">{{$order->machine_request_description}}</textarea>
                            </div>


                            <div class="form-group col-md-12">
                                <label class="control-label mb-10ext-right">  {{__('maintenance::maintenance.attachment')}}  </label>
                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                    <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                    <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('maintenance::maintenance.choose')}} </span>
                                        <input type="file" name="request_attachment" value="{{$order->request_attachment}}" >

                                    </span> <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> {{__('maintenance::maintenance.remove')}} </span></a>
                                </div>
                                <div class="col-md-6 offset-md-3 book-desc">
                                    <div class="card">
                                        <img class="card-img-top" src="{{ config('app.url').Storage::url($order->request_attachment) }}" class="img-thumbnail image-preview" style="width: 100px;">
                                    </div>
                                </div>
                            </div>
                            {{--<div class="row">--}}
                            <div class="form-group pt-30 col-lg-4">
                                <textarea type="text" name="request_note"  class="form-control input-lg" value="" style="resize: none" placeholder="الملاحظات">{{$order->request_note}}</textarea><br>

                                <button request="submit" class="glyphicon glyphicon-edit btn btn-primary submit_button" > {{__('maintenance::maintenance.edit')}}  </button><br>
                             </div>
                            {{--</div>--}}
                        </form>
                    </div>
                    {{--<div class="form-group">--}}
                        {{--<textarea name="request_notes" class="form-control" rows="3" style="resize: none;" placeholder="الملاحظات..."></textarea>--}}
                    {{--</div>--}}

                </div>
                <div> {{--Check if request accepted only fixed machine button appear --}}
                    @if( ( $order->status == 1 ) && ( $order->is_accept == 0 ))
                        <form class="btn-group" method="post"   action="{{url('/maintenance')}}/requests/request_status/{{$order->id}}" >
                            {{ method_field('PUT') }}
                            {{ csrf_field() }}
                            <div class="btn-group-sm">
                                <button type="submit" class="btn btn-success btn-icon-anim">
                                    <span>{{__('maintenance::maintenance.machine_fixed')}} </span>
                                    <i class="fa fa-save"></i>
                                </button>
                            </div>
                        </form>

                    @else
                        <form class="btn-group" method="post" action="{{url('/maintenance')}}/requests/manager_approve/{{$order->id}}" >
                            {{ method_field('PUT') }}
                            {{ csrf_field() }}
                            <div class="btn-group-sm">
                                <button type="submit" class="btn btn-info btn-icon btn-icon-anim">
                                    <span> {{__('maintenance::maintenance.is_agree')}}</span>
                                    <i class="fa fa-check"></i>
                                </button>
                            </div>
                        </form>
                        <form class="btn-group" method="post" action="{{url('/maintenance')}}/requests/manager_reject/{{$order->id}}" >
                            {{ method_field('PUT') }}
                            {{ csrf_field() }}
                            <div class="btn-group-sm">
                                <button type="submit" class="btn btn-danger btn-icon btn-icon-anim">
                                    <span>{{__('maintenance::maintenance.rejected')}}</span>
                                    <i class="glyphicon glyphicon-remove"></i>
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
                <br>
            </div>

        </div>
    </div>
    {{--        End of edit request         --}}


@endsection

@section('addCustomScripts')
    <script>
        $('.js-switch-1').each(function() {
            new Switchery($(this)[0], $(this).data());
        });
    </script>

@endsection
