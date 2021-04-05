@extends('layouts.main')

@section('pageContent')
    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.add_new_supervisor')}}</h6>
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
                        <form action="{{url('/maintenance')}}/user_machines" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('POST')

                            <div class="form-group col-md-12">
                                <label for=""> {{__('maintenance::maintenance.supervisors')}} </label>
                                <select name="user_id" id="user_id" class="select2" style="direction: ltr">
                                    <option value="">{{__('maintenance::maintenance.choose')}}</option>
                                    @foreach($users as $user)
                                        <option value="{{$user->id}}"
                                                @if ($user->id == old('user_id')) selected @endif>{{$user->name}}</option>
                                    @endforeach
                                </select>
                            </div>

                                {{--<div class="form-group pt-30 col-md-2">--}}
                                    {{--<button  class="btn btn-primary btn-icon-anim btn-icon left-icon" >--}}
                                        {{--<input type="checkbox" id="uncheck_all" class="btn btn-primary btn-icon-anim btn-icon left-icon" >--}}
                                        {{--<span>UnCheck All</span>--}}
                                    {{--</button>--}}

                                {{--</div>--}}

                            <div class="treeview">
                                <div class="form-inline form-group inline-block vertical-align-middle  col-md-12">

                                    <div class="row">
                                        <label class="control-label text-right block pull-left " @if(App::getLocale() == 'en')style="padding-left: 34px" @else style="padding-right: 34px" @endif >
                                            {{__('maintenance::maintenance.check_machine')}}
                                        </label>
                                    </div>

                                    <div class="col-md-12">
                                        <label class="control-label text-right block pull-left">
                                            <div class="checkbox checkbox-danger">
                                                <ul>
                                                    <li class="list-group-item node-permissions_treeview">
                                                        <input name="check_all" id="check_all" class="" type="checkbox"
                                                               value=""
                                                               placeholder="{{__('maintenance::maintenance.check_all')}}">
                                                        <label for="check_all">{{__('maintenance::maintenance.check_all')}}</label>
                                                    </li>
                                                </ul>
                                            </div><br><br>
                                        </label>
                                    </div>
                                    @foreach($machines as $machine)
                                        <div class="checkbox checkbox-primary  col-md-3">
                                            <ul>
                                                <li class="list-group-item node-permissions_treeview">
                                                    <input name="maintenance_machine_id[]"
                                                           id="{{"maintenance_machine".$machine->id}}"
                                                           type="checkbox" value="{{$machine->id}}"
                                                           class="maintenance_machine_id">
                                                    <label for="maintenance_machine_id">{{$machine->machine_description}}</label>
                                                </li>
                                            </ul>
                                            <br>
                                        </div>
                                    @endforeach
                                </div>

                            </div>

                                {{--<div class="checkbox checkbox-danger inline-block  col-md-2">--}}
                                    {{--<input id="uncheck_all" class="" type="checkbox" value="">--}}
                                    {{--<label for="uncheck_all">UnCheck All</label>--}}
                                {{--</div>--}}

                                <div class="form-group pt-30 col-md-6 " style="padding-right: 40px">
                                    <button request="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button"> {{__('maintenance::maintenance.add_new_supervisor')}} </button>
                                </div>



                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{--        End of create request         --}}

@endsection


@section('addScripts')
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




    $(document).on('change', '#user_id', function () {
        $(document).on('change', '#check_all', function () {
            if($("#check_all").prop('checked') == true){
                @foreach($machines as $machine)
                $('#maintenance_machine' + '{{$machine->id}}').prop('checked', true);
                @endforeach
                $('#uncheck_all').prop('checked', false);
            }
            else {
                @foreach($machines as $machine)
                $('#maintenance_machine' + '{{$machine->id}}').prop('checked', false);
                @endforeach
                $('#check_all').prop('checked', false);
            }

        });

        @foreach($machines as $machine)
        $('#maintenance_machine' + '{{$machine->id}}').prop('checked', false);
                @endforeach
        var user_id = $("#user_id").val();

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: sys_base_url+'/maintenance/user_machine_check',
            type: 'GET',
            data: {
                user_id: user_id,
            },
            success: function (response) {

                for (let i = 0; i <= response.length; i++) {
                    var x = response[i].maintenance_machine_id;

                    $('#maintenance_machine' + x).prop('checked', true);
                }
            },
            error: function () {

            }
        });
    });

</script>
    @endsection
