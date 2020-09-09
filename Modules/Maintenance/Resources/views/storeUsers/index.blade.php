@extends('layouts.main')

@section('pageContent')
    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">Add Store Keeper</h6>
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
                        <form action="{{url('/maintenance')}}/store_users" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('POST')

                            <div class="form-group col-md-12">
                                <label for=""> Store Keeper</label>
                                <select name="user_id" id="user_id" class="select2" style="direction: ltr">
                                    <option value="">{{__('maintenance::maintenance.choose')}}</option>
                                    @foreach($users as $user)
                                        <option value="{{$user->id}}"
                                                @if ($user->id == old('user_id')) selected @endif>{{$user->name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="treeview" >
                                <div class="form-inline form-group inline-block vertical-align-middle  col-md-12">
                                    <div class="row">
                                        <label class="control-label text-right block pull-left " @if(App::getLocale() == 'en')style="padding-left: 34px" @else style="padding-right: 34px" @endif >
                                            {{__('maintenance::maintenance.check_store')}}
                                        </label>
                                    </div>
                                    <label >
                                        <div class="checkbox checkbox-danger pull-left" style="padding-right: 22px">
                                            <li class="list-group-item node-permissions_treeview">
                                            <input name="check_all" id="check_all" class="" type="checkbox" value="">
                                            <label for="check_all">{{__('maintenance::maintenance.check_all')}}</label>
                                            </li>
                                        </div>
                                    </label>
                                    @foreach($storages as $storage)

                                        <div class="checkbox checkbox-primary  col-md-12">
                                            <li class="list-group-item node-permissions_treeview">
                                                <input name="maintenance_storage_id[]"
                                                       id="{{"maintenance_storage".$storage->id}}"
                                                       type="checkbox" value="{{$storage->id}}"
                                                       class="maintenance_storage_id">
                                                <label for="maintenance_storage_id">{{$storage->storage_name_en}}</label>

                                            </li>
                                        </div>
                                    @endforeach

                                </div>
                            </div>


                                <div class="form-group pt-30 col-md-6 " style="padding-right: 40px">
                                    <button request="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button"> Add Store Keeper </button>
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
                    <h6 class="panel-title txt-dark"> # </h6>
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
                                    <th>Store Keeper</th>
                                    <th>Store Name </th>
                                    <th>Store Location </th>

                                </tr>
                                </thead>
                                <tbody>
                                @forelse( $storage_users as $storage_user )
                                    <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$storage_user->users->name}}</td>
                                            <td>{{$storage_user->storages->storage_name_en}}</td>
                                        <td>{{$storage_user->storages->location}}</td>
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
                @foreach($storages as $storage)
                $('#maintenance_storage' + '{{$storage->id}}').prop('checked', true);
                @endforeach
                $('#uncheck_all').prop('checked', false);
            }
            else {
                @foreach($storages as $storage)
                $('#maintenance_storage' + '{{$storage->id}}').prop('checked', false);
                @endforeach
                $('#check_all').prop('checked', false);
            }

        });

        @foreach($storages as $storage)
        $('#maintenance_storage' + '{{$storage->id}}').prop('checked', false);
                @endforeach
        var user_id = $("#user_id").val();

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url:  sys_base_url+'/maintenance/user_store_check',
            type: 'GET',
            data: {
                user_id: user_id,
            },
            success: function (response) {

                for (let i = 0; i <= response.length; i++) {
                    var x = response[i].maintenance_storage_id;

                    $('#maintenance_storage' + x).prop('checked', true);
                }
            },
            error: function () {

            }
        });
    });

</script>
    @endsection