@extends('layouts.main')

@section('pageContent')


    <div class="col-md-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <form action="{{url('/industrySales/enquiry')}}" method="POST" >
                    @csrf
                    @method('POST')
                        <button type="submit" class="btn btn-primary btn-icon-anim"><i class="fa fa-plus"></i> Create Enquiry</button>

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
                            <table id="EnquiriesTable" class="table table-condensed table-hover table-bordered display txt-center" style="width: 100%;">
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                    <th> Enquiry ID </th>
                                    {{--<th>Status  </th>--}}
                                    <th> Enquiry </th>
                                    <th> Customers </th>
                                    <th> Contact </th>
                                    {{--<th> Address </th>--}}
                                    <th> Telephone </th>
                                    <th> Fax </th>
                                    <th> Cell/Mobile</th>
                                    <th> Email </th>
                                    {{--<th> Zip Code </th>--}}
                                    {{--<th> Parent Enquiry </th>--}}
                                    {{--<th> Parent Category </th>--}}
                                    {{--<th> Link To Estimate </th>--}}
                                    {{--<th> Project </th>--}}
                                    {{--<th> Enquiry Received </th>--}}
                                    {{--<th> Sales Area </th>--}}
                                    {{-- <th> Tender Return Date </th>
                                    <th> Sales Area </th>
                                    <th> Date Deadlined </th>
                                    <th> Building Type </th>
                                    <th> Order State Date </th>
                                    <th> Enquiry Size </th>
                                    <th> Steel Start Date </th>
                                    <th> Enquiry Weight </th> --}}

                                    <th>Options</th>
                                </tr>
                                </thead>

                                <tbody>
                                @php
                                    /*
                                @endphp
                                @forelse($enquiries as $enquiry)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$enquiry->Name}}</td>
                                        <td>@if($enquiry->customer){{$enquiry->customer->Name}}@else{{'New'}}@endif</td>
                                        <td>{{$enquiry->Contact}}</td>
                                        <td>{{$enquiry->Telephone}}</td>
                                        <td>{{$enquiry->Fax}}</td>
                                        <td>{{$enquiry->Mobile}}</td>
                                        <td>{{$enquiry->Email}}</td>
                                        {{--<td>{{$enquiry-> }}</td>--}}
                                        {{--<td>{{$enquiry-> }}</td>--}}
                                        {{--<td>{{$enquiry-> }}</td>--}}
                                        {{--<td>{{$enquiry-> }}</td>--}}
                                        {{--<td>{{$enquiry-> }}</td>--}}

                                        <td>
                                            <a href="{{url('/industrySales/enquiry')}}/{{$enquiry->EnquiryID}}">
                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm"><i
                                                            class="fa fa-folder-open"></i></button>
                                            </a>
                                            <form class="inline-block" method="post"
                                                  action="{{url('/industrySales/enquiry')}}/{{$enquiry->EnquiryID}}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                        class="btn btn-danger btn-icon-anim btn-square btn-xsm result btn-delete-item">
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
    </div>


@endsection

@section('addCustomScripts')
    <script>
        $(document).ready(function () {
            $('button.result').click(function () {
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
                }, function (isConfirmed) {
                    if (isConfirmed) {
                        clickedButton.closest('form').submit();
                    } else {
                        return false;
                    }
                });
            });
        });
    </script>
    <script>
        var today = new Date();
        today.setDate(today.getDate());
        $('div.datetimepicker1 input,div.datetimepickerDate input').datetimepicker({
            format: 'YYYY-MM-DD',
            maxDate: today
        });
        $(document).ready(function () {
            $('div.date').closest('div.row').hide();
            $('select.demoselect').change(function () {
                var demo = $(this).val();
                if (demo == 'date') {
                    $(this).siblings("div.row").show();
                } else {
                    $(this).siblings("div.row").hide();
                }
            });



            $('table#EnquiriesTable').dataTable( {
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
                    {data: 'EnquiryID', name: 'EnquiryID',visible:false},
                    {data: 'Name', name: 'Name'},
                    {data: 'customer.Name', name: 'customer.Name'},
                    {data: 'Contact', name: 'Contact'},
                    {data: 'Telephone', name: 'Telephone'},
                    {data: 'Fax', name: 'Fax'},
                    {data: 'Mobile', name: 'Mobile'},
                    {data: 'Email', name: 'Email'},
                    {data: 'tbl_options', name: 'tbl_options'}
                ],
                order: [[ 1, "desc" ]]
            });
        });
    </script>

@endsection

