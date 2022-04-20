@extends('layouts.main')

@section('addStyles')

@endsection

@section('pageContent')

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">الملفات الموردة</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="tekla_records_table" class="table table-condensed table-hover table-bordered display txt-center" style="width: 100%;" >
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>{{__('Mark Name')}}</th>
                                        <th>{{__('Quantity (Piece)')}}</th>
                                        <th>{{__('Profile Name')}}</th>
                                        <th>{{__('Profile Size')}}</th>
                                        <th>{{__('Lenght (mm/Piece)')}}</th>
                                        <th>{{__('Area (M2/Piece)')}}</th>
                                        <th>{{__('Weight (KG/Piece)')}}</th>
                                        <th>{{__('Options')}}</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($records as $record)
                                        <tr @if(empty($record->name) || empty($record->quantity) || empty($record->profile_name) || empty($record->profile_size) || empty($record->length) || empty($record->area) || empty($record->weight))class="bg-danger txt-light"@endif>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{ $record->name }}</td>
                                            <td>{{ $record->quantity }}</td>
                                            <td>{{ $record->profile_name }}</td>
                                            <td>{{ $record->profile_size }}</td>
                                            <td>{{ $record->length }}</td>
                                            <td>{{ $record->area }}</td>
                                            <td>{{ $record->weight }}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/editRecord/{{$record->id}}" target="_blank">
                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-download"></i>
                                                    </button>
                                                </a>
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


@endsection

@section('addCustomScripts')
    <script src="{{Module::asset('Vms:js/vehicle.js')}}"></script>
@endsection
