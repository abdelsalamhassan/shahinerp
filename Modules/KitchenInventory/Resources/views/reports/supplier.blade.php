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
                background: url('{{asset("img/reports/request_sign.png")}}') no-repeat;
                width  : 1024px;
                height : 150px;
                background-size : contain;
                background-position: center;
                margin:auto;
                position:absolute;
                bottom:100px;
                left:auto;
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
            background: url('{{asset("img/reports/kitchen_report_head.png")}}') no-repeat;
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
            bottom:-100%;*/
        }
        #sign_footer{
            background: url('{{asset("img/reports/request_sign.png")}}') no-repeat;
            width  : 1024px;
            height : 150px;
            background-size : contain;
            background-position: center;
            margin:auto;
            margin-top:150px;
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
                    <tr><td style="height:24px;text-align:center;font-weight:bold;color:#c61617;" id="quot_code"></td></tr>
                    <tr><td style="height:24px;text-align:center;font-weight:bold;" id="date"></td></tr>
                </table>
            </td>
        </tr>
    </table>
</div>



<div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
    <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
        <thead>
        <tr>

            <th colspan="3" class="head_table" style="text-align:center;">
                <p style="font-size:12px;font-family:Droidkufi;"> بيانات المورد </p>
                <p style="font-size:12px;margin-top:-10px;">Supplier Information</p>
            </th>


        </tr>
        <tr>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">المورد</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">supplier</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> عنوان المورد</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Supplier Address.</p>
            </th>

            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">رقم المورد</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Supplier Number </p>
            </th>

        </tr>
        </thead>
        <tbody>
        <tr>
            <td class="tbl_td">{{ $supplier->supplier_name_ar}}</td>
            <td class="tbl_td">{{ $supplier->supplier_address}}</td>
            <td class="tbl_td">{{ $supplier->supplier_phone}}</td>
        </tr>
        </tbody>
    </table>
</div>

<br><br><br><br>
<div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
    <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
        <thead>
        <tr>

            <th colspan="12" class="head_table" style="text-align:center;">
                <p style="font-size:12px;font-family:Droidkufi;"> تقرير المورد </p>
                <p style="font-size:12px;margin-top:-10px;">Supplier Report</p>
                <p style="font-size:12px;margin-top:-10px; color: #1b4b72">
                    @if($type == 'date')
                    {{$end_date}}/ تاريخ بداية التقرير/{{ $start_date}}---   تاريخ نهاية التقرير
                    @endif
                </p>
            </th>
        </tr>
        <tr style="background:#eee;">
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">الرقم</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">#</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> الصنف</p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Item Desc.</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                    الكميه    </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                    وحدةالمادة الاساسيه </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Primary Unit</p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                    سعر الوحده الاساسيه    </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
            </th>
            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                    اجمالى السعر </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
            </th>

            <th class="second_head_table" style="text-align:center;">
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                    تاريخ الأدخال </p>
                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
            </th>

        </tr>
        </thead>
        <tbody>

        @forelse($supplier_items as $item)

            <tr>
                <td class="tbl_td">{{$loop->iteration}}</td>
                <td class="tbl_td">
                    {{ $item->kitchenItem->item_description_ar}}<br />{{ $item->kitchenItem->item_description_en}}</td>

                <td class="tbl_td">{{$item->primary_unit_quantity}}</td>
                <td class="tbl_td">
                    {{$item->kitchenItem->itemPrimaryUnit->item_unit_ar}}<br />{{$item->kitchenItem->itemPrimaryUnit->item_unit_en}}
                </td>
                <td class="tbl_td">{{$item->primary_unit_price}}</td>
                <td class="tbl_td">{{$item->total_price}}</td>
                <td class="tbl_td">{{$item->kitchenItem->created_at}}</td>


            </tr>
        @empty
        @endforelse
        </tbody>
    </table>
</div>



{{-- <div id="sign_footer" style="direction: ltr !important;padding-top: 33px;">
    <table style="width:100%;font-family:Tahoma;" >
        <tr><td colspan="7" style="height:24px;text-align:center;"></td></tr>
        <tr>
            <td style="width:53px;height:20px;text-align:center;"></td>
            <td style="width:191px;height:20px;text-align:left;"></td>
            <td style="width:80px;height:20px;text-align:center;"></td>
            <td style="width:168px;height:20px;text-align:center;font-size:12px;"> <br /></td>
            <td style="width:50px;height:20px;text-align:center;"></td>
            <td style="width:180px;height:20px;text-align:left;padding-top:5px;font-size:12px;"> </td>
            <td style="height:20px;text-align:center;"></td>
        </tr>
        <tr>
            <td colspan="2" style="height:24px;text-align:center;"></td>
            <td colspan="5" style="height:24px;text-align:center;"></td>
        </tr>
    </table>
</div>--}}
<div id="footer">
</div>
</body>
</html>






