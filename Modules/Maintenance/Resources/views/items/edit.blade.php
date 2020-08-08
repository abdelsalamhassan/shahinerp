@extends('layouts.main')

@section('pageContent')

       {{--@include('maintenance::layouts._error')--}}
       <div class="col-md-12">
              <div class="panel panel-default card-view border-panel">
                     <div class="refresh-container">
                            <div class="la-anim-1"></div>
                     </div>
                     <div class="panel-heading">
                            <div class="pull-left">
                                   <h6 class="panel-title txt-dark"> {{__('maintenance::maintenance.edit')}}  </h6>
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
                                          <form action="{{url('/maintenance')}}/items/{{$item->id}}" method="POST" enctype="multipart/form-data">
                                                 @csrf
                                                 @method('PUT')

                                              {{--<div class="form-group col-md-6">--}}
                                                  {{--<label class="control-label mb-10 text-left">{{__('maintenance::maintenance.storage')}}  </label>--}}
                                                  {{--<select name="maintenance_storage_id" id="maintenance_storage_id" required class="select2" style="direction: ltr" >--}}
                                                      {{--<option>     {{__('maintenance::maintenance.choose')}}  </option>--}}
                                                      {{--@forelse($storages as $storage)--}}
                                                          {{--<option value="{{$storage->id}}" {{$storage->id == $item->maintenance_storage_id ?'selected':''}} >{{$storage->storage_name_ar}}</option>--}}
                                                      {{--@empty--}}
                                                      {{--@endforelse--}}
                                                  {{--</select>--}}
                                              {{--</div>--}}
                                              {{--           End of Item Storage       --}}
                                              {{--<div class="form-group col-md-6">--}}
                                                  {{--<label class="control-label mb-10 text-left"> {{__('maintenance::maintenance.shelve')}}  </label>--}}
                                                  {{--<select name="maintenance_shelve_id" id="maintenance_shelve_id" required class="select2" style="direction: ltr" >--}}
                                                      {{--<option> Pick One  </option>--}}
                                                      {{--@forelse($shelves as $shelve)--}}
                                                          {{--<option value="{{$shelve->id}}" {{$shelve->id == $item->maintenance_shelve_id ?'selected':''}} >{{$shelve->shelve_name_ar}}</option>--}}
                                                      {{--@empty--}}
                                                      {{--@endforelse--}}
                                                  {{--</select>--}}
                                              {{--</div>--}}

                                              {{--           End of Item Shelve       --}}
                                              <div class="form-group col-md-12">
                                                  <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.item_type')}}  </label>
                                                  <select name="maintenance_type_id" id="maintenance_type_id" required class="select2" style="direction: ltr" >
                                                      {{--<option> {{__('maintenance::maintenance.choose')}}   </option>--}}
                                                      @forelse($types as $type)
                                                          <option value="{{$type->id}}" {{$type->id == $item->maintenance_type_id ? 'selected':''}}>{{$type->type_name_ar}}</option>
                                                      @empty
                                                      @endforelse
                                                  </select>
                                              </div>
                                              {{--           End of Item Type       --}}
                                                 <div class="form-group col-md-6">
                                                        <label for="">{{__('maintenance::maintenance.arabic_item_name')}} </label>
                                                        <input type="text" name="item_name_ar" class="form-control input-sm" value="{{$item->item_name_ar}}" >
                                                 </div>
                                                 <div class="form-group col-md-6">
                                                        <label for="">{{__('maintenance::maintenance.english_item_name')}} </label>
                                                        <input type="text" name="item_name_en"  class="form-control input-sm item_name_en" value="{{$item->item_name_en}}" >
                                                 </div>
                                              <div class="form-group col-md-12">
                                                  <label for="a">{{__('maintenance::maintenance.alpha_code')}} </label>
                                                  <input type="text" name="alpha_code"  class="form-control input-sm alpha_code" value="{{$item->alpha_code}}" >
                                              </div>
                                              <div class="form-group">
                                                  <label for="">{{__('maintenance::maintenance.item_description')}} </label>
                                                  <input type="text" name="item_description"  class="form-control input-sm item_description" value="{{$item->item_description}}"  readonly>
                                              </div>

                                                      <div class="form-group col-md-12">
                                                          <label class="control-label mb-10ext-right"> {{__('maintenance::maintenance.choose')}} </label>
                                                          <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                                              <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                                              <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('maintenance::maintenance.choose')}}  </span>
                                                      <input type="file" name="item_image" value="{{old('item_image')}}" >
                                                        </span> <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput">
                                                                  <i class="fa fa-trash"></i><span class="btn-text"> {{__('maintenance::maintenance.remove')}} </span></a>
                                                          </div>
                                                      </div>
                                              <div class="col-md-12  book-desc">
                                                  <div class="card">
                                                      <img class="card-img-top" src="{{ Storage::url($item->item_image) }}" class="img-thumbnail" style="width: 90px;">
                                                  </div>
                                              </div>

                                              <div class="form-group"> <div class="form-group col-md-6">
                                                      <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.primary_unit')}}  </label>
                                                      <select name="item_primary_unit_id" id="item_primary_unit_id" required class="select2" style="direction: ltr" >
                                                          <option>Pick One</option>
                                                          @forelse($units as $unit)
                                                              <option value="{{$unit->id}}" {{$unit->id == $item->item_primary_unit_id ? 'selected' :''}}>{{$unit->unit_name_en}}</option>
                                                          @empty
                                                          @endforelse
                                                      </select>
                                                  </div>
                                                  <div class="form-group"> <div class="form-group col-md-6">
                                                          <label class="control-label mb-10 text-left">  {{__('maintenance::maintenance.secondary_unit')}} </label>
                                                          <select name="item_secondary_unit_id" id="maintenance_item_secondary_unit_id" required class="select2" style="direction: ltr" >
                                                              <option>{{__('maintenance::maintenance.choose')}} </option>
                                                              @forelse($units as $unit)
                                                                  <option value="{{$unit->id}}" {{$unit->id == $item->item_secondary_unit_id ? 'selected' :''}}>{{$unit->unit_name_en}}</option>
                                                              @empty
                                                              @endforelse
                                                          </select>
                                                      </div>
                                              </div>

                                                  {{--<div class="form-group col-md-12 item_machine_type">--}}
                                                      {{--<label class="control-label mb-10 text-left">{{__('maintenance::maintenance.belong_to')}}  </label>--}}
                                                      {{--<select name="" id="item_belongs_to"  class="select2 " style="direction: ltr" >--}}
                                                          {{--<option value="item_general">{{__('maintenance::maintenance.General')}}</option>--}}
                                                          {{--<option value="item_belong_to_machine" id="item_belong_to_machine">{{__('maintenance::maintenance.Item Belong To Machine')}}</option>--}}
                                                      {{--</select>--}}
                                                  {{--</div>--}}



                                                  <div class="form-group col-md-12 item_machine_type">
                                                      <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.belong_to')}}  </label>
                                                      <select name="itemType" id="item_belongs_to"  class="select2 " style="direction: ltr" >
                                                          @foreach((["G"=>"General" ,"M"=>"Machine" ,"PL" => "Plumper"]) as $item_type=> $type )
                                                              {{--<option value="{{$item_type}}">{{$type}}</option>--}}
                                                              <option value="{{$item_type}}" {{$item_type == $item->itemType ? 'selected' :''}}>{{$type}}</option>
                                                          @endforeach
                                                      </select>
                                                  </div>

                                                  <div>
                                                      {{--@php--}}
                                                      {{--$plumpers= [ '0'=>"Short" ,  '1'=>"Long"];--}}
                                                      {{--@endphp--}}
                                                      {{--<div class="form-group col-md-12 maintenance_machine_id" >--}}
                                                      {{--<div class="col-md-6">--}}
                                                      {{--<label class="control-label mb-10 text-left"> Item Status </label>--}}
                                                      {{--<select name="plumper" id="plumper"  class="select2 " style="direction: ltr" >--}}
                                                      {{--@if(is_null($item->plumper))--}}
                                                      {{--<option value="" selected > Not Specified </option>--}}
                                                      {{--<option value="1">Long</option>--}}
                                                      {{--<option value="0">Short</option>--}}
                                                      {{--@else--}}
                                                      {{--@foreach($plumpers as $plumper=>$plump)--}}
                                                      {{--<option value="{{$plumper}}" {{$item->plumper === $plumper ? 'selected' :''}}>{{$plump}}</option>--}}
                                                      {{--@endforeach--}}
                                                      {{--@endif--}}
                                                      {{--</select>--}}
                                                      {{--<br><br>--}}
                                                      {{--</div>--}}
                                                  </div>
                                                      @php $plumpers= [ '0'=>"Short" ,  '1'=>"Long" , ''=> 'Not Specified']; @endphp
                                                  <div class="form-group col-md-12 maintenance_machine_id" >
                                                      <div class="col-md-6">
                                                          <label class="control-label mb-10 text-left"> Item Status </label>
                                                          <select name="plumper" id="plumper"  class="select2 " style="direction: ltr" >
                                                              @foreach($plumpers as $plumper=>$plump)
                                                                  <option value="{{$plumper}}" @if(is_null($item->plumper) && $plump=='Not Specified') selected @else {{$item->plumper === $plumper ? 'selected' :''}} @endif>{{$plump}}</option>
                                                              @endforeach
                                                          </select>
                                                          <br><br>
                                                      </div>

                                                      <div class="col-md-6">
                                                          <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.machine')}}  </label>
                                                          <select name="maintenance_machine_id" id="maintenance_machine_id" class="select2 " style="direction: ltr" >
                                                              @forelse($machines as $machine)
                                                                  <option value="{{$machine->id}}" {{$machine->id == $item->maintenance_machine_id ? 'selected' :''}}>{{$machine->machine_name_en}}</option>
                                                              @empty
                                                              @endforelse
                                                          </select>
                                                      </div>
                                                  </div>
                                                  <div class="form-group col-md-12 maintenance_machine_id" >
                                                      {{--<label class="control-label mb-10 text-left">{{__('maintenance::maintenance.machine')}}  </label>--}}
                                                      {{--<select name="maintenance_machine_id" id="maintenance_machine_id" required class="select2 " style="direction: ltr" >--}}
                                                          {{--<option>     {{__('maintenance::maintenance.choose')}}  </option>--}}
                                                          {{--@forelse($machines as $machine)--}}

                                                              {{--<option value="{{$machine->id}}" {{$machine->id == $item->maintenance_machine_id ? 'selected' :''}}>{{$machine->machine_name_en}}</option>--}}
                                                          {{--@empty--}}
                                                          {{--@endforelse--}}
                                                      {{--</select>--}}
                                                  {{--</div>--}}
                                              </div>

                                                 <div class="form-group pt-30 col-md-2">
                                                        <button item="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button"> {{__('maintenance::maintenance.edit')}} </button>
                                                 </div>

                                          </form>
                                   </div>
                            </div>
                     </div>
              </div>
       </div>

       @endsection
@section('addCustomScripts')
    <script>

        $(document).on('change', '#maintenance_storage_id', function () {
            var item = $("#maintenance_storage_id").val();
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{url('/maintenance')}}/items/get_by_storage",
                dataType: 'json',
                type: 'POST',
                data: {
                    item: item,
                },
                success: function (res) {
                    console.log(res);

                    $("#maintenance_shelve_id").empty();
                    $.each(res,function(key,value){
                        $('#maintenance_shelve_id').append($("<option/>", {
                            value: value.id,
                            text: value.shelve_name_ar,
                        }));
                    });

                },
                error: function () {}
            });
        });

        if ($("#item_belongs_to").val() == 'M')
        {
            $('.maintenance_machine_id').show();
        }
        else {
            $("#plumper").val(null);
            $('#maintenance_machine_id').val(null);
            $('.maintenance_machine_id').hide();
        }

        $ami = 'AMI_';
        $(".item_name_en").on("keyup", function () {
            generate_item_desc();
        });

         // $('.maintenance_machine_id').hide();
        $('#maintenance_type_id').on('change', function () {
            generate_item_desc();
        });
        $("#item_belongs_to").on('change', function () {
            var select_value = $("#item_belongs_to").val();
            var option_value = "M";

            if (select_value == option_value) {
                $('.maintenance_machine_id').slideDown();
            }
            else {
                $("#plumper").val(null);
                $('#maintenance_machine_id').val(null);
                $('.maintenance_machine_id').hide();
            }
            generate_item_desc();
        });
        $('#maintenance_machine_id').on('change', function () {
            generate_item_desc();
        });
        $('#plumper').on('change', function () {
            generate_item_desc();
        });


        function generate_item_desc() {

            var item_desc = "AMI";
            var item_name = $(".item_name_en").val();
            var maintenance_type = $("#maintenance_type_id").val();
            var machine_id = $("#maintenance_machine_id").val();
            var belongs_to = $("#item_belongs_to").val();
            var plumperval = $("#plumper").val();


            var maintenance_typetx = $("#maintenance_type_id option:selected").text();
            var machine_idtx = $("#maintenance_machine_id option:selected").text();
            var belongs_totx = $("#item_belongs_to option:selected").text();

             var plumpertxt = $("#plumper option:selected").text();
            // alert(plumpertxt);

            //Add Machine To Item Description
            if (belongs_to == 'M' && machine_idtx.length > 0)
            {
                item_desc += '_' + machine_idtx;

                //Add Status Of Item If Used  For Long Or Short Time
                if (plumperval != "" &&  plumperval !=null && (plumperval == 1 || plumperval == 0))
                {
                    if (plumperval == 1) {
                        item_desc += '_' + 'L';
                    }
                    else if ( plumperval == 0 ){
                        item_desc += '_' + 'S';
                    }
                }

            }
            // If Item Is General Not Belong To Specific Machine
            if (belongs_to == 'G') {
                item_desc += '_' + 'G';
            }
            // If Item Is Plumper Not Belong To Specific Machine
            if (belongs_to == 'PL') {
                item_desc += '_' + 'PL';
            }

            // Add Type Of Item To Item Description
            if (maintenance_typetx.length > 0) {
                item_desc += '_' + maintenance_typetx;
            }

            // Add Item Name To Item Name
            if (item_name.length > 0) {
                item_desc += '_' + item_name;
            }
            console.log(item_desc);
            $(".item_description").val(item_desc)

        }

        // ---------------------------------------------------------------------------------------------------------------------
        $(document).ready(function () {
            $('button.result').click(function () {
                var clickedButton = $(this);
                swal({
                    title: "{{__('maintenance::maintenance.delete_element')}} ",
                    text: "{{__('maintenance::maintenance.remove_element')}} ",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "{{__('maintenance::maintenance.remove')}} ",
                    cancelButtonText: "{{__('maintenance::maintenance.close')}} ",
                    closeOnConfirm: false
                }, function (isConfirmed) {
                    if (isConfirmed) {
                        clickedButton.closest('form').submit();
                    } else {
                        return false;
                    }
                });
            });//end of swal notification
            generate_item_desc();
        });

    </script>

@endsection