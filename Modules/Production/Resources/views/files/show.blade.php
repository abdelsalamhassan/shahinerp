@extends('layouts.main')

@section('addStyles')
    <style>
        tr.bg-red:hover{
            color: #0c0c0c !important;
        }
    </style>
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
                                    @forelse($file->records as $record)
                                        <tr @if(empty($record->name) || empty($record->quantity) || empty($record->profile_name) || empty($record->profile_size) || empty($record->length) || empty($record->area) || empty($record->weight))class="bg-red txt-light"@endif>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{ $record->name }}</td>
                                            <td>{{ $record->quantity }}</td>
                                            <td>{{ $record->profile_name }}</td>
                                            <td>{{ $record->profile_size }}</td>
                                            <td>{{ $record->length }}</td>
                                            <td>{{ $record->area }}</td>
                                            <td>{{ $record->weight }}</td>
                                            <td>
                                                @if(!$file->is_imported)
                                                <a href="{{route('teklaRecord.edit',$record->id)}}">
                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                </a>
                                                @else
                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm" disabled>
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                    @endforelse
                                    </tbody>

                                    @if($errorsCount === 0)
                                        <tfoot>
                                            <tr>
                                                <td colspan="9">
                                                    <form action="{{route('teklaFile.import',$file->id)}}" id="import_tekla_records_frm" class="inline-block" method="post">
                                                        @csrf
                                                        <button type="submit" class="btn btn-primary btn-icon btn-icon-anim">
                                                            <span>Import Tekla File Data</span>
                                                            <i class="fa fa-exchange"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    @endif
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
    <script>
        $(document).ready(function(){
        @if(!$file->is_imported)
            if($('tr.bg-red').length){
                document.getElementsByClassName('bg-red')[0].scrollIntoView({
                    behavior: 'smooth'
                });
                showError("Error", "Some errors need to be fixed before importing data");
            }else{
                document.getElementById('import_tekla_records_frm').scrollIntoView({
                    behavior: 'smooth'
                });
            }
        @endif
        });
    </script>
@endsection
