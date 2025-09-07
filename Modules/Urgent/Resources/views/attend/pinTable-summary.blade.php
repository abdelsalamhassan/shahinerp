
@extends('layouts.main')
@section('pageContent')
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">

                <div class="panel-heading">
                    <div class="pull-right">
                        <a href="{{ route('attendance.index') }}" class="btn btn-primary fa fa-arrow-left me-1 btn-light btn-sm">
                             الرجوع الى صفحة الغياب الرئيسية
                        </a>

                        <a href="{{ route('pinTable.summary.export', [
                            'pin' => request('pin'),
                            'from_date' => request('from_date'),
                            'to_date' => request('to_date')]) }}"
                           class="btn btn-primary fa fa-file-excel-o btn-light btn-sm">
                            اصدار ملف اكسل
                        </a>
                    </div>

                    <div class="pull-left">
                        {{--<h6 class="panel-title txt-dark">{{__('urgent::vehicle.attendance')}}</h6>--}}
                        <h6 class="panel-title txt-dark"> ملخص ملف الغياب</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>

                <div class="panel-wrapper collapse in">
                    <div class="panel-body">

                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="pin-summary-table" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th class="text-center">PIN: رقم الموظف</th>
                                        <th class="text-center">Total Overtime: اجمالى الاضافى</th>
                                        <th class="text-center">Total Discounts: اجمالى الخصومات</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <!-- Data will be loaded via AJAX -->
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
    <script>
        $(document).ready(function() {

            var table = $('#pin-summary-table').DataTable({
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
                serverSide:true,
                processing:true,
                ajax: {
                    url: "{{ route('pinTable.summary') }}",
                    data: function(d) {
                        d.pin = "{{ $searchPin }}"; // Laravel blade passes the value
                        d.from_date = "{{ $from ?? '' }}";
                        d.to_date = "{{ $to ?? '' }}";
                    }
                },
                // dom: '<"top"lf>rt<"bottom"ip>',
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search...",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    infoEmpty: "Showing 0 to 0 of 0 entries",
                    infoFiltered: "(filtered from _MAX_ total entries)",
                    zeroRecords: "No matching records found",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "Next",
                        previous: "Previous"
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
                    { data: 'pin', name: 'pin' },
                    { data: 'total_overtime', name: 'total_overtime' },
                    { data: 'total_discounts', name: 'total_discounts' }
                ],
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
               // pageLength: 25,
                initComplete: function() {
                    // Add border to table after initialization
                    $('#pin-summary-table').css('border', '1px solid #dee2e6');
                },
                order: [[ 1, "desc" ]]
            });
            var pinFromQuery = "{{ request('pin') }}";

            if (pinFromQuery) {
                // Delay until DataTable fully loads, then apply the filter
                setTimeout(() => {
                    let input = $('#pin-summary-table_filter input');
                    input.val(pinFromQuery);
                    input.trigger('input');
                }, 500);
            }
        });
    </script>
@endsection