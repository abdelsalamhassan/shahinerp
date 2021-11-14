<!DOCTYPE html>
<html lang="ar">
<head>
    <title>{{__('maintenance::maintenance.jobOrder')}}</title>
    <style>
        @page {
            size: A4;
            margin-top: 10px;
            margin-bottom: 10px;
            margin-left: 10px;
            margin-right: 10px;
        }
        @media print {
            /*html, body {
                width: 210mm;
                height: 297mm;
            }*/
            /*#sign_footer{
                background: url('{{asset("img/reports/vms_request_sign.png")}}') no-repeat;
                width  : 1024px;
                height : 150px;
                background-size : contain;
                margin:auto;
                margin-top: 35px;
                !*position:absolute;
                bottom:100px;
                left:auto;*!
            }*/
            #footer {
                background: url('{{asset("img/reports/footer.png")}}') no-repeat;
                width  : 1024px;
                height : 60px;
                background-size : contain;
                background-position: center;
                margin:auto;
                /*position:absolute;
                bottom:10px;
                left:0;*/
            }
            /* ... the rest of the rules ... */
            table, tr, td, th, tbody, thead, tfoot {
                page-break-inside: avoid !important;
            }
        }
        @font-face {
            font-family: 'droidkufi';
            src: url("{{asset("fonts/droidkufi-regular.eot")}}");
            src: url("{{asset("fonts/droidkufi-regular.woff")}}") format('woff'), url("{{asset("fonts/droidkufi-regular.ttf")}}") format('truetype'), url("{{asset("fonts/droidkufi-regular.svg")}}") format('svg');
            font-weight: normal;
            font-style: normal;
        }
        #headcontainer {
            background: url('{{asset("img/reports/pub_report_head.png")}}') no-repeat;
            width  : 1024px;
            height : 150px;
            background-size : contain;
            margin:auto;
        }
        #footer {
            background: url("{{asset('img/reports/footer.png')}}") no-repeat;
            width  : 100%;
            height : 60px;
            background-size : contain;
            background-position: center;
            margin:auto;
            /*position:absolute;
            bottom:10px;*/
        }
        #sign_footer{
            background: url('{{asset("img/reports/vms_request_sign.png")}}') no-repeat;
            width  : 1024px;
            height : 150px;
            background-size : contain;
            margin:auto;
            margin-top:35px;
        }
        td.tbl_td{
            border-bottom:1px solid #ccc;
            height:25px;
            text-align:center;
        }
        body div{
            direction:ltr !important;
        }
        .bg-primary{
            background-color: #a3b0c9;
        }
    table, tr, td, th, tbody, thead, tfoot {
        page-break-inside: avoid !important;
    }
</style>
</head>
<body @if(app()->getLocale() == 'en')style="width:100%;direction: ltr !important;" @else style="width:100%;direction: rtl !important;"@endif>
<div id="headcontainer">
    <table style="width:100%;direction: ltr !important;" border="0">
        <tr>
            <td style="height:150px;width:830px;">
                <table border="0" style="margin-top:35px;width: 100%;text-align: center;">
                    <tr>
                        <td style="color: grey;font-size: 36px;font-weight: bold;width: 50%;">{{$reportTitle_en}}</td>
                        <td style="color: grey;font-size: 36px;font-weight: bold;">{{$reportTitle}}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;font-size: 19px;">{{$storeName_en}}</td>
                        <td style="font-weight: bold;font-size: 19px;">{{$storeName}}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</div>
<div>

    <fieldset style="direction: rtl;margin-top: 5px;text-align: center;">
        <legend style="font-size: 21px;font-weight: bold">{{__('maintenance::maintenance.JODetails')}}</legend>

        <table align="center" style="width:100%;direction: rtl !important;font-size: large;" border="1">
            <tbody>
            <tr>
                <th style="width:11%;" class="bg-primary txt-light">{{__('maintenance::maintenance.job_number')}}</th>
                <td style="width:22%;">{{ $card->job_order_number }}</td>
                <th style="width:11%;"  class="bg-primary txt-light">{{__('vms::vehicle.vehicle_service_location_id')}}</th>
                <td>{{ $card->location->ar_name.'/'.$card->location->en_name }}</td>
                <th style="width:11%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.received_by')}}</th>
                <td>{{$card->receivedBy->employee_number }} - {{$card->receivedBy->employee_name }}</td>
            </tr>

            <tr>
                <th style="width:11%;"  class="bg-primary txt-light">{{__('vms::vehicle.added_by')}}</th>
                <td>{{ $card->user->name }}</td>
                <th style="width:11%;"  class="bg-primary txt-light">{{__('vms::vehicle.added_date')}}</th>
                <td>{{ $card->created_at }}</td>
                <th style="width:11%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.closed_at')}}</th>
                <td>{{ $card->closed_at}}</td>
            </tr>
            </tbody>
        </table>
    </fieldset>

    @if($storeIssues)
    <fieldset style="direction: rtl;margin-top: 15px;text-align: center;">
        <legend style="font-size: 21px;font-weight: bold">{{__('maintenance::maintenance.itemPartsServices')}}</legend>

        <table style="width: 100%;text-align:center;font-size:large;direction: rtl;" border="1" >
            <thead class="bg-primary txt-light">
            <tr>
                <th>#</th>
                <th>{{__('maintenance::maintenance.entry_code')}}</th>
                <th>{{__('maintenance::maintenance.item_description')}}</th>
                <th>{{__('vms::vehicle.item_type')}}</th>
                <th>{{__('vms::vehicle.quantity')}}</th>
                <th>{{__('vms::vehicle.total_price')}}</th>
            </tr>
            </thead>

            <tbody>
            @forelse($storeIssues as $issue )
                <tr>
                    <td>{{$loop->iteration }}</td>
                    <td>{{ $issue->entry->code }}</td>
                    <td>{{ $issue->item->item_description }}</td>
                    <td>{{ $issue->item->types->type_name_ar.'/'.$issue->item->types->type_name_en }}</td>
                    <td>{{ $issue->secondary_quantity }} - {{ $issue->item->itemSecondaryUnit->unit_name_ar.'/'.$issue->item->itemSecondaryUnit->unit_name_en }}</td>
                    <td>{{ $issue->total_price }}</td>
                </tr>
            @empty
            @endforelse
            </tbody>
        </table>

    </fieldset>
    @endif
     @if($serviceIssues)
    <fieldset style="direction: rtl;margin-top: 15px;text-align: center;">
        {{-- <legend style="font-size: 21px;font-weight: bold">{{__('maintenance::maintenance.itemPartsServices')}}</legend> --}}
        <table style="width: 100%;text-align:center;font-size:large;direction: rtl;" border="1" >
            <thead class="bg-primary txt-light">
            <tr>
                <th>#</th>
                <th>Service Name</th>
                {{-- <th>Service Description</th> --}}
                <th>{{__('vms::vehicle.quantity')}}</th>
                <th>{{__('vms::vehicle.total_price')}}</th>
            </tr>
            </thead>

            <tbody>
            @forelse($serviceIssues as $issue )
                <tr>
                    <td>{{$loop->iteration }}</td>
                    <td>{{ $issue->service->service_name }}</td>
                    <td>{{ $issue->service_quantity }}</td>
                    <td>{{ $issue->s_total_price }}</td>
                </tr>
            @empty
            @endforelse
            </tbody>
        </table>

    </fieldset>
    @endif
    @if(count($works)>0)
    <fieldset style="direction: rtl;margin-top: 15px;text-align: center;">
        <legend style="font-size: 21px;font-weight: bold">{{__('maintenance::maintenance.work_performed')}}</legend>

        <table style="width: 100%;text-align:center;font-size:large;direction: rtl;" border="1" >
            <thead class="bg-primary txt-light">
            <tr>
                <th>#</th>
                <th>{{__('maintenance::maintenance.employeeData')}}</th>
                <th>{{__('maintenance::maintenance.workPerformed')}}</th>
                <th>{{__('maintenance::maintenance.workTime')}}</th>
                <th>{{__('maintenance::maintenance.hourCost')}}</th>
                <th>{{__('maintenance::maintenance.totalCost')}}</th>

            </tr>
            </thead>

            <tbody>
            @forelse($works as $work)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>{{$work->employee->employee_number}} - {{$work->employee->employee_name}}</td>
                    <td>{{$work->work_description}}</td>
                    <td style="direction: ltr !important;">{{str_pad($work->work_hours,2,'0',STR_PAD_LEFT)}} : {{str_pad($work->work_minutes,2,'0',STR_PAD_LEFT)}}</td>
                    <td>{{$work->hour_salary}}</td>
                    <td>{{$work->total_work_cost}}</td>
                </tr>
            @empty
            @endforelse
            </tbody>
        </table>
    </fieldset>
    @endif
    <fieldset style="direction: rtl;margin-top: 15px;margin-bottom: 15px;text-align: center;">
        <legend style="font-size: 21px;font-weight: bold">{{__('maintenance::maintenance.jobOrderCost')}}</legend>

        <table style="width: 100%;text-align:center;font-size:large;direction: rtl;font-weight: bold;" border="1" >
            <tr>
                <td class="bg-primary txt-light" style="width: 30%;">{{__('maintenance::maintenance.totalCost')}}</td>
                <td>{{$total_cost}}</td>
            </tr>
        </table>
    </fieldset>
     <fieldset style="direction: rtl;margin-top: 5px;text-align: center;">
        <legend style="font-size: 21px;font-weight: bold">{{__('maintenance::maintenance.JODetailsStarted')}}</legend>

        <table class="JobOrder" align="center" style="width:100%;direction: rtl !important;font-size: large;" border="1">
            <tbody>
            <tr>
                <th style="width:50%;" class="bg-primary txt-light">{{__('maintenance::maintenance.job_order_problem')}}</th>
                <th style="width:50%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.inspection_before_work')}}</th>
            </tr>

                <tr>
                     <td style="width:50%;">{{ $card->job_order_problem }}</td>
                <td style="width:50%;">{{ $card->inspection_before_work }}</td>
            </tr>

            </tbody>
        </table>
    </fieldset>
     <fieldset style="direction: rtl;margin-top: 5px;text-align: center;">
        <legend style="font-size: 21px;font-weight: bold">{{__('maintenance::maintenance.JODetailsFinished')}}</legend>

        <table class="JobOrder" align="center" style="width:100%;direction: rtl !important;font-size: large;" border="1">
            <tbody>

           <tr>
              <th style="width:50%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.work_performed')}}</th>
                <th style="width:50%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.inspection_after_work')}}</th></tr>
            <tr>

                <td style="width:50%;">{{ $card->work_performed }}</td>
                <td style="width:50%;">{{ $card->inspection_after_work }}</td>
            </tr>
            </tbody>
        </table>
    </fieldset>

</div>
<div id="footer"></div>
<script src="{{asset('vendors/bower_components/jquery/dist/jquery.min.js')}}"></script>
<script>
    $(document).ready(function () {
        window.print();
    });
</script>
</body>
</html>
