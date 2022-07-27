@extends('layouts.main')

@section('pageContent')

    <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Pieces Deliveried</h6>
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
                            @include('production::deliveries.piecesForm')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->

        <!-- /Form Row -->

        <div class="row">
            <div class="col-sm-12">
                <div class="panel panel-default border-panel card-view">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">All Deliveries</h6>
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
                                            <th>Name</th>
                                            <th>Mark</th>
                                            <th>Code</th>
                                            <th style="width: 10%"><input type="checkbox"></th>
                                            {{-- <th>Vechile Number</th>
                                            <th>Driver</th>
                                            <th>Arrival Date</th>
                                            <th>Departure Kilometres</th>
                                            <th>Arrival  Kilometres</th>
                                            <th>Delivery Note File</th>
                                            <th>Created By</th>
                                            <th>Created At</th> --}}
                                            <th style="width: 10%">Options</th>
                                        </tr>
                                        </thead>
    
                                        <tbody>
                                            {{-- @foreach($delivery_pieces as $item)
                                            <tr>
                                                <td>{{$loop->iteration}}</td>
                                                <td >{{$item->delivery_date}}</td>
                                                <td>{{$item->delivery_note_number}}</td>
                                                <td>{{$item->departure_date}}</td>
                                                <td>{{$item->job->contract->Name}}</td>
                                                <td>{{$item->vehicle->vehicle_plate_no_ar}}</td>
                                                <td>{{$item->vehicleDriver->employee_name_en}}</td>
                                                <td>{{$item->arrival_date}}</td>
                                                <td>{{$item->departure_km}}</td>
                                                <td>{{$item->arrival_km}}</td>
                                                <td>
                                                    <a href="{{route('deliveries.download', $item->id)}}" class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-download"></i>
                                                      </a>
                                                </td>
                                                <td>{{$item->user->name}}</td>
                                                
                                                <td>{{$item->created_at}}</td>
                                                
                                                <td>
                                                   <a href="{{route('deliveries.edit',['id'=>$item->id])}}">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                  </a>
                                                <form class="inline-block frm_del_vtype" method="post" action="{{route('deliveries.destroy',$item->id)}}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                                </form>
                                                <a href="{{route('deliveriesPieces.index',['id'=>$item->id])}}">
                                                    <button class="btn btn-warning btn-icon-anim btn-square btn-xsm">
                                                       Go
                                                    </button>
                                                  </a>
                                                </td>
                                            </tr>
                                            @endforeach --}}
                                       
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

            

            $('#zone_id').change(function() {
                var zone_id = $(this).val();
                $("#building_id").empty();
                if(zone_id)
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('buildings.byZone')}}",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        id: zone_id,
                    },
                    beforeSend: function() {
                        blockElement($('body'));
                    },
                    success: function(res) {
                        $.each(res, function(key, value) {
                            $('#building_id').append($("<option/>", {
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

            

$('#frmGetDvPieces').submit(function(e) {
    e.preventDefault();
    var url = $(this).attr('action');
    var building_id = $('#building_id').val();
    if(building_id)
    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url,
        dataType: 'json',
        type: 'POST',
        data: {
            building_id,
        },
        beforeSend: function() {
            blockElement($('body'));
        },
        success: function(res) {
            console.log(res);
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
