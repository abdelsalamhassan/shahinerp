
@extends('layouts.main')
<style>
    #attendance-table tfoot tr.table-success {
        position: sticky;
        bottom: 40px; /* ارتفاع صف الـ Grand Total تحت */
        background-color: #d1e7dd !important; /* لون table-success */
        font-weight: bold;
        z-index: 6;
    }

    #attendance-table tfoot tr.table-primary {
        position: sticky;
        bottom: 0;
        background-color: #cfe2ff !important; /* لون table-primary */
        font-weight: bold;
        z-index: 5;
    }
</style>

@section('pageContent')


    <div class="modal fade" id="attendanceModel" aria-hidden="true" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title" id="modalHeading"></h5>
                </div>
                <!-- Form Row -->
                <div class="row" style="margin: auto;">
                    <div class="col-md-12">
                        <div class="panel panel-default card-view border-panel">
                            <div class="refresh-container">
                                <div class="la-anim-1"></div>
                            </div>

                            <div>
                                <div  class="panel-body">
                                    <div class="form-wrap">
                                        <div class="form-body">

                                            {{--<form id="uploadForm" action="{{ route('attendance.process') }}" method="POST" enctype="multipart/form-data">--}}
                                            <form name="uploadForm" id="uploadForm" method="post" role="form" enctype="multipart/form-data">
                                                {{--@csrf--}}
                                                <input type="hidden" name="attendance_id" id="attendance_id" class="form-control">
                                                <div class="form-body">
                                                    <div class="row" >
                                                        <div class="form-group col-md-5">
                                                            {{--<label for="file">Select Excel File</label>--}}
                                                            <label for="file">اختر ملف الاكسل</label>
                                                            <input type="file" class="form-control-file" id="file" name="file" required accept=".xlsx,.xls">
                                                            <div id="fileFeedback" class="text-success font-weight-bold mt-2"></div>
                                                            @error('file')
                                                            <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Form Row -->
                <div class="modal-footer">
                    <button type="submit" id="submitBtn" form="uploadForm" class="btn btn-primary fa fa-plus" style="height: 40px;width: 130px;">
                    </button>
                    <button type="button" class="btn btn-default" data-dismiss="modal" style="width: 90px;height: 40px">{{__('vms::vehicle.close')}}</button>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">

                <div class="panel-heading">
                    <div class="pull-right">
                        {{--<a href="{{ route('attendance.upload') }}" class="btn btn-primary fa fa-upload " class="btn btn-light btn-sm text-primary"--}}
                        <a href="#collapse_1" class="btn btn-primary fa fa-upload me-1" class="btn btn-light btn-sm text-primary"
                           id="addAttendance" data-toggle="collapse"  aria-expanded="true">
                            {{--{{__('urgent::vehicle.upload New File')}}--}}
                                    تحميل ملف جديد
                        </a>

                        <a href="#" id="go-to-summary" class="btn btn-primary fa fa-list-ol me-1">
                            ملخص الغياب
                        </a>

                        <a href="#" id="export-excel" class="btn btn-primary fa fa-file-excel-o me-1">
                            اصدار ملف اكسل
                        </a>
                    </div>

                    <div class="pull-left">
                        {{--<h6 class="panel-title txt-dark">{{__('urgent::vehicle.attendance')}}</h6>--}}
                        <h6 class="panel-title txt-dark">ملف الغياب</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>

                <div class="panel-wrapper collapse in">
                    <div class="panel-body">

                        <div class="row mb-3">
                            <div class="col-md-1">
                                <h6 class="panel-title txt-dark">من تاريخ:</h6>
                            </div>
                            <div class="col-md-3" style="margin-right: -50px;">
                                  <input type="date" id="from_date" class="form-control" placeholder="من تاريخ">
                            </div>
                            <div class="col-md-1">
                                <h6 class="panel-title txt-dark">إلى تاريخ:</h6>
                            </div>
                            <div class="col-md-3" style="margin-right: -50px;">
                                 <input type="date" id="to_date" class="form-control" placeholder="إلى تاريخ">
                            </div>
                            <div class="col-md-2">
                                <button id="filterDates" class="btn btn-primary">فلترة</button>
                            </div>
                        </div>

                        <div class="table-wrap" style="margin-top: 20px;">
                            <div class="table-responsive">
                                <table id="attendance-table" class="table table-condensed table-hover table-bordered display txt-center">
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th class="text-center">PIN: رقم الموظف</th>
                                        <th class="text-center">Check-in: بصمةالدخول</th>
                                        <th class="text-center">Break-in: بداية الراحة</th>
                                        <th class="text-center">Break-out: نهاية الراحة</th>
                                        <th class="text-center">Check-out: بصمة الخروج</th>
                                        <th class="text-center">Date: التاريخ</th>
                                        <th class="text-center">Overtime: الاضافى</th>
                                        <th class="text-center">Discounts: الخصومات</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <!-- Data will be loaded via AJAX -->
                                    </tbody>
                                    {{--@if(!empty(searchedPin))--}}
                                    <tfoot>
                                    @if(!empty($searchedPin))
                                        <tr class="table-success fw-bold">
                                            <td colspan="7" class="text-end">Total for PIN {{ $searchedPin }}:</td>
                                            <td class="text-center">{{ $totalOvertime ?? '0:00' }}</td>
                                            <td class="text-center">{{ $totalDiscounts ?? '0:00' }}</td>
                                        </tr>
                                    @endif

                                    <tr class="table-primary fw-bold">
                                        <td colspan="7" class="text-end">Grand Total (All Employees):</td>
                                        <td class="text-center" id="grand-total-overtime">0:00</td>
                                        <td class="text-center" id="grand-total-discounts">0:00</td>
                                    </tr>
                                    </tfoot>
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

            $('#addAttendance').click(function (e) {
                e.preventDefault();

                $("#uploadForm")[0].reset();
                //$('input#attendance_id').val('');
                $('input[type=hidden]').val('');

                {{--$("#modalHeading").html("{{__('urgent::vehicle.upload Attendance File')}}");--}}
                $("#modalHeading").html("تحميل ملف الغياب");
                {{--$("#submitBtn").html(" {{__('urgent::vehicle.add_data')}}");--}}
                $("#submitBtn").html(" اضف الملف");

                $('#attendanceModel').modal('show');
            });

            $('#uploadForm').submit(function (e) {
                e.preventDefault();

                var formData = new FormData($('#uploadForm')[0]);

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data:formData, //get all values from Form and then pass this Values to URL.
                     url: "{{ route('attendance.process') }}",
                    type:"POST",
                    dataType:'json',
                    processData: false,
                    contentType: false,
                    cache: false,
                    success: function (data) {
                        if (data.success) {
                            $('#uploadForm')[0].reset();
                            window.location.href = data.data.redirect_url;
                            showSuccess("Success", data.message);
                            table.draw();
                        }
                    },
                    error: function (error) {
                        var err = JSON.parse(error.responseText);
                        if (typeof err.errors[0] !== "undefined")
                            showError('error', err.errors[0]);
                        else
                            showError('error', err.message);
                    },
                });
            });

            var table = $('#attendance-table').DataTable({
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
                lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
                serverSide:true,
                processing:true,
                ajax: {
                    url: "{{ route('attendance.index') }}",
                    data: function(d) {
                        d.from_date = $('#from_date').val();
                        d.to_date = $('#to_date').val();
                        d.pin = "{{ $searchPin ?? '' }}";
                        // No need to pass pin — already handled via DataTables built-in search
                        //let DataTables handle the search value using the DataTable built-in search text box.
                    }
                },
                drawCallback: function(settings) {
                    var response = settings.json;
                    if (response) {
                        $('#grand-total-overtime').text(response.grand_overtime ?? '0:00');
                        $('#grand-total-discounts').text(response.grand_discounts ?? '0:00');
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
                    {data: 'pin', name: 'pin', className: 'text-center'},
                    {
                        data: 'check_in',
                        name: 'check_in',
                        className: 'text-center',
                        render: function(data) {
                            return data ? data : '<span class="text-muted">لايوجد</span>';
                        }
                    },
                    {
                        data: 'break_check_in',
                        name: 'break_check_in',
                        className: 'text-center',
                        render: function(data) {
                            return data ? data : '<span class="text-muted">لايوجد</span>';
                        }
                    },
                    {
                        data: 'break_check_out',
                        name: 'break_check_out',
                        className: 'text-center',
                        render: function(data) {
                            return data ? data : '<span class="text-muted">لايوجد</span>';
                        }
                    },
                    {
                        data: 'check_out',
                        name: 'check_out',
                        className: 'text-center',
                        render: function(data) {
                            return data ? data : '<span class="text-muted">لايوجد</span>';
                        }
                    },
                    {
                        data: 'date',
                        name: 'date',
                        className: 'text-center'
                    },
                    {
                        data: 'overtime',
                        name: 'overtime',
                        className: 'text-center',
                        render: function(data) {
                            return data ? data : '<span class="text-muted">لايوجد</span>';
                        }
                    },
                    {
                        data: 'discounts_for_lateness',
                        name: 'discounts_for_lateness',
                        className: 'text-center',
                        render: function(data) {
                            return data ? data : '<span class="text-muted">لايوجد</span>';
                        }
                    }
                ],
                order: [[ 1, "desc" ]]
            });

            document.getElementById('go-to-summary').addEventListener('click', function(e) {
                e.preventDefault();

                let pin = $('#attendance-table_filter input').val(); // pin from search box
                let fromDate = document.getElementById('from_date').value;
                let toDate = document.getElementById('to_date').value;

                if (!pin) {
                    alert('من فضلك ابحث برقم PIN أولاً');
                    return;
                }

                let url = "{{ route('pinTable.summary') }}"
                    + "?pin=" + encodeURIComponent(pin)
                    + "&from_date=" + encodeURIComponent(fromDate)
                    + "&to_date=" + encodeURIComponent(toDate);

                window.location.href = url;
            });


            $('#filterDates').on('click', function() {
                table.draw();
            });

            $('#export-excel').on('click', function(e) {
                e.preventDefault();

                const pin = $('#attendance-table_filter input').val();
                const fromDate = $('#from_date').val();
                const toDate = $('#to_date').val();

                if (!fromDate || !toDate) {
                    const exportUrl = `{{ route('attendance.export') }}?pin=${encodeURIComponent(pin)}`;
                     window.location.href = exportUrl;
                }

                // Construct the dynamic export URL with query parameters
                const exportUrl = `{{ route('attendance.export') }}?pin=${encodeURIComponent(pin)}&from_date=${fromDate}&to_date=${toDate}`;

                window.location.href = exportUrl;
            });


        });
    </script>
@endsection