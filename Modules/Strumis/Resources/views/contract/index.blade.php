@extends('layouts.main')

@section('pageContent')

    <div class="col-md-12">

        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <form action="{{url('/industrySales/contract')}}" method="POST" >
                    @csrf
                    @method('POST')
                        <button type="submit" class="btn btn-primary btn-icon-anim"><i class="fa fa-plus"></i> New Contract</button>
                </form>
                <div class="pull-left">
                    <h6 class="panel-title txt-dark"></h6>
                </div>
                <div class="clearfix"></div>
            </div>
            <br>

            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table id="ContractsTable" class="table table-condensed table-hover table-bordered display txt-center" style="width: 100%;">
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                    <th>Contract ID</th>
                                    <th>Contract Name</th>
                                    <th>Contract Description</th>
                                    <th>Contract Customer</th>
                                    <th>Project</th>
                                    <th>Enquiry </th>
                                    {{--<th>Estimate </th>--}}
                                    {{--<th>State </th>
                                    <th>Weight </th>--}}
                                    <th>Options</th>
                                </tr>
                                </thead>

                                <tbody>
                                @php
                                    /*
                                @endphp
                                @forelse($contracts as $contract)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{$contract->ContractID }}</td>
                                    <td>@if($contract->customer){{$contract->Name}}@else{{'New Contract'}}@endif</td>
                                    <td>{{$contract->Description }}</td>
                                    <td>@if($contract->customer){{$contract->customer->Name}}@endif</td>
                                    <td>@if($contract->project){{$contract->project->Name }}@endif</td>
                                    <td>@if($contract->enquiry){{$contract->enquiry->Name}}@endif</td>
                                    {{--<td>@if($contract->customer){{$contract->estimate }}@endif</td>--}}
                                    {{--<td>{{$contract-> state}}</td>
                                    <td>{{$contract-> weight}}</td>--}}

                                    <td>
                                        <a href="{{url('/industrySales/contract')}}/{{$contract->ContractID}}">
                                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm"><i class="fa fa-folder-open"></i></button>
                                        </a>
                                        <form class="inline-block frm_del_vClassification" method="post" action="{{url('/industrySales/contract')}}/{{$contract->ContractID}}">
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
                                @php
                                    */
                                @endphp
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
        $(document).ready(function(){
            $('button.result').click(function(){
                var clickedButton = $(this);
                swal({
                    title: '{{__('vms::vehicle.delete_query')}}',
                    text: '{{__('vms::vehicle.delete_body')}}',
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: '{{__('vms::vehicle.delete_element')}}',
                    confirmButtonColor: "red",
                    cancelButtonText: '{{__('vms::vehicle.cancel')}}',
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        clickedButton.closest('form').submit();
                    }else{
                        return false;
                    }
                });
            });

            $('table#ContractsTable').dataTable( {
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
                ajax: window.location.href,
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData:1, searchable:false },
                    {data: 'ContractID', name: 'ContractID',visible:false},
                    {data: 'Name', name: 'Name'},
                    {data: 'Description', name: 'Description'},
                    {data: 'customer.Name', name: 'customer.Name'},
                    {data: 'project.Name', name: 'project.Name'},
                    {data: 'enquiry.Name', name: 'enquiry.Name'},
                    {data: 'tbl_options', name: 'tbl_options'}
                ],
                order: [[ 1, "desc" ]]
            });
        });
    </script>
@endsection
