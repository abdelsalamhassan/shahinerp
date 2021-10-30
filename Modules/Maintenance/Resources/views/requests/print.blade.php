<!DOCTYPE html>
<html lang="ar">
<head>
    <title>{{__('maintenance::maintenance.MRDetails')}}</title>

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
<body>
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

    <fieldset style="direction: ltr;margin-top: 5px;text-align: center;">
        <legend style="font-size: 21px;font-weight: bold">Maintenance Request Details</legend>

        <table align="center" style="width:100%;direction: ltr !important;font-size: large;" border="1">
            <tbody>
             <tr>
                <th style="width:10%;" class="bg-primary txt-light">{{__('maintenance::maintenance.request_number')}}</th>
                <td style="width:15%;">{{ $maintenanceRequest->request_number }}</td>
                <th style="width:10%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.date')}}</th>
                <td style="width:15%;">{{$maintenanceRequest->request_date}}</td>
                <th style="width:10%;" class="bg-primary txt-light">{{__('maintenance::maintenance.machine')}}</th>
                <td style="width:15%;">{{ $maintenanceRequest->machine->machine_description }}</td>
                <th style="width:10%;" class="bg-primary txt-light">{{__('maintenance::maintenance.added_by')}}</th>
                <td style="width:15%;">{{ $maintenanceRequest->formanCreator->name }}</td>
            </tr>

            @if($maintenanceRequest->is_accepted !== null)
                <tr>

                    <th style="width:10%;"  class="bg-primary txt-light">{{$maintenanceRequest->is_accepted ? __('maintenance::maintenance.accepted_by') : __('maintenance::maintenance.rejected_by') }}</th>
                    <td style="width:15%;direction: ltr !important;" >{{$maintenanceRequest->maintenanceLabor->name }}</td>
                    <th style="width:10%;"  class="bg-primary txt-light">{{$maintenanceRequest->is_accepted ? __('maintenance::maintenance.accepted_at') : __('maintenance::maintenance.rejected_at') }}</th>
                    <td style="width:15%;">{{ $maintenanceRequest->accepted_at }}</td>

                    @if($maintenanceRequest->is_finished)
                    <th style="width:10%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.finished_by')}}</th>
                    <td style="width:15%;direction: ltr !important;" >{{$maintenanceRequest->maintenanceEngineer->name }}</td>
                    <th style="width:10%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.finished_at')}}</th>
                    <td style="width:15%;direction: ltr !important;" >{{$maintenanceRequest->finished_at }}</td>
                    @else
                    <th style="width:10%;"  class="bg-primary txt-light"></th>
                    <td style="width:15%;"></td>
                    <th style="width:10%;" class="bg-primary txt-light"></th>
                    <td style="width:15%;"></td>
                    @endif
                </tr>
            @endif
            @if($maintenanceRequest->is_received)
                <tr>
                    <th style="width:10%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.received_by')}}</th>
                    <td style="width:15%;direction: ltr !important;" >{{$maintenanceRequest->formanReceiver->name }}</td>
                    <th style="width:10%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.received_at')}}</th>
                    <td style="width:15%;direction: ltr !important;" >{{$maintenanceRequest->received_at }}</td>
                    @if($maintenanceRequest->is_closed)
                    <th style="width:10%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.closed_by')}}</th>
                    <td style="width:15%;">{{ $maintenanceRequest->maintaenanceSystemManager->name }}</td>
                    <th style="width:10%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.closed_at')}}</th>
                    <td style="width:15%;direction: ltr !important;" >{{ $maintenanceRequest->closed_at }}</td>
                     @else
                    <th style="width:10%;"  class="bg-primary txt-light"></th>
                    <td style="width:15%;"></td>
                    <th style="width:10%;" class="bg-primary txt-light"></th>
                    <td style="width:15%;"></td>
                    @endif
                </tr>
            @endif
            </tbody>
        </table>
    </fieldset>

    @if($storeIssues)
    <fieldset style="direction: rtl;margin-top: 15px;text-align: center;">
        <legend style="font-size: 21px;font-weight: bold">{{__('maintenance::maintenance.itemPartsServices')}} : <strong style="color:red">{{doubleval($storeIssues->sum('total_price'))}}  {{__('vms::vehicle.sar')}}</strong></legend>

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
         {{-- <fieldset style="direction: rtl;margin-top: 15px;text-align: center;">
        <legend style="font-size: 21px;font-weight: bold">{{__('maintenance::maintenance.itemPartsServices')}} : <strong style="color:red">{{doubleval($storeIssues->sum('total_price'))}}  {{__('vms::vehicle.sar')}}</strong></legend>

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
            @forelse($serviceIssues as $issue )
                <tr>
                    <td>{{$loop->iteration }}</td>
                    <td>{{ $issue->serviceIssue->service_name }}</td>
                    <td>{{ $issue->service_quantity}}</td>
                    <td>{{ $issue->s_total_price}}</td>
                    <td>{{ $issue->total_price }}</td>
                </tr>
            @empty
            @endforelse
            </tbody>
        </table>

    </fieldset> --}}
    @endif
    @if(count($works)>0)
    <fieldset style="direction: rtl;margin-top: 15px;text-align: center;">
        <legend style="font-size: 21px;font-weight: bold">{{__('maintenance::maintenance.work_performed')}} :  <strong style="color:red">{{doubleval($maintenanceRequest->works()->sum('total_work_cost'))}}  {{__('vms::vehicle.sar')}}</strong></legend>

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
    <fieldset style="direction: ltr;margin-top: 15px;margin-bottom: 15px;text-align: center;">
        <legend style="font-size: 21px;font-weight: bold">{{__('maintenance::maintenance.jobOrderCost')}}</legend>

        <table style="width: 100%;text-align:center;font-size:large;direction: ltr;font-weight: bold;" border="1" >
            <tr>
                <td class="bg-primary txt-light" style="width: 50%;">{{__('maintenance::maintenance.totalCost')}}</td>
                <td><strong style="color:red">{{$maintenanceRequest->total_cost}}  {{__('vms::vehicle.sar')}}</strong></td>
            </tr>
            <tr>
                <td class="bg-primary txt-light" style="width: 50%;">{{__('maintenance::maintenance.workTime')}}</td>
                <td><strong style="color:red">{{$maintenanceRequest->maintenance_time}}  {{__('maintenance::maintenance.minutes')}}</strong></td>
            </tr>
        </table>
    </fieldset>
     <fieldset style="direction: rtl;margin-top: 5px;text-align: center;">
        <legend style="font-size: 21px;font-weight: bold">{{__('maintenance::maintenance.JODetailsStarted')}}</legend>

        <table class="JobOrder" align="center" style="width:100%;direction: rtl !important;font-size: large;" border="1">
            <tbody>
            <tr>
                <th style="width:50%;" class="bg-primary txt-light">{{__('maintenance::maintenance.MRProblem')}}</th>
                <th style="width:50%;"  class="bg-primary txt-light">{{__('maintenance::maintenance.inspection_before_work')}}</th>
            </tr>

                <tr>
                     <td style="width:50%;">{{ $maintenanceRequest->problem }}</td>
                <td style="width:50%;">{{ $maintenanceRequest->inspection_before_work }}</td>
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

                <td style="width:50%;">{{ $maintenanceRequest->work_performed }}</td>
                <td style="width:50%;">{{ $maintenanceRequest->inspection_after_work }}</td>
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
