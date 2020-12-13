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
            /*html, body {*/
                /*width: 210mm;*/
                /*height: 297mm;*/
            /*}*/
            #sign_footer{
                {{--background: url('{{asset("img/reports/request_sign.png")}}') no-repeat;--}}
                {{--width  : 1024px;--}}
                {{--height : 150px;--}}
                {{--background-size : contain;--}}
                {{--margin:auto;--}}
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
            table, tr, td, th, tbody, thead, tfoot {
                page-break-inside: avoid !important;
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
            background: url('{{asset("img/reports/maintenance_invoice_sign.png")}}') no-repeat;
            width  : 1024px;
            height : 150px;
            background-size : contain;
            margin:auto;
            /*margin-top:150px;*/
        }
        td.tbl_td{
            border-bottom:1px solid #ccc;
            height:25px;
            text-align:center;
        }
        body div{
            direction:ltr !important;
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
                        <td style="color: grey;font-size: 25px;font-weight: bold;width:25%;">{{$reportTitle_en}}</td>
                        <td style="color: grey;font-size: 36px;font-weight: bold;">{{$reportTitle}}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;font-size: 30px;">{{$purchaseInvoice->invoice_number}}</td>
                        <td style="font-weight: bold;font-size: 30px;">{{$purchaseInvoice->invoice_date}}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</div>

<div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
    <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
        <thead>
        <tr>
            <th colspan="8" class="head_table" style="text-align:center;"><p style="font-size:12px;font-family:Droidkufi;"> {{__('maintenance::maintenance.Contents of the purchase invoice')}} </p><p style="font-size:12px;margin-top:-10px;"></p></th>
        </tr>
        <tr style="background:#eee;">
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">م</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">S</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> {{__('maintenance::maintenance.item_name')}} </p>
                {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;">اسم الصنف </p>--}}
            </th>
            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;"> {{__('maintenance::maintenance.QuantitySecondaryUnit')}}</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;"> {{__('maintenance::maintenance.PriceSecondaryUnit')}}</p>
            </th>
            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">  {{__('maintenance::maintenance.QuantityPrimaryUnit')}}</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;"> {{__('maintenance::maintenance.PricePrimaryUnit')}}</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;"> {{__('maintenance::maintenance.PurchaseOrderNumber')}} </p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;"> {{__('maintenance::maintenance.total_price')}} </p>
            </th>
        </tr>
        </thead>
        <tbody>
        @forelse($purchaseInvoice->entryItems as $invoice)
            <tr>
                <td class="tbl_td">{{$loop->iteration}}</td>
                <td class="tbl_td">{{ $invoice->item->item_name_en}} -- {{ $invoice->item->item_name_ar}}</td>
                <td class="tbl_td">{{ $invoice->secondary_unit_quantity }} -- {{ $invoice->item->itemSecondaryUnit->unit_name_en }}</td>
                <td class="tbl_td">{{ $invoice->secondary_unit_price }}</td>
                <td class="tbl_td">{{ $invoice->primary_unit_quantity }} -- {{ $invoice->item->itemPrimaryUnit->unit_name_en}}</td>
                <td class="tbl_td">{{ $invoice->primary_unit_price }}</td>
                .  <td class="tbl_td">{{ @$invoice->PurchaseRequest->request_number }}</td>
                <td class="tbl_td">{{ $invoice->total_price }}</td>

            </tr>
        @empty
        @endforelse
        </tbody>
    </table>
    <br>
    <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
        <thead>
        <tr>
            <th colspan="8" class="head_table" style="text-align:center;"><p style="font-size:12px;font-family:Droidkufi;"> Contents of the Service purchase invoice</p><p style="font-size:12px;margin-top:-10px;"></p></th>
        </tr>
        <tr style="background:#eee;">
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">م</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">S</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> Service Description </p>
            </th>
            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;"> {{__('maintenance::maintenance.QuantitySecondaryUnit')}}</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;"> {{__('maintenance::maintenance.PriceSecondaryUnit')}}</p>
            </th>
            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">  {{__('maintenance::maintenance.QuantityPrimaryUnit')}}</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;"> {{__('maintenance::maintenance.PricePrimaryUnit')}}</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;"> {{__('maintenance::maintenance.PurchaseOrderNumber')}} </p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;"> {{__('maintenance::maintenance.total_price')}} </p>
            </th>
        </tr>
        </thead>
        <tbody>
        @forelse($purchaseInvoice->service as $invoice)
            <tr>
                <td class="tbl_td">{{$loop->iteration}}</td>
                <td class="tbl_td">{{ $invoice->service_description}} </td>
                <td class="tbl_td">{{ $invoice->secondary_unit_quantity }}</td>
                <td class="tbl_td">{{ $invoice->secondary_unit_price }}</td>
                <td class="tbl_td">{{ $invoice->primary_unit_quantity }}</td>
                <td class="tbl_td">{{ $invoice->primary_unit_price }}</td>
                .  <td class="tbl_td">{{ @$invoice->PurchaseRequest->request_number }}</td>
                <td class="tbl_td">{{ $invoice->total_price }}</td>

            </tr>
        @empty
        @endforelse
        </tbody>
    </table>


    <div style="width:1024px;margin:auto;margin-top:-4px; border: 1px solid darkred;">
        <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="2">
            <thead>
            <tr>
                <th colspan="4" class="head_table" style="text-align:right;">
                    <p style="color: #9e1847;   font-size: 16px; text-align: center" > {{__('maintenance::maintenance.The total price of the invoice')}} ---
                        @php($invoice_total_price = 0)
                        @foreach($purchaseInvoice->entryItems as $invoice)
                                @php($invoice_total_price += $invoice->total_price)
                            {{--{{ $invoice->total_amount}}--}}
                        @endforeach
                        @foreach($purchaseInvoice->service as $invoice)
                                @php($invoice_total_price += $invoice->total_price)
                        @endforeach
                        {{$invoice_total_price}}

                    </p>
                </th>
            </tr>
            </thead>
        </table>
    </div>
</div>
<div id="sign_footer" style="direction: ltr !important;padding-top: 33px;">
    <table style="width:100%;font-family:Tahoma;" >
        <tr><td colspan="7" style="height:24px;text-align:center;"></td></tr>
        <tr>
            {{--<td style="width:53px;height:20px;text-align:center;"></td>--}}
            {{--<td style="width:190px;height:20px;text-align:center;">{{$purchaseInvoice->user->name}}</td>--}}

            {{--<td style="width:168px;height:20px;text-align:center;font-size:12px;">{{$purchaseInvoice->created_at}}@if($purchaseInvoice->is_saved) <br /> {{$purchaseInvoice->saved_at}}@endif</td>--}}
            <td style="width:50px;height:20px;text-align:center;"></td>
            <td style="width:180px;height:20px;text-align:center;padding-top:5px;">@if($purchaseInvoice->is_approved) {{$purchaseInvoice->financeManager->name}}@endif</td>
            <td style="height:20px;text-align:center;padding-left: 50px;font-size:12px;">@if($purchaseInvoice->is_approved) {{$purchaseInvoice->approved_at}}@endif</td>
        </tr>
        <tr>
            <td colspan="2" style="height:24px;text-align:center;"></td>
            <td colspan="5" style="height:24px;text-align:center;">{{$purchaseInvoice->request_notes}}</td>
        </tr>
    </table>
</div>
<div id="footer"></div>
<script src="{{asset('vendors/bower_components/jquery/dist/jquery.min.js')}}"></script>
<script>
    $(document).ready(function () {
        // window.print();
    });
</script>
</body>
</html>
