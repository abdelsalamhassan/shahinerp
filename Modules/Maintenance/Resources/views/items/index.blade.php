@extends('layouts.main')

@section('pageContent')
    {{--@include('maintenance::layouts._error')--}}

    {{--Create New Item --}}
    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">    {{__('maintenance::maintenance.add_new_item')}}</h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix"></div>
            </div>
            <div  id="collapse_1" class="panel-wrapper collapse @if(session()->getOldInput())in @endif">
                <div  class="panel-body">
                    <div class="form-wrap">
                        <form action="{{url('/maintenance')}}/items" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('POST')



                            <div class="form-group col-md-12">
                                <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.item_type')}} </label>
                                <select name="maintenance_type_id" id="maintenance_type_id" required class="select2 maintenance_type_id" style="direction: ltr" >
                                    {{--<option>    {{__('maintenance::maintenance.choose')}} </option>--}}
                                    @forelse($types as $type)
                                        <option value="{{$type->id}}" @if($type->id == old('maintenance_type_id')) selected @endif>{{$type->type_name_en}}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            {{--End of Item Type--}}

                            <div class="form-group col-md-6">
                                <label for="">    {{__('maintenance::maintenance.arabic_item_name')}}</label>
                                <input type="text" name="item_name_ar" class="form-control input-sm " value="{{old('item_name_ar')}}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="">    {{__('maintenance::maintenance.english_item_name')}}</label>
                                <input type="text" name="item_name_en"  class="form-control input-sm item_name_en" value="{{old('item_name_en')}}" >
                            </div>
                            <div class="form-group col-md-12">
                                <label for="">    {{__('maintenance::maintenance.alpha_code')}}</label>
                                <input type="text" name="alpha_code"  class="form-control input-sm alpha_code" value="{{old('alpha_code')}}" >
                            </div>
                            <div class="form-group">
                                <label for=""> {{__('maintenance::maintenance.item_description')}}</label>
                                <input type="text" name="item_description"  class="form-control input-sm item_description" value="{{old('item_description')}}" readonly>
                            </div>


                            <div class="form-group col-md-12">
                                <label class="control-label mb-10ext-right">    {{__('maintenance::maintenance.choose')}}</label>
                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                    <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                    <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">    {{__('maintenance::maintenance.choose')}} </span>
                                        <input type="file" name="item_image" value="{{old('item_image')}}" >
                                    </span> <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text">     {{__('maintenance::maintenance.remove')}}</span></a>
                                </div>
                            </div>

                      <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">     {{__('maintenance::maintenance.primary_unit')}}  </label>
                                <select name="item_primary_unit_id" id="item_primary_unit_id" required class="select2 item_primary_unit_id" style="direction: ltr" >
                                    <option>     {{__('maintenance::maintenance.choose')}} </option>
                                    @forelse($units as $unit)
                                <option value="{{$unit->id}}" @if($unit->id == old('item_primary_unit_id')) selected @endif >{{$unit->unit_name_en}} \ {{$unit->unit_name_ar}}</option>
                                    @empty
                                    @endforelse
                                </select>
                      </div>
                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.secondary_unit')}} </label>
                                <select name="item_secondary_unit_id" id="item_secondary_unit_id" required class="select2 item_secondary_unit_id" style="direction: ltr" >
                                    <option> {{__('maintenance::maintenance.choose')}}  </option>
                                    @forelse($units as $unit)
                                        <option value="{{$unit->id}}" @if($unit->id == old('item_secondary_unit_id')) selected @endif >{{$unit->unit_name_en}} \ {{$unit->unit_name_ar}}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>

                            <div class="form-group col-md-12 item_machine_type">
                                <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.belong_to')}}  </label>
                                <select name="itemType" id="item_belongs_to"  class="select2 " style="direction: ltr" >
                                   @foreach($spacifications as $item_type=> $type )
                                       <option value="{{$item_type}}">{{$type}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-12 maintenance_machine_id" >
                                <div class="col-md-6">
                                    <label class="control-label mb-10 text-left"> Item Status </label>
                                    <select name="lifeSpan" id="lifeSpan"  class="select2 " style="direction: ltr" >
                                        @foreach($lifeSpans as $key=>$value)
                                            <option value="{{$key}}">{{$value}}</option>
                                        @endforeach
                                    </select>
                                    <br><br>
                                </div>
                                <div class="col-md-6">
                                    <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.machine')}}  </label>
                                    <select name="maintenance_machine_id" id="maintenance_machine_id"  class="select2 " style="direction: ltr" >
                                        <option value=""></option>
                                        @forelse($machines as $machine)
                                            <option value="{{$machine->id}}" @if($machine->id == old('maintenance_machine_id')) selected @endif>{{$machine->machine_name_en}}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                            </div>
                            <div class="form-group pt-30 col-md-3">
                                <button item="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button"> {{__('maintenance::maintenance.add')}} </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
         {{--        End of create item          --}}

    {{--Start Item  Index --}}
    <div class="col-sm-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark"> {{__('maintenance::maintenance.items')}} </h6>
                </div>
                <div class="clearfix"></div>
            </div><br>
            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table  class="table table-hover table-condensed table-bordered display txt-center" style="width: 100%;" id="tblMaintenanceItems">
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                    <th>id</th>
                                    <th>{{__('maintenance::maintenance.arabic_item_name')}}</th>
                                    <th>{{__('maintenance::maintenance.english_item_name')}}</th>
                                    <th>{{__('maintenance::maintenance.alpha_code')}}</th>
                                    <th>{{__('maintenance::maintenance.item_description')}}</th>
                                    <th>{{__('maintenance::maintenance.photo')}}</th>
                                    <th>{{__('maintenance::maintenance.primary_unit')}}</th>
                                    <th>{{__('maintenance::maintenance.secondary_unit')}}</th>
                                    <th>{{__('maintenance::maintenance.item_type')}}</th>
                                    <th>{{__('maintenance::maintenance.machine')}}</th>
                                    <th>{{__('maintenance::maintenance.options')}}</th>
                                </tr>
                                </thead>
                                <tbody>
                                {{--@forelse($items as $item)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$item->item_name_ar}}</td>
                                        <td>{{$item->item_name_en}}</td>
                                        <td>{{$item->alpha_code}}</td>
                                        <td>{{$item->item_description}}</td>
                                        <td>
                                            <img src="{{ url(Storage::url($item->item_image)) }}" class="img-responsive img-rounded" style="width: 80px;height:80px;" loading=lazy>
                                        </td>
                                        <td>{{$item->itemPrimaryUnit->unit_name_en}}</td>
                                        <td>{{$item->itemSecondaryUnit->unit_name_en}}</td>

                                        <td>{{$item->types->type_name_ar}}</td>
                                        <td>{{@$item->machines->machine_name_ar}}</td>

                                        <td>
                                            <a href="{{url('/maintenance')}}/items/{{$item->id}}/edit">
                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                    <i class="fa fa-pencil"></i>
                                                </button>
                                            </a>
                                            <form class="inline-block frm_del_vClassification" method="post" action="{{url('/maintenance')}}/items/{{$item->id}}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm result">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                @endforelse--}}
                                </tbody>
                            </table>
                            {{--<div class="d-flex justify-content-center">

                            </div>--}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{--End Of unit Index--}}

@endsection

@section('addCustomScripts')
<script>
    $(document).ready(function () {
        $ami = 'AMI_';
        $('table#tblMaintenanceItems').dataTable( {
            dom: 'Blfrtip',
            buttons: [
                //Copy Table
                {
                    extend:    'copyHtml5',
                    text:      '<i class="fa fa-copy"></i>',
                    titleAttr: 'Copy'
                },
                //EXCEl Sheet
                {
                    extend:    'excelHtml5',
                    text:      '<i class="fa fa-file-excel-o"></i>',
                    titleAttr: 'Excel'
                },
                //CSV Sheet
                //     {
                //         extend:    'csvHtml5',
                //         text:      '<i class="fa fa-file-o"></i>',
                //         titleAttr: 'CSV'
                //     },
                //PDF FILE
                // {
                //     extend:    'pdfHtml5',
                //     text:      '<i class="fa fa-file-pdf-o"></i>',
                //     titleAttr: 'PDF',
                //     orientation: 'landscape',
                //     pageSize: 'LEGAL',
                //     image: 'http://al-shahin.lo/img/logo.png',
                //     width: 150,
                //     opacity: 0.5,
                //     messageTop: 'PDF created by Buttons for DataTables.',
                //     filename: 'Data export',
                //     defaultStyle: {
                //        font: 'ArefRuqaa'
                //     }
                // },
                //PRINT Table
                {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i>',
                    exportOptions: {
                        columns: ':visible'
                    },
                    customize: function ( win ) {
                        $(win.document.body)
                            .css( 'font-size', '10pt' )
                    }
                },
                //JSON Collection
                {
                    text: '<i class="fa fa-file-code-o"></i>',
                    titleAttr: 'JSON Collection',
                    action: function ( e, dt, button, config ) {
                        var data = dt.buttons.exportData();

                        $.fn.dataTable.fileSave(
                            new Blob( [ JSON.stringify( data ) ] ),
                            'Export.json'
                        );
                    }
                },
                //HIDE Colmuns
                {
                    extend:    'colvis',
                    colvis: 'Change columns',
                    columnText: function ( dt, idx, title ) {
                        return (idx+1)+': '+title;
                    },
                    text:      '<i class="fa fa-spin fa-eye-slash"></i>',
                    titleAttr: 'Column visibility'
                },

            ],
            stateSave: true,
            lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
            processing: true,
            serverSide: true,
            ajax: window.location.href,//sys_base_url+'/strumis/customers',
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData:1, searchable:false },
                {data: 'id', name: 'id',visible:false},
                {data: 'item_name_ar', name: 'item_name_ar'},
                {data: 'item_name_en', name: 'item_name_en'},
                {data: 'alpha_code', name: 'alpha_code'},
                {data: 'item_description', name: 'item_description'},
                {data: 'item_image', name: 'item_image'},
                {data: 'itemPrimaryUnit.unit_name_en', name: 'itemPrimaryUnit.unit_name_en'},
                {data: 'itemSecondaryUnit.unit_name_en', name: 'itemSecondaryUnit.unit_name_en'},
                {data: 'types.type_name_ar', name: 'types.type_name_ar'},
                {data: 'machines.machine_name_ar', name: 'machines.machine_name_ar'},
                {data: 'tbl_options', name: 'tbl_options'}
            ],
            order: [[ 1, "desc" ]]
        });
        $(".item_name_en").on("keyup", function () {
            generate_item_desc();
        });
        $('.maintenance_machine_id').hide();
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
                $("#lifeSpan").val(null);
                $('#maintenance_machine_id').val(null);
                $('.maintenance_machine_id').hide();
            }
            generate_item_desc();
        });
        $('#maintenance_machine_id').on('change', function () {
            generate_item_desc();
        });

        $('#lifeSpan').on('change', function () {
            generate_item_desc();
        });

        function generate_item_desc() {

            var item_desc = "AMI";
            var item_name = $(".item_name_en").val();
            var maintenance_type = $("#maintenance_type_id").val();
            var machine_id = $("#maintenance_machine_id").val();
            var belongs_to = $("#item_belongs_to").val();
            var lifeSpanVal = $("#lifeSpan").val();


            var maintenance_typetx = $("#maintenance_type_id option:selected").text();
            var machine_idtx = $("#maintenance_machine_id option:selected").text();
            var belongs_totx = $("#item_belongs_to option:selected").text();


            //Add Machine To Item Description
            if (belongs_to == 'M' && machine_idtx.length > 0)
            {
                item_desc += '_' + machine_idtx;

                //Add Status Of Item If Used  For Long Or Short Time
                if ( lifeSpanVal != "" &&  lifeSpanVal !=null && (lifeSpanVal == 1 || lifeSpanVal == 0))
                {
                    if (lifeSpanVal == 1) {
                        item_desc += '_' + 'L';
                    }
                    else {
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
            $(".item_description").val(item_desc)

        }

        // ---------------------------------------------------------------------------------------------------------------------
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
