@extends('layouts.main')

@section('pageContent')

    {{--@include('maintenance::layouts._error')--}}

    {{--Create New machine --}}

        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.add_machine')}} </h6>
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
                        <form action="{{url('/maintenance')}}/machines" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('POST')

                            <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.arabic_machine_name')}}</label>
                                <input type="text" name="machine_name_ar"  class="form-control input-sm" value="{{old('machine_name_ar')}}" >
                            </div>
                            <div class="form-group">
                                <label for="">{{__('maintenance::maintenance.english_machine_name')}}ى</label>
                                <input type="text" name="machine_name_en" id="machine_name_en" class="form-control input-sm machine_name_en" value="{{old('machine_name_en')}}" >
                            </div>
                            {{--<div class="form-group">--}}
                                {{--<label class="control-label mb-10 text-left">صوره</label>--}}
                                {{--<input type="file" class="file" name="machine_photo" id="machine_photo" required>--}}
                            {{--</div>--}}

                            <div class="form-group col-md-12">
                                <label class="control-label mb-10ext-right"> {{__('maintenance::maintenance.choose')}}</label>
                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                    <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                    <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('maintenance::maintenance.choose')}} </span>
                                        <input type="file" name="machine_photo" value="{{old('machine_photo')}}" >
                                    </span> <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> {{__('maintenance::maintenance.remove')}}</span></a>
                                </div>
                            </div>



                            <div class="form-group">
                                <label for="">AMI</label>
                                <input type="text" name="machine_ami"  class="form-control input-sm machine_ami" value="{{old('machine_ami')}}" >
                            </div>
                            <div class="form-group">
                                <label for=""> {{__('maintenance::maintenance.machine_description')}} </label>
                                <input type="text" id="machine_description" name="machine_description" class="form-control input-sm machine_description" value="{{old('machine_description')}}" >
                            </div>
                            <div class="form-group col-md-2">
                                <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.store_name')}} </label>
                                <select name="maintenance_storage_id" id="maintenance_storage_id" required class="select2" style="direction: ltr" >
                                    <option> {{__('maintenance::maintenance.machine_location')}} </option>
                                    @forelse($storages as $storage)
                                        <option value="{{$storage->id}}" @if($storage->id == old('maintenance_storage_id')) selected @endif>{{$storage->storage_name_ar}}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group pt-30 col-md-2">
                                <button machine="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button"> {{__('maintenance::maintenance.add')}}</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

                                 {{--Start machine Index --}}
    <div class="col-sm-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark"> {{__('maintenance::maintenance.machines')}} </h6>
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
                                    <th>{{__('maintenance::maintenance.arabic_machine_name')}}</th>
                                    <th>{{__('maintenance::maintenance.english_machine_name')}}</th>
                                    {{--<th>Equipment Number</th>--}}
                                    <th>{{__('maintenance::maintenance.photo')}}</th>
                                    <th>AMI</th>
                                    <th>{{__('maintenance::maintenance.machine_description')}}</th>
                                    <th>{{__('maintenance::maintenance.store_name')}}</th>
                                    <th>{{__('maintenance::maintenance.options')}}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($machines as $machine)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$machine->machine_name_ar}}</td>
                                        <td>{{$machine->machine_name_en}}</td>
                                        {{--<td>{{$machine->machine_equipment_no}}</td>--}}
                                        <td>
                                            <div class="col-md-6 offset-md-3 book-desc">
                                                <div class="card">
                                                    <img class="card-img-top" src="{{ config('app.url').Storage::url($machine->machine_photo) }}" class="img-thumbnail" style="width: 80px;">
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{$machine->machine_ami}}</td>
                                        <td>{{$machine->machine_description}}</td>
                                        <td>{{$machine->storages->storage_name_ar}}</td>
                                        <td>
                                            <a href="{{url('/maintenance')}}/machines/{{$machine->id}}/edit">
                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                    <i class="fa fa-pencil"></i>
                                                </button>
                                            </a>
                                            <form class="inline-block frm_del_vClassification" method="post" action="{{url('/maintenance')}}/machines/{{$machine->id}}">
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
    {{--End Of unit Index--}}

@endsection

@section('addScripts')
    <script>
        $(document).ready(function(){
            $('button.result').click(function(){
                var clickedButton = $(this);
                swal({
                    title: "{{__('maintenance::maintenance.delete_element')}}",
                    text: "{{__('maintenance::maintenance.remove_element')}}",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "{{__('maintenance::maintenance.remove')}}",
                    cancelButtonText: "{{__('maintenance::maintenance.close')}}",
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
    <script !src="">
        // $(document).ready(function(){
        //     $(".machine_name_en").keyup(function(){
        //    var x =  $(".machine_description").val($(".machine_name_en").val());
        //     });
        //     $(".machine_ami").keyup(function(){
        //       var y =  $(".machine_description").val($(".machine_ami").val());
        //     });
        // });
        $(".machine_name_en, .machine_ami").on("keyup", function() {
            $(".machine_description").val(

                $(".machine_ami").val() +  "_"  +  $(".machine_name_en").val()

            );//description of machine done by add ami and english machine name
        });

    </script>
@endsection