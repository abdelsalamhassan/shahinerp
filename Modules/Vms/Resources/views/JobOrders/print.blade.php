<!DOCTYPE html>
<html lang="ar">
<head>
    <title>Job Order</title>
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
    <fieldset style="direction: rtl;margin-top: 5px;text-align: center;">
        <legend style="font-size: 21px;font-weight: bold">بيانات أمر العمل</legend>

        <table align="center" style="width:100%;direction: rtl !important;font-size: large;" border="1">
            <tbody>
            <tr>
                <th style="width:11%;" class="bg-primary txt-light">{{__('vms::vehicle.vjob_number')}}</th>
                <td style="width:22%;">{{ $card->job_order_number }}</td>
                <th style="width:11%;"  class="bg-primary txt-light">{{__('vms::vehicle.plate_number')}}</th>
                <td style="width:22%;direction: ltr !important;" >{{ $card->vehicle->plate_number }}</td>
                <th style="width:11%;"  class="bg-primary txt-light">{{__('vms::vehicle.vehicle_type_id')}}</th>
                <td>{{ $card->vehicle->vehicleType->type_name }}</td>
            </tr>
            <tr>
                <th style="width:11%;"  class="bg-primary txt-light">{{__('vms::vehicle.vehicle_model_id')}}</th>
                <td style="width:22%;">{{ $card->vehicle->vehicleModel->model_name }}</td>
                <th style="width:11%;" class="bg-primary txt-light">{{__('vms::vehicle.vehicle_manufacturing_year')}}</th>
                <td style="width:22%;">{{ $card->vehicle->vehicle_manufacturing_year }}</td>
                <th style="width:11%;"  class="bg-primary txt-light">{{__('vms::vehicle.vehicle_service_location_id')}}</th>
                <td>{{ $card->vehicle->serviceLocation->location_name }}</td>
            </tr>
            <tr>
                <th style="width:11%;"  class="bg-primary txt-light">{{__('vms::vehicle.vjob_km_read')}}</th>
                <td>{{ $card->km_reading }}</td>
                <th style="width:11%;"  class="bg-primary txt-light">{{__('vms::vehicle.driver_name')}}</th>
                <td>{{ $card->driver->employee_name }}</td>
                <th style="width:11%;"  class="bg-primary txt-light">{{__('vms::vehicle.driver_id')}}</th>
                <td>{{ $card->driver->employee_id }}</td>
            </tr>
            <tr>
                <th style="width:11%;"  class="bg-primary txt-light">{{__('vms::vehicle.added_by')}}</th>
                <td>{{ $card->user->name }}</td>
                <th style="width:11%;"  class="bg-primary txt-light">{{__('vms::vehicle.added_date')}}</th>
                <td>{{ $card->created_at }}</td>
                <th style="width:11%;"  class="bg-primary txt-light">{{__('تاريخ الإغلاق')}}</th>
                <td>{{ $card->closed_at}}</td>
            </tr>
            </tbody>
        </table>
    </fieldset>
    <fieldset style="direction: rtl;margin-top: 15px;text-align: center;">
        <legend style="font-size: 21px;font-weight: bold">قطع الغيار والمستلزمات</legend>

        <table style="width: 100%;text-align:center;font-size:large;direction: rtl;" border="1" >
            <thead class="bg-primary txt-light">
            <tr>
                <th>#</th>
                <th>{{__('vms::vehicle.item_type')}}</th>
                <th>{{__('vms::vehicle.part_number')}}</th>
                <th>{{__('vms::vehicle.trade_mark')}}</th>
                <th>{{__('vms::vehicle.unit')}}</th>
                <th>{{__('vms::vehicle.quantity')}}</th>
                <th>{{__('vms::vehicle.total_price')}}</th>
            </tr>
            </thead>

            <tbody>
            @forelse($storeIssues as $issue)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>{{ $issue->storeItem->itemType->item_type_name }}</td>
                    <td>{{ $issue->storeItem->item_specifications }}</td>
                    <td>@if($issue->storeItem->itemTrademark){{ $issue->storeItem->itemTrademark->trademark_name }}@endif</td>
                    <td>{{ $issue->storeItem->itemUnit->item_unit_name }}</td>
                    <td>{{$issue->quantity}}</td>
                    <td>{{$issue->total_price}}</td>
                </tr>
            @empty
            @endforelse
            </tbody>
        </table>

    </fieldset>
    <fieldset style="direction: rtl;margin-top: 15px;text-align: center;">
        <legend style="font-size: 21px;font-weight: bold">عمليات الصيانة الخارجية</legend>

        <table style="width: 100%;text-align:center;font-size:large;direction: rtl;" border="1" >
            <thead class="bg-primary txt-light">
            <tr>
                <th>#</th>
                <th>وصف الخدمة</th>
                <th>الكمية</th>
                <th>رقم طلب الشراء</th>
                <th>رقم الفاتورة</th>
                <th>مقدم الخدمة</th>
                <th>سعر الحبة</th>
                <th>إجمالى السعر</th>
            </tr>
            </thead>

            <tbody>
            @forelse($maintenanceServices as $service)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>
                        {{ $service->purchaseInvoiceService->service_description }}
                    </td>
                    <td>{{$service->quantity}}</td>
                    <td>@if($service->purchaseRequest){{$service->purchaseRequest->request_number}}@endif</td>
                    <td>{{$service->purchaseInvoiceService->invoice->invoice_number}}</td>
                    <td>{{$service->purchaseInvoiceService->invoice->supplier->supplier_name_ar}}</td>
                    <td>{{$service->unit_price}}</td>
                    <td>{{$service->total_price}}</td>
                </tr>
            @empty
            @endforelse
            </tbody>
        </table>
    </fieldset>
    <fieldset style="direction: rtl;margin-top: 15px;text-align: center;">
        <legend style="font-size: 21px;font-weight: bold">المهام المنجزة</legend>

        <table style="width: 100%;text-align:center;font-size:large;direction: rtl;" border="1" >
            <thead class="bg-primary txt-light">
            <tr>
                <th>#</th>
                <th>{{--__('vms::vehicle.arabic_material_unit')--}}بيانات الموظف</th>
                <th>{{--__('vms::vehicle.arabic_material_unit')--}}العمل المنجز</th>
                <th>{{--__('vms::vehicle.arabic_material_unit')--}}مدة العمل</th>
                <th>{{--__('vms::vehicle.arabic_material_unit')--}}تكلفة ساعة العمل</th>
                <th>{{--__('vms::vehicle.arabic_material_unit')--}}إجمالى التكلفة</th>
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
    <fieldset style="direction: rtl;margin-top: 15px;margin-bottom: 15px;text-align: center;">
        <legend style="font-size: 21px;font-weight: bold">الإجمالى</legend>

        <table style="width: 100%;text-align:center;font-size:large;direction: rtl;font-weight: bold;" border="1" >
            <tr>
                <td class="bg-primary txt-light" style="width: 30%;">إجمالى تكلفة أمر العمل</td>
                <td>{{$total_cost}}</td>
            </tr>
        </table>
    </fieldset>
    <fieldset style="direction: rtl;margin-top: 15px;margin-bottom: 15px;text-align: center;">
        <legend style="font-size: 21px;font-weight: bold">الإجمالى</legend>

        <table style="width: 100%;text-align:center;font-size:large;direction: rtl;font-weight: bold;" border="1" >
            <tr>
                <td class="bg-primary txt-light" style="width: 30%;">إجمالى تكلفة أمر العمل</td>
                <td>{{$total_cost}}</td>
            </tr>
        </table>
    </fieldset>
    <fieldset style="direction: rtl;margin-top: 5px;text-align: center;">
        <legend style="font-size: 21px;font-weight: bold">تفاصيل بدأ العمل</legend>

        <table class="JobOrder" align="center" style="width:100%;direction: rtl !important;font-size: large;" border="1">
            <tbody>
            <tr>
                <th style="width:50%;" class="bg-primary txt-light">{{__('vms::vehicle.job_order_problem')}}</th>
                <th style="width:50%;"  class="bg-primary txt-light">{{__('vms::vehicle.inspection_before_work')}}</th>
            </tr>

            <tr>
                <td style="width:50%;">{{ $card->job_order_problem }}</td>
                <td style="width:50%;">{{ $card->inspection_before_work }}</td>
            </tr>

            </tbody>
        </table>
    </fieldset>
</div>
<div id="footer"></div>
<script src="{{asset('vendors/bower_components/jquery/dist/jquery.min.js')}}"></script>
<script>
    /*$(document).ready(function () {
        window.print();
    });*/
</script>
</body>
</html>
