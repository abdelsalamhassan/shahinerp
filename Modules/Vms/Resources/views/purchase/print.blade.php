<!DOCTYPE html>
<html lang="ar">
<head>
    <title>Purchase Request</title>
    <style>
        @page {
            size: A4;
            margin-top: 10px;
            margin-bottom: 10px;
            margin-left: 10px;
            margin-right: 10px;
        }
        @media print {
            html, body {
                width: 210mm;
                height: 297mm;
            }
            #sign_footer{
                background: url('{{asset("img/reports/vms_request_sign.png")}}') no-repeat;
                width  : 1024px;
                height : 150px;
                background-size : contain;
                margin:auto;
                margin-top: 35px;
                /*position:absolute;
                bottom:100px;
                left:auto;*/
            }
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
            background: url('{{asset("img/reports/vms_request_head.png")}}') no-repeat;
            width  : 1024px;
            height : 200px;
            background-size : contain;
            margin:auto;
        }
        .head_table{
            background: rgba(196,196,196,0.98);
            background: -moz-radial-gradient(center, ellipse cover, rgba(196,196,196,0.98) 0%, rgba(191,191,191,0.98) 0%, rgba(181,181,181,0.98) 0%, rgba(222,222,222,1) 100%);
            background: -webkit-gradient(radial, center center, 0px, center center, 100%, color-stop(0%, rgba(196,196,196,0.98)), color-stop(0%, rgba(191,191,191,0.98)), color-stop(0%, rgba(181,181,181,0.98)), color-stop(100%, rgba(222,222,222,1)));
            background: -webkit-radial-gradient(center, ellipse cover, rgba(196,196,196,0.98) 0%, rgba(191,191,191,0.98) 0%, rgba(181,181,181,0.98) 0%, rgba(222,222,222,1) 100%);
            background: -o-radial-gradient(center, ellipse cover, rgba(196,196,196,0.98) 0%, rgba(191,191,191,0.98) 0%, rgba(181,181,181,0.98) 0%, rgba(222,222,222,1) 100%);
            background: -ms-radial-gradient(center, ellipse cover, rgba(196,196,196,0.98) 0%, rgba(191,191,191,0.98) 0%, rgba(181,181,181,0.98) 0%, rgba(222,222,222,1) 100%);
            background: radial-gradient(ellipse at center, rgba(196,196,196,0.98) 0%, rgba(191,191,191,0.98) 0%, rgba(181,181,181,0.98) 0%, rgba(222,222,222,1) 100%);
            filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#c4c4c4', endColorstr='#dedede', GradientType=1 );
        }
        .second_head_table{
            background: rgba(255,255,255,1);
            background: -moz-radial-gradient(center, ellipse cover, rgba(255,255,255,1) 0%, rgba(246,246,246,1) 47%, rgba(237,237,237,1) 100%);
            background: -webkit-gradient(radial, center center, 0px, center center, 100%, color-stop(0%, rgba(255,255,255,1)), color-stop(47%, rgba(246,246,246,1)), color-stop(100%, rgba(237,237,237,1)));
            background: -webkit-radial-gradient(center, ellipse cover, rgba(255,255,255,1) 0%, rgba(246,246,246,1) 47%, rgba(237,237,237,1) 100%);
            background: -o-radial-gradient(center, ellipse cover, rgba(255,255,255,1) 0%, rgba(246,246,246,1) 47%, rgba(237,237,237,1) 100%);
            background: -ms-radial-gradient(center, ellipse cover, rgba(255,255,255,1) 0%, rgba(246,246,246,1) 47%, rgba(237,237,237,1) 100%);
            background: radial-gradient(ellipse at center, rgba(255,255,255,1) 0%, rgba(246,246,246,1) 47%, rgba(237,237,237,1) 100%);
            filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#ffffff', endColorstr='#ededed', GradientType=1 );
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
    </style>
</head>
<body>
<div id="headcontainer">
    <table style="width:100%;direction: ltr !important;" border="0">
        <tr>
            <td style="height:150px;width:830px;"></td>
            <td style="width:194px;">
                <table style="width:100%;margin-top:25px;font-family:tahoma;">
                    <tr><td style="height:24px;text-align:center;font-weight:bold;color:#c61617;" id="quot_code">{{$purchaseRequest->request_number}}</td></tr>
                    <tr><td style="height:24px;text-align:center;font-weight:bold;" id="date">{{$purchaseRequest->request_date}}</td></tr>
                </table>
            </td>
        </tr>
    </table>
</div>

<div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
    <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
        <thead>
        <tr>
            <th colspan="7" class="head_table" style="text-align:center;"><p style="font-size:12px;font-family:Droidkufi;">{{__('vms::vehicle.purchace_request_items',[],'ar')}}</p><p style="font-size:12px;margin-top:-10px;">{{__('vms::vehicle.purchace_request_items',[],'en')}}</p></th>
        </tr>
        <tr style="background:#eee;">
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">م</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">S</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">{{__('vms::vehicle.item_frasl_service_description',[],'ar')}}</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">{{__('vms::vehicle.item_frasl_service_description',[],'en')}}</p>
            </th>
            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">{{__('vms::vehicle.unit',[],'ar')}}</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">{{__('vms::vehicle.unit',[],'en')}}</p>
            </th>
            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">{{__('vms::vehicle.order_qty',[],'ar')}}</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">{{__('vms::vehicle.order_qty',[],'en')}}</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">{{__('vms::vehicle.stock_quantity',[],'ar')}}</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">{{__('vms::vehicle.stock_quantity',[],'en')}}</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">{{__('vms::vehicle.vehicle_no',[],'ar')}}</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">{{__('vms::vehicle.vehicle_no',[],'en')}}</p>
            </th>
            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                <p style="margin-top:1px;margin-bottom:3px;font-size:11px;font-family:Droidkufi;direction:rtl;">{{__('vms::vehicle.notes',[],'ar')}}</p>
                <p style="margin-top:1px;margin-bottom:3px;font-size:12px;">{{__('vms::vehicle.notes',[],'en')}}</p>
            </th>
        </tr>
        </thead>
        <tbody>
        @forelse($purchaseRequest->items as $item)
            <tr>
               <td class="tbl_td">{{$loop->iteration}}</td>
               <td class="tbl_td">{{ $item->storeItem->item_description_ar }}<br />{{ $item->storeItem->item_description_en }}</td>
               <td class="tbl_td">{{ $item->storeItem->itemUnit->item_unit_ar }}</td>
               <td class="tbl_td">{{ $item->quantity }}</td>
               <td class="tbl_td">{{ $item->stock_quantity }}</td>
               <td class="tbl_td">@if($item->vehicle){{$item->vehicle->vehicle_plate_no_ar.' '.$item->vehicle->vehicle_plate_char_ar }}@else{{__('vms::vehicle.workshop')}}@endif</td>
               <td class="tbl_td">{{ $item->item_notes }}</td>
            </tr>
        @empty
        @endforelse

        @forelse($purchaseRequest->services as $service)
            <tr>
               <td class="tbl_td">{{$loop->iteration}}</td>
               <td class="tbl_td">{{ $service->service_description }}</td>
               <td class="tbl_td">{{ $service->unit->item_unit_ar }}</td>
               <td class="tbl_td">{{ $service->quantity }}</td>
               <td class="tbl_td">--</td>
               <td class="tbl_td">@if($service->vehicle){{$service->vehicle->vehicle_plate_no_ar.' '.$service->vehicle->vehicle_plate_char_ar }}@else{{__('vms::vehicle.workshop')}}@endif</td>
               <td class="tbl_td">{{ $service->service_notes }}</td>
            </tr>
        @empty
        @endforelse
        </tbody>
    </table>
</div>
<div id="sign_footer" style="direction: ltr !important;padding-top: 33px;">
    <table style="width:100%;font-family:Tahoma;" border="0">
        <tr>
            <td style="height:24px;text-align:center;width: 27px;"></td>
            <td style="height:24px;text-align:center;width: 127px;">{{$purchaseRequest->user->name}}</td>
            <td style="height:24px;text-align:center;width: 27px;"></td>
            <td style="height:24px;text-align:center;width: 137px;">@if($purchaseRequest->is_stores_approved !== null){{$purchaseRequest->storeManager->name}}@endif</td>
            <td style="height:24px;text-align:center;width: 27px;"></td>
            <td style="height:24px;text-align:center;width: 171px;">@if($purchaseRequest->is_purchases_approved !== null){{$purchaseRequest->purchaseManager->name}}@endif</td>
            <td style="height:24px;text-align:center;width: 27px;"></td>
            <td style="height:24px;text-align:center;width: 137px;">@if($purchaseRequest->is_finance_approved !== null){{$purchaseRequest->financeManager->name}}@endif</td>
            <td style="height:24px;text-align:center;width: 27px;"></td>
            <td style="height:24px;text-align:center;width: 109px;">@if($purchaseRequest->is_cfo_approved !== null){{$purchaseRequest->cfo->name}}@endif</td>
            <td style="height:24px;text-align:center;width: 27px;"></td>
            <td style="height:24px;text-align:center;">@if($purchaseRequest->is_approved !== null){{$purchaseRequest->topManagement->name}}@endif</td>
        </tr>
    </table>
    <table style="width:100%;font-family:Tahoma;margin-top: 21px;" border="0">
        <tr>
            <td style="height:20px;text-align:center;font-size:12px;vertical-align: bottom;width: 163px;">{{$purchaseRequest->created_at}}</td>
            <td style="height:20px;text-align:center;font-size:12px;vertical-align: bottom;width: 171px;">@if($purchaseRequest->is_stores_approved !== null){{$purchaseRequest->created_at}}@endif</td>
            <td style="height:20px;text-align:center;font-size:12px;vertical-align: bottom;width: 209px;">@if($purchaseRequest->is_purchases_approved !== null){{$purchaseRequest->created_at}}@endif</td>
            <td style="height:20px;text-align:center;font-size:12px;vertical-align: bottom;width: 153px;">@if($purchaseRequest->is_finance_approved !== null){{$purchaseRequest->created_at}}@endif</td>
            <td style="height:20px;text-align:center;font-size:12px;vertical-align: bottom;width: 153px;">@if($purchaseRequest->is_cfo_approved !== null){{$purchaseRequest->created_at}}@endif</td>
            <td style="height:20px;text-align:center;font-size:12px;vertical-align: bottom;">@if($purchaseRequest->is_approved !== null){{$purchaseRequest->created_at}}@endif</td>
        </tr>
        <tr>
            <td style="height:24px;text-align:center;"></td>
            <td colspan="5" style="height:24px;text-align:left;padding-left: 25px;text-decoration: underline;">{{$purchaseRequest->request_notes}}</td>
        </tr>
    </table>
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
